<?php

namespace App\Http\Controllers;

use App\Models\Tool;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ToolController extends Controller
{
    public function index()
    {
        $tools = Tool::with('category')->get();
        return view('tools.index', compact('tools'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('tools.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'          => 'required|string|max:255',
            'category_id'   => 'required|exists:categories,id',
            'condition'     => 'required|in:baik,rusak_ringan,rusak',
            'status'        => 'required|in:available,borrowed,late,maintenance',
            'stock_total'   => 'required|integer|min:1',
            'rental_price'  => 'nullable|numeric|min:0',
            'description'   => 'nullable|string|max:1000',
            'photo'         => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $lastId = Tool::max('id') ?? 0;
        $code = 'T' . str_pad($lastId + 1, 4, '0', STR_PAD_LEFT);

        $photoPath = null;
        if ($request->hasFile('photo') && $request->file('photo')->isValid()) {
            $photoPath = $request->file('photo')->store('tools', 'public');
        }

        Tool::create([
            'user_id'         => auth()->id(),
            'name'            => $request->name,
            'category_id'     => $request->category_id,
            'code'            => $code,
            'condition'       => $request->condition,
            'status'          => $request->status,
            'stock_total'     => $request->stock_total,
            'stock_available' => $request->stock_total,
            'rental_price'    => $request->rental_price ?? 0,
            'description'     => $request->description,
            'photo'           => $photoPath,
        ]);

        return redirect()->route('tools.index')
            ->with('success', 'Alat berhasil ditambahkan');
    }

    public function show(Tool $tool)
    {
        $tool->load(['category', 'user.addresses']);
        return view('tools.show', compact('tool'));
    }

    public function edit(Tool $tool)
    {
        $categories = Category::all();
        return view('tools.edit', compact('tool', 'categories'));
    }

    public function update(Request $request, Tool $tool)
    {
        $request->validate([
            'name'          => 'required|string|max:255',
            'category_id'   => 'required|exists:categories,id',
            'condition'     => 'required|in:baik,rusak_ringan,rusak',
            'status'        => 'required|in:available,borrowed,late,maintenance',
            'stock_total'   => 'required|integer|min:1',
            'rental_price'  => 'nullable|numeric|min:0',
            'description'   => 'nullable|string|max:1000',
            'photo'         => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = [
            'name'          => $request->name,
            'category_id'   => $request->category_id,
            'condition'     => $request->condition,
            'status'        => $request->status,
            'stock_total'   => $request->stock_total,
            'rental_price'  => $request->rental_price ?? 0,
            'description'   => $request->description,
        ];

        if ($request->hasFile('photo') && $request->file('photo')->isValid()) {
            if ($tool->photo) {
                Storage::disk('public')->delete($tool->photo);
            }
            $data['photo'] = $request->file('photo')->store('tools', 'public');
        }

        // Kalau stock_total diubah dan lebih kecil dari available
        if ($request->stock_total < $tool->stock_available) {
            $data['stock_available'] = $request->stock_total;
        }

        // Kalau stock_available 0 → ubah status
        if (($data['stock_available'] ?? $tool->stock_available) == 0) {
            $data['status'] = 'borrowed';
        }

        $tool->update($data);

        return redirect()->route('tools.index')
            ->with('success', 'Data alat berhasil diperbarui');
    }

    public function destroy(Tool $tool)
    {
        if ($tool->rentals()->exists()) {
            return back()->with(
                'error',
                'Alat tidak bisa dihapus karena sudah memiliki data peminjaman'
            );
        }

        if ($tool->photo) {
            Storage::disk('public')->delete($tool->photo);
        }

        $tool->delete();

        return back()->with('success', 'Alat berhasil dihapus');
    }

    public function showPhoto(Tool $tool)
    {
        if (!$tool->photo) {
            abort(404);
        }

        return response()->file(storage_path('app/public/' . $tool->photo));
    }

    /*
    |--------------------------------------------------------------------------
    | TAMBAH STOK KHUSUS
    |--------------------------------------------------------------------------
    */

    public function tambahStok(Tool $tool)
    {
        return view('tools.tambah-stok', compact('tool'));
    }

    public function prosesTambahStok(Request $request, Tool $tool)
    {
        $request->validate([
            'jumlah' => 'required|integer|min:1'
        ]);

        $tool->stock_total += $request->jumlah;
        $tool->stock_available += $request->jumlah;

        // Jika sebelumnya stok 0 dan status borrowed
        if ($tool->stock_available > 0 && $tool->status === 'borrowed') {
            $tool->status = 'available';
        }

        $tool->save();

        return redirect()->route('tools.index')
            ->with('success', 'Stok berhasil ditambahkan');
    }
}