<?php

namespace App\Http\Controllers;

use App\Models\Rental;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\RentalApprovedPDFMail;

class RentalAdminController extends Controller
{
    /**
     * Tampilkan semua peminjaman
     */
    public function index()
    {
        $rentals = Rental::with(['user','tool','toolPhotos'])
            ->orderBy('created_at','desc')
            ->get();

        return view('admin.index', compact('rentals'));
    }

    /**
     * Approve peminjaman
     */
    public function approve(Rental $rental)
    {
        if ($rental->approval_status !== 'pending') {
            return back()->with('error','Peminjaman sudah diproses.');
        }

        $rental->update([
            'approval_status' => 'approved',
            'status' => 'active',
            'approved_by' => Auth::id(),
        ]);

        $tool = $rental->tool;

        $tool->decrement('stock_available', $rental->quantity);

        if ($tool->stock_available <= 0) {
            $tool->update([
                'status' => 'unavailable'
            ]);
        }

        // kirim email + PDF attachment
        if ($rental->user && $rental->user->email) {
            Mail::to($rental->user->email)
                ->send(new RentalApprovedPDFMail($rental));
        }

        return back()->with('success','Peminjaman berhasil disetujui.');
    }

    /**
     * Reject peminjaman
     */
    public function reject(Rental $rental)
    {
        if ($rental->approval_status !== 'pending') {
            return back()->with('error','Peminjaman sudah diproses.');
        }

        $rental->update([
            'approval_status' => 'rejected',
            'status' => 'cancelled',
        ]);

        return back()->with('success','Peminjaman berhasil ditolak.');
    }

    /**
     * Approve pengembalian
     */
    public function approveReturn(Rental $rental)
    {
        if ($rental->status !== 'waiting_return_approval') {
            return back()->with('error','Pengembalian tidak dalam status menunggu persetujuan.');
        }

        $beforePhoto = $rental->toolPhotos->where('type','before')->first();
        $afterPhoto  = $rental->toolPhotos->where('type','after')->first();

        if (!$beforePhoto || !$afterPhoto) {
            return back()->with('error','Foto sebelum dan sesudah belum lengkap.');
        }

        $rental->update([
            'status' => 'returned',
            'return_date' => now()
        ]);

        $tool = $rental->tool;

        $tool->increment('stock_available', $rental->quantity);

        if ($tool->stock_available > 0) {
            $tool->update([
                'status' => 'available'
            ]);
        }

        return back()->with('success','Pengembalian berhasil disetujui.');
    }
}