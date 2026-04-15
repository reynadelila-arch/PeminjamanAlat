<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Surat Peminjaman</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; line-height: 1.5; }
        h2 { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
    </style>
</head>
<body>
    <h2>Surat Peminjaman Alat</h2>
    <p>Nama: {{ $rental->user->name }}</p>
    <p>Alat: {{ $rental->tool->name }}</p>
    <p>Jumlah: {{ $rental->quantity }}</p>
    <p>Tanggal Pinjam: {{ $rental->start_date }} s/d {{ $rental->end_date }}</p>
    <p>Status: {{ ucfirst($rental->approval_status) }}</p>

    <p>Silakan tunjukkan surat ini kepada pengurus saat mengambil alat.</p>
</body>
</html>
