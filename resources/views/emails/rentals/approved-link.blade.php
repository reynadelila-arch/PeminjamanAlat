<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Peminjaman Disetujui</title>
</head>
<body>
    <p>Halo {{ $rental->user->name }},</p>

    <p>Selamat! Peminjaman alat <strong>{{ $rental->tool->name }}</strong> Anda telah <strong>disetujui</strong> oleh admin.</p>

    <p>Silakan klik link di bawah ini untuk mengunduh surat PDF:</p>

    <p><a href="{{ $pdfUrl }}" target="_blank" style="display:inline-block;padding:10px 20px;background:#4CAF50;color:white;text-decoration:none;border-radius:5px;">Download PDF</a></p>

    <p>Terima kasih,</p>
    <p><strong>{{ config('app.name') }}</strong></p>
</body>
</html>
