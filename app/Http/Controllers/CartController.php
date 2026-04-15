<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Tool;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    /**
     * Tampilkan isi keranjang
     */
    public function index()
    {
        $cartItems = Cart::with('tool.category')
            ->where('user_id', Auth::id())
            ->get();

        return view('cart.index', compact('cartItems'));
    }

    /**
     * Tambah alat ke keranjang
     */
    public function add(Request $request)
    {
        $request->validate([
            'tool_id'  => 'required|exists:tools,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $tool = Tool::findOrFail($request->tool_id);

        if ($tool->status !== 'available' || $tool->stock_available < 1) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Alat tidak tersedia'], 422);
            }
            return back()->with('error', 'Alat tidak tersedia untuk dipinjam.');
        }

        if ($request->quantity > $tool->stock_available) {
            if ($request->expectsJson()) {
                return response()->json(['message' => "Stok hanya tersedia {$tool->stock_available} unit"], 422);
            }
            return back()->with('error', "Stok hanya tersedia {$tool->stock_available} unit.");
        }

        // Cek apakah sudah ada di keranjang
        $existing = Cart::where('user_id', Auth::id())
            ->where('tool_id', $tool->id)
            ->first();

        if ($existing) {
            $newQty = $existing->quantity + $request->quantity;
            if ($newQty > $tool->stock_available) {
                $newQty = $tool->stock_available;
            }
            $existing->update(['quantity' => $newQty]);
        } else {
            Cart::create([
                'user_id'  => Auth::id(),
                'tool_id'  => $tool->id,
                'quantity' => $request->quantity,
            ]);
        }

        $cartCount = Cart::where('user_id', Auth::id())->count();

        if ($request->expectsJson()) {
            return response()->json([
                'message'    => "{$tool->name} berhasil ditambahkan ke keranjang!",
                'cart_count' => $cartCount,
            ]);
        }

        return back()->with('success', "{$tool->name} berhasil ditambahkan ke keranjang!");
    }

    /**
     * Update jumlah item di keranjang
     */
    public function update(Request $request, Cart $cart)
    {
        if ($cart->user_id !== Auth::id()) abort(403);

        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $tool = $cart->tool;

        if ($request->quantity > $tool->stock_available) {
            return back()->with('error', "Stok hanya tersedia {$tool->stock_available} unit.");
        }

        $cart->update(['quantity' => $request->quantity]);

        return back()->with('success', 'Jumlah berhasil diperbarui.');
    }

    /**
     * Hapus item dari keranjang
     */
    public function remove(Cart $cart)
    {
        if ($cart->user_id !== Auth::id()) abort(403);

        $cart->delete();

        return back()->with('success', 'Alat dihapus dari keranjang.');
    }

    /**
     * Kosongkan seluruh keranjang
     */
    public function clear()
    {
        Cart::where('user_id', Auth::id())->delete();

        return back()->with('success', 'Keranjang berhasil dikosongkan.');
    }

    /**
     * Halaman checkout dari keranjang
     * Mengarahkan ke form peminjaman dengan data keranjang
     */
    public function checkout()
    {
        $user = Auth::user();

        if (!$user->isAdmin() && !$user->hasCompleteProfile()) {
            return redirect()->route('profile.edit')
                ->with('incomplete_profile',
                    'Lengkapi data diri Anda terlebih dahulu sebelum melanjutkan peminjaman.');
        }

        $cartItems = Cart::with('tool.category')
            ->where('user_id', Auth::id())
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang Anda masih kosong.');
        }

        // Validasi stok semua item di keranjang
        foreach ($cartItems as $item) {
            if ($item->tool->status !== 'available' || $item->tool->stock_available < $item->quantity) {
                return redirect()->route('cart.index')
                    ->with('error', "Stok {$item->tool->name} tidak mencukupi. Periksa keranjang Anda.");
            }
        }

        return view('cart.checkout', compact('cartItems'));
    }
}
