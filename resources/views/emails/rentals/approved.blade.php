<p>Halo {{ $rental->user->name }},</p>
<p>Selamat! Peminjaman alat <strong>{{ $rental->tool->name }}</strong> Anda telah <strong>disetujui</strong>.</p>
<p>Silakan tunjukkan email ini ke pengurus saat mengambil alat.</p>

<p>Detail Peminjaman:</p>
<ul>
    <li>Alat: {{ $rental->tool->name }}</li>
    <li>Jumlah: {{ $rental->quantity }}</li>
    <li>Tanggal Pinjam: {{ $rental->start_date }} s/d {{ $rental->end_date }}</li>
    <li>Status: {{ ucfirst($rental->approval_status) }}</li>
</ul>

<p>Terima kasih,</p>
<p><strong>{{ config('app.name') }}</strong></p>
