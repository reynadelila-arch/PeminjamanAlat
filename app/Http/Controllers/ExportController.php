<?php

namespace App\Http\Controllers;

use App\Models\Rental;
use App\Models\Tool;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ExportController extends Controller
{
    private function authorize()
    {
        if (!Auth::user()->isAdmin() && !Auth::user()->isSuperAdmin()) {
            abort(403);
        }
    }

    // ─── EXPORT EXCEL (CSV) ─────────────────────────────────────

    public function exportRentalsExcel(Request $request)
    {
        $this->authorize();

        $query = Rental::with(['user', 'tool', 'tool.category'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->from);
        }
        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->to);
        }

        $rentals  = $query->get();
        $filename = 'data-peminjaman-' . now()->format('Ymd-His') . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($rentals) {
            $handle = fopen('php://output', 'w');
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF)); // BOM UTF-8

            fputcsv($handle, [
                'No', 'Nama Peminjam', 'Email', 'Nama Alat', 'Kategori',
                'Jumlah', 'Jenis', 'Tgl Mulai', 'Tgl Selesai', 'Tgl Kembali',
                'Status', 'Approval', 'Total Biaya', 'Denda', 'Dibuat'
            ]);

            foreach ($rentals as $i => $r) {
                fputcsv($handle, [
                    $i + 1,
                    $r->user->name ?? '-',
                    $r->user->email ?? '-',
                    $r->tool->name ?? '-',
                    $r->tool->category->name ?? '-',
                    $r->quantity,
                    ucfirst($r->rent_type),
                    $r->start_date,
                    $r->end_date,
                    $r->return_date ?? '-',
                    ucfirst($r->status),
                    ucfirst($r->approval_status),
                    'Rp ' . number_format($r->total_cost, 0, ',', '.'),
                    'Rp ' . number_format($r->fine ?? 0, 0, ',', '.'),
                    $r->created_at->format('d/m/Y H:i'),
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportUsersExcel()
    {
        $this->authorize();

        $users    = User::withCount('rentals')->latest()->get();
        $filename = 'data-users-' . now()->format('Ymd-His') . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($users) {
            $handle = fopen('php://output', 'w');
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($handle, ['No', 'Nama', 'Email', 'Role', 'Total Peminjaman', 'Terdaftar']);

            foreach ($users as $i => $u) {
                fputcsv($handle, [
                    $i + 1,
                    $u->name,
                    $u->email,
                    ucfirst($u->role),
                    $u->rentals_count,
                    $u->created_at->format('d/m/Y'),
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportToolsExcel()
    {
        $this->authorize();

        $tools    = Tool::with('category')->latest()->get();
        $filename = 'data-alat-' . now()->format('Ymd-His') . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($tools) {
            $handle = fopen('php://output', 'w');
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($handle, ['No', 'Kode', 'Nama Alat', 'Kategori', 'Stok Total', 'Stok Tersedia', 'Harga Sewa/Hari', 'Status']);

            foreach ($tools as $i => $t) {
                fputcsv($handle, [
                    $i + 1,
                    $t->code ?? '-',
                    $t->name,
                    $t->category->name ?? '-',
                    $t->stock ?? 0,
                    $t->stock_available,
                    'Rp ' . number_format($t->rental_price ?? 0, 0, ',', '.'),
                    ucfirst($t->status),
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    // ─── EXPORT PDF ─────────────────────────────────────────────

    public function exportRentalsPdf(Request $request)
    {
        $this->authorize();

        $query = Rental::with(['user', 'tool', 'tool.category'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->from);
        }
        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->to);
        }

        $rentals  = $query->get();
        $filename = 'laporan-peminjaman-' . now()->format('Ymd-His') . '.pdf';
        $html     = $this->buildRentalsPdfHtml($rentals, $request);

        // Coba wkhtmltopdf dulu
        if (shell_exec('which wkhtmltopdf')) {
            $tmpHtml = tempnam(sys_get_temp_dir(), 'rental_') . '.html';
            $tmpPdf  = tempnam(sys_get_temp_dir(), 'rental_') . '.pdf';

            file_put_contents($tmpHtml, $html);
            shell_exec("wkhtmltopdf --page-size A4 --orientation Landscape {$tmpHtml} {$tmpPdf} 2>/dev/null");

            if (file_exists($tmpPdf)) {
                $pdf = file_get_contents($tmpPdf);
                unlink($tmpHtml);
                unlink($tmpPdf);

                return response($pdf, 200, [
                    'Content-Type'        => 'application/pdf',
                    'Content-Disposition' => "attachment; filename=\"{$filename}\"",
                ]);
            }
        }

        // Fallback: HTML print-ready (browser print to PDF)
        return response($html, 200, ['Content-Type' => 'text/html']);
    }

    private function buildRentalsPdfHtml($rentals, $request)
    {
        $filterInfo = '';
        if ($request->filled('status')) $filterInfo .= ' | Status: ' . ucfirst($request->status);
        if ($request->filled('from'))   $filterInfo .= ' | Dari: ' . $request->from;
        if ($request->filled('to'))     $filterInfo .= ' | Sampai: ' . $request->to;

        $rows = '';
        foreach ($rentals as $i => $r) {
            $statusColor = match ($r->status) {
                'active'                  => '#1d4ed8',
                'returned'                => '#15803d',
                'late'                    => '#dc2626',
                'waiting_return_approval' => '#7c3aed',
                default                   => '#64748b',
            };

            $rows .= "<tr>
                <td style='text-align:center'>" . ($i + 1) . "</td>
                <td>" . htmlspecialchars($r->user->name ?? '-') . "</td>
                <td>" . htmlspecialchars($r->tool->name ?? '-') . "</td>
                <td>" . htmlspecialchars($r->tool->category->name ?? '-') . "</td>
                <td style='text-align:center'>" . $r->quantity . "</td>
                <td>" . $r->start_date . "</td>
                <td>" . $r->end_date . "</td>
                <td style='color:{$statusColor};font-weight:600'>" . ucfirst($r->status) . "</td>
                <td style='text-align:right'>Rp " . number_format($r->total_cost, 0, ',', '.') . "</td>
                <td style='text-align:right;color:#dc2626'>Rp " . number_format($r->fine ?? 0, 0, ',', '.') . "</td>
            </tr>";
        }

        $totalCost = number_format($rentals->sum('total_cost'), 0, ',', '.');
        $totalFine = number_format($rentals->sum('fine'), 0, ',', '.');
        $generated = now()->format('d F Y H:i') . ' WIB';

        return "<!DOCTYPE html>
<html lang='id'>
<head>
<meta charset='UTF-8'>
<style>
    * { margin:0; padding:0; box-sizing:border-box; }
    body { font-family:Arial,sans-serif; font-size:11px; color:#1e293b; background:#fff; padding:20px; }
    .header { text-align:center; margin-bottom:20px; border-bottom:3px solid #7c3aed; padding-bottom:12px; }
    .header h1 { font-size:20px; color:#7c3aed; font-weight:800; }
    .header p { color:#64748b; font-size:11px; margin-top:4px; }
    .meta { display:flex; justify-content:space-between; margin-bottom:16px; font-size:10px; color:#64748b; }
    table { width:100%; border-collapse:collapse; }
    thead tr { background:linear-gradient(135deg,#7c3aed,#ec4899); color:white; }
    th { padding:8px 6px; text-align:left; font-size:10px; font-weight:700; text-transform:uppercase; }
    td { padding:7px 6px; border-bottom:1px solid #f1f5f9; }
    tr:nth-child(even) td { background:#faf5ff; }
    .footer { margin-top:16px; padding-top:12px; border-top:2px solid #e2e8f0; display:flex; justify-content:space-between; }
    .total-box { background:#faf5ff; border:1px solid #ddd6fe; padding:10px 16px; border-radius:6px; font-size:11px; }
    .total-box strong { color:#7c3aed; }
    @media print { body { padding:0; } @page { size:A4 landscape; margin:15mm; } }
</style>
</head>
<body>
<div class='header'>
    <h1>LAPORAN DATA PEMINJAMAN</h1>
    <p>Sistem Manajemen Peminjaman Alat{$filterInfo}</p>
</div>
<div class='meta'>
    <span>Total: <strong>{$rentals->count()} peminjaman</strong></span>
    <span>Dicetak: {$generated}</span>
</div>
<table>
    <thead>
        <tr>
            <th style='text-align:center'>No</th>
            <th>Peminjam</th>
            <th>Alat</th>
            <th>Kategori</th>
            <th style='text-align:center'>Qty</th>
            <th>Tgl Mulai</th>
            <th>Tgl Selesai</th>
            <th>Status</th>
            <th style='text-align:right'>Biaya</th>
            <th style='text-align:right'>Denda</th>
        </tr>
    </thead>
    <tbody>{$rows}</tbody>
</table>
<div class='footer'>
    <div class='total-box'>
        Total Biaya: <strong>Rp {$totalCost}</strong> &nbsp;|&nbsp;
        Total Denda: <strong style='color:#dc2626'>Rp {$totalFine}</strong>
    </div>
    <div style='color:#94a3b8;font-size:10px;align-self:flex-end'>
        Sistem Peminjaman Alat — {$generated}
    </div>
</div>
<script>window.onload = function(){ window.print(); }</script>
</body>
</html>";
    }
}