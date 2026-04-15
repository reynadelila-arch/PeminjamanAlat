<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Rental;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class PaymentController extends Controller
{
    /**
     * List semua pembayaran (admin)
     */
    public function index()
    {
        $payments = Payment::with('rental.user', 'rental.tool')
            ->orderByDesc('created_at')
            ->get();

        return view('payments.index', compact('payments'));
    }

    /**
     * Buat pembayaran baru untuk rental yang sudah approved
     * Dipanggil dari halaman detail rental
     */
    public function createForRental(Rental $rental)
    {
        // Pastikan hanya pemilik rental yang bisa bayar
        if ($rental->user_id !== Auth::id()) {
            abort(403);
        }

        // Hanya bisa bayar jika approval_status = approved
        if ($rental->approval_status !== 'approved') {
            return back()->with('error', 'Pembayaran hanya bisa dilakukan setelah peminjaman disetujui admin.');
        }

        // Hanya untuk tipe sewa
        if ($rental->rent_type !== 'sewa') {
            return back()->with('error', 'Peminjaman gratis tidak memerlukan pembayaran.');
        }

        // Cek apakah sudah ada payment yang unpaid atau paid
        $existingPayment = $rental->payments()
            ->whereIn('status', ['unpaid', 'paid'])
            ->first();

        if ($existingPayment && $existingPayment->status === 'paid') {
            return redirect()->route('rentals.show', $rental)
                ->with('info', 'Pembayaran sudah selesai.');
        }

        // Jika sudah ada payment unpaid, cek statusnya ke Midtrans dulu
        if ($existingPayment && $existingPayment->status === 'unpaid') {
            $this->syncStatusFromMidtrans($existingPayment);
            $existingPayment->refresh();

            if ($existingPayment->status === 'paid') {
                $this->activateRental($rental);
                return redirect()->route('rentals.show', $rental)
                    ->with('success', 'Pembayaran berhasil! Peminjaman sekarang aktif.');
            }

            // Masih unpaid, tampilkan snap token yang sudah ada
            if ($existingPayment->midtrans_snap_token) {
                return view('payments.pay', [
                    'rental'      => $rental,
                    'payment'     => $existingPayment,
                    'snapToken'   => $existingPayment->midtrans_snap_token,
                    'clientKey'   => config('services.midtrans.client_key'),
                ]);
            }
        }

        // Buat order ID unik
        $orderId = 'RENTAL-' . $rental->id . '-' . time();

        // Setup Midtrans
        \Midtrans\Config::$serverKey    = config('services.midtrans.server_key');
        \Midtrans\Config::$isProduction = config('services.midtrans.is_production');
        \Midtrans\Config::$isSanitized  = true;
        \Midtrans\Config::$is3ds        = true;

        $params = [
            'transaction_details' => [
                'order_id'     => $orderId,
                'gross_amount' => (int) $rental->total_cost,
            ],
            'customer_details' => [
                'first_name' => $rental->user->name,
                'email'      => $rental->user->email,
            ],
            'item_details' => [
                [
                    'id'       => 'TOOL-' . $rental->tool->id,
                    'price'    => (int) ($rental->total_cost / max($rental->quantity, 1)),
                    'quantity' => $rental->quantity,
                    'name'     => 'Sewa: ' . $rental->tool->name,
                ],
            ],
        ];

        try {
            $snapToken = \Midtrans\Snap::getSnapToken($params);

            // Buat atau update payment record
            if ($existingPayment) {
                $existingPayment->update([
                    'midtrans_order_id'    => $orderId,
                    'midtrans_snap_token'  => $snapToken,
                    'status'               => 'unpaid',
                    'expired_at'           => Carbon::now()->addHours(24),
                ]);
                $payment = $existingPayment;
            } else {
                $payment = Payment::create([
                    'rental_id'           => $rental->id,
                    'payment_method'      => 'transfer', // akan diupdate setelah Midtrans konfirmasi
                    'amount'              => $rental->total_cost,
                    'payment_type'        => 'sewa',
                    'status'              => 'unpaid',
                    'midtrans_order_id'   => $orderId,
                    'midtrans_snap_token' => $snapToken,
                    'expired_at'          => Carbon::now()->addHours(24),
                ]);
            }

            return view('payments.pay', [
                'rental'    => $rental,
                'payment'   => $payment,
                'snapToken' => $snapToken,
                'clientKey' => config('services.midtrans.client_key'),
            ]);

        } catch (\Exception $e) {
            return back()->with('error', 'Gagal membuat transaksi Midtrans: ' . $e->getMessage());
        }
    }

    /**
     * Cek status pembayaran dari Midtrans (polling manual)
     * Dipanggil via AJAX dari halaman pay atau dari tombol "Cek Status"
     */
    public function checkStatus(Payment $payment)
    {
        // Pastikan pemilik rental yang cek
        if ($payment->rental->user_id !== Auth::id() && !Auth::user()->isAdmin()) {
            abort(403);
        }

        $this->syncStatusFromMidtrans($payment);
        $payment->refresh();

        // Jika paid, aktifkan rental
        if ($payment->status === 'paid') {
            $this->activateRental($payment->rental);
        }

        // Jika dipanggil via AJAX
        if (request()->expectsJson()) {
            return response()->json([
                'status'  => $payment->status,
                'message' => $this->getStatusMessage($payment->status),
            ]);
        }

        if ($payment->status === 'paid') {
            return redirect()->route('rentals.show', $payment->rental)
                ->with('success', 'Pembayaran berhasil! Peminjaman sekarang aktif.');
        }

        return redirect()->route('rentals.show', $payment->rental)
            ->with('info', 'Status pembayaran: ' . $this->getStatusMessage($payment->status));
    }

    /**
     * Handle redirect setelah Midtrans Snap selesai
     * Dipanggil dari finish_redirect_url Midtrans
     */
    public function finish(Request $request)
    {
        $orderId = $request->query('order_id');

        if (!$orderId) {
            return redirect()->route('rentals.index')
                ->with('info', 'Transaksi selesai.');
        }

        $payment = Payment::where('midtrans_order_id', $orderId)->first();

        if (!$payment) {
            return redirect()->route('rentals.index')
                ->with('error', 'Data pembayaran tidak ditemukan.');
        }

        // Sync status dari Midtrans
        $this->syncStatusFromMidtrans($payment);
        $payment->refresh();

        if ($payment->status === 'paid') {
            $this->activateRental($payment->rental);
            return redirect()->route('rentals.show', $payment->rental)
                ->with('success', '✅ Pembayaran berhasil! Peminjaman sekarang aktif.');
        }

        if ($payment->status === 'unpaid') {
            return redirect()->route('rentals.show', $payment->rental)
                ->with('info', '⏳ Pembayaran sedang diproses. Silakan cek status secara berkala.');
        }

        return redirect()->route('rentals.show', $payment->rental)
            ->with('error', '❌ Pembayaran ' . $payment->status . '. Silakan coba lagi.');
    }

    /**
     * Sync status payment dari Midtrans ke database
     */
    private function syncStatusFromMidtrans(Payment $payment): void
    {
        if (!$payment->midtrans_order_id) return;

        \Midtrans\Config::$serverKey    = config('services.midtrans.server_key');
        \Midtrans\Config::$isProduction = config('services.midtrans.is_production');

        try {
            $status = \Midtrans\Transaction::status($payment->midtrans_order_id);

            $transactionStatus = $status->transaction_status ?? null;
            $fraudStatus       = $status->fraud_status ?? null;

            $newStatus      = $payment->status; // default tidak berubah
            $paymentDate    = null;
            $paymentMethod  = $payment->payment_method;
            $paymentChannel = $payment->payment_channel;

            // Map status Midtrans ke status lokal
            if ($transactionStatus === 'capture') {
                if ($fraudStatus === 'challenge') {
                    $newStatus = 'unpaid'; // masih perlu verifikasi
                } else {
                    $newStatus   = 'paid';
                    $paymentDate = Carbon::now();
                }
            } elseif ($transactionStatus === 'settlement') {
                $newStatus   = 'paid';
                $paymentDate = Carbon::now();
            } elseif ($transactionStatus === 'pending') {
                $newStatus = 'unpaid'; // pending di Midtrans = belum bayar di DB kita
            } elseif (in_array($transactionStatus, ['deny', 'failure'])) {
                $newStatus = 'failed';
            } elseif ($transactionStatus === 'expire') {
                $newStatus = 'expired';
            } elseif ($transactionStatus === 'cancel') {
                $newStatus = 'failed';
            }

            // Ambil info metode pembayaran
            $paymentType = $status->payment_type ?? null;
            if ($paymentType) {
                $mapped = $this->mapPaymentType($paymentType, $status);
                $paymentMethod  = $mapped['method'];
                $paymentChannel = $mapped['channel'];
            }

            $updateData = [
                'status'                   => $newStatus,
                'payment_method'           => $paymentMethod,
                'payment_channel'          => $paymentChannel,
                'midtrans_transaction_id'  => $status->transaction_id ?? $payment->midtrans_transaction_id,
            ];

            if ($paymentDate) {
                $updateData['payment_date'] = $paymentDate;
            }

            $payment->update($updateData);

        } catch (\Exception $e) {
            // Jika error 404 dari Midtrans, transaksi belum ada / belum dibayar
            // Biarkan status tetap
        }
    }

    /**
     * Map payment_type dari Midtrans ke kolom lokal
     */
    private function mapPaymentType(string $paymentType, $status): array
    {
        $method  = 'transfer';
        $channel = null;

        switch ($paymentType) {
            case 'credit_card':
                $method  = 'card';
                $channel = 'Credit Card';
                break;
            case 'bank_transfer':
                $method  = 'transfer';
                $bank    = $status->va_numbers[0]->bank ?? ($status->bank ?? null);
                $channel = $bank ? strtoupper($bank) : 'Bank Transfer';
                break;
            case 'echannel':
                $method  = 'transfer';
                $channel = 'Mandiri Bill';
                break;
            case 'bca_klikbca':
            case 'bca_klikpay':
                $method  = 'transfer';
                $channel = 'BCA';
                break;
            case 'cstore':
                $method  = 'cash';
                $channel = strtoupper($status->store ?? 'Indomaret/Alfamart');
                break;
            case 'qris':
            case 'gopay':
            case 'shopeepay':
                $method  = 'qris';
                $channel = ucfirst($paymentType);
                break;
            case 'akulaku':
                $method  = 'ewallet';
                $channel = 'Akulaku';
                break;
        }

        return compact('method', 'channel');
    }

    /**
     * Aktifkan rental setelah pembayaran berhasil
     */
    private function activateRental(Rental $rental): void
    {
        // Hanya ubah jika belum aktif
        if ($rental->status !== 'active') {
            $rental->update(['status' => 'active']);
        }
    }

    /**
     * Pesan status pembayaran
     */
    private function getStatusMessage(string $status): string
    {
        return match ($status) {
            'paid'    => 'Pembayaran berhasil',
            'unpaid'  => 'Belum dibayar',
            'failed'  => 'Pembayaran gagal',
            'expired' => 'Pembayaran kadaluarsa',
            default   => ucfirst($status),
        };
    }

    /**
     * Hapus pembayaran (hanya yang belum paid)
     */
    public function destroy(Payment $payment)
    {
        if ($payment->status === 'paid') {
            return back()->with('error', 'Pembayaran yang sudah berhasil tidak bisa dihapus.');
        }

        $payment->delete();

        return back()->with('success', 'Data pembayaran berhasil dihapus.');
    }

    /**
     * List pembayaran milik user login
     */
    public function myPayments()
    {
        $payments = Payment::with('rental.tool')
            ->whereHas('rental', fn($q) => $q->where('user_id', Auth::id()))
            ->orderByDesc('created_at')
            ->get();

        return view('payments.my-payments', compact('payments'));
    }
}