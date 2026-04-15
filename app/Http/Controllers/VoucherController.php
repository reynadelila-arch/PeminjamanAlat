<?php

namespace App\Http\Controllers;

use App\Models\Voucher;
use Illuminate\Http\Request;

class VoucherController extends Controller
{
    /**
     * Daftar voucher (admin)
     */
    public function index()
    {
        $vouchers = Voucher::orderByDesc('created_at')->get();
        return view('vouchers.index', compact('vouchers'));
    }

    /**
     * Buat voucher baru (admin)
     */
    public function store(Request $request)
    {
        $request->validate([
            'code'        => 'required|string|max:50|unique:vouchers,code',
            'description' => 'nullable|string|max:255',
            'max_uses'    => 'nullable|integer|min:1',
            'expires_at'  => 'nullable|date|after_or_equal:today',
        ]);

        Voucher::create([
            'code'        => strtoupper(trim($request->code)),
            'description' => $request->description,
            'max_uses'    => $request->max_uses,
            'expires_at'  => $request->expires_at,
            'is_active'   => true,
        ]);

        return back()->with('success', 'Voucher berhasil dibuat.');
    }

    /**
     * Toggle aktif/nonaktif (admin)
     */
    public function toggle(Voucher $voucher)
    {
        $voucher->update(['is_active' => !$voucher->is_active]);
        return back()->with('success', 'Status voucher diperbarui.');
    }

    /**
     * Hapus voucher (admin)
     */
    public function destroy(Voucher $voucher)
    {
        $voucher->delete();
        return back()->with('success', 'Voucher berhasil dihapus.');
    }

    /**
     * Cek validitas voucher via AJAX (dari form peminjaman)
     */
    public function check(Request $request)
    {
        $code    = $request->query('code', '');
        $voucher = Voucher::findByCode($code);

        if (!$voucher || !$voucher->isValid()) {
            return response()->json([
                'valid'   => false,
                'message' => 'Kode voucher tidak valid atau sudah tidak bisa digunakan.',
            ]);
        }

        return response()->json([
            'valid'       => true,
            'description' => $voucher->description,
        ]);
    }
}
