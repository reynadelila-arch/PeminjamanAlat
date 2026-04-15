<?php

namespace App\Http\Controllers;

use App\Models\MaintenanceLog;
use App\Models\Tool;
use Illuminate\Http\Request;

class MaintenanceLogController extends Controller
{
    // TAMPIL SEMUA DATA MAINTENANCE
    public function index()
    {
        $maintenances = MaintenanceLog::with('tool')->latest()->get();
        return view('maintenance.index', compact('maintenances'));
    }

    // FORM TAMBAH MAINTENANCE
    public function create()
    {
        $tools = Tool::all();
        return view('maintenance.create', compact('tools'));
    }

    // SIMPAN DATA MAINTENANCE
    public function store(Request $request)
    {
        $request->validate([
            'tool_id' => 'required|exists:tools,id',
            'description' => 'required',
            'cost' => 'nullable|numeric',
            'maintenance_date' => 'required|date',
            'next_schedule' => 'nullable|date',
        ]);

        // SIMPAN MAINTENANCE
        MaintenanceLog::create($request->all());

        // UBAH STATUS ALAT JADI MAINTENANCE
        Tool::where('id', $request->tool_id)->update([
            'status' => 'maintenance'
        ]);

        return redirect()->route('maintenance.index')
            ->with('success', 'Data maintenance berhasil ditambahkan');
    }

    // DETAIL MAINTENANCE
    public function show(MaintenanceLog $maintenance)
    {
        return view('maintenance.show', compact('maintenance'));
    }

    // FORM EDIT
    public function edit(MaintenanceLog $maintenance)
    {
        $tools = Tool::all();
        return view('maintenance.edit', compact('maintenance', 'tools'));
    }

    // UPDATE DATA MAINTENANCE
    public function update(Request $request, MaintenanceLog $maintenance)
    {
        $request->validate([
            'tool_id' => 'required|exists:tools,id',
            'description' => 'required',
            'cost' => 'nullable|numeric',
            'maintenance_date' => 'required|date',
            'next_schedule' => 'nullable|date',
        ]);

        $maintenance->update($request->all());

        return redirect()->route('maintenance.index')
            ->with('success', 'Data maintenance berhasil diperbarui');
    }

    // HAPUS DATA MAINTENANCE
    public function destroy(MaintenanceLog $maintenance)
    {
        $maintenance->delete();

        return redirect()->route('maintenance.index')
            ->with('success', 'Data maintenance berhasil dihapus');
    }
}
