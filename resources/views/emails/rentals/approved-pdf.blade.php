<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Surat Peminjaman Alat</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Roboto&display=swap');

        body { font-family: 'Roboto', sans-serif; line-height: 1.5; margin: 30px; color: #333; }
        header { display: flex; align-items: center; margin-bottom: 20px; border-bottom: 2px solid #555; padding-bottom: 10px; }
        header img { height: 80px; margin-right: 20px; }
        header h1 { font-size: 24px; margin: 0; }
        header p { margin: 2px 0 0 0; font-size: 14px; color: #555; }
        h2 { text-align: center; margin-top: 20px; margin-bottom: 20px; color: #444; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #333; padding: 8px 10px; text-align: left; }
        th { background-color: #f0f0f0; }
        .rules { font-size: 13px; background-color: #f9f9f9; border: 1px dashed #aaa; padding: 10px; margin-top: 20px; }
        .signature { margin-top: 50px; display: flex; justify-content: space-between; }
        .signature div { text-align: center; }
        .signature img { height: 50px; margin-top: 5px; }
    </style>
</head>
<body>

<header>
    <img src="{{ public_path('storage/logo-smk.jpg') }}" alt="Logo SMK Informatika Utama">
    <div>
        <h1>SMK INFORMATIKA UTAMA</h1>
        <p> Kompleks PT.PLN P2B TJBB, Krukut, Kec. Limo, Kota Depok, Jawa Barat 16514</p>
        <p>Email:  smki-utama@smki-gratis.sch.id | Telp: (021) 7530843</p>
    </div>
</header>

<h2>SURAT PEMINJAMAN ALAT</h2>

<table>
    <tr><th>Nama Peminjam</th><td>{{ $rental->user->name }}</td></tr>
    <tr><th>Alat</th><td>{{ $rental->tool->name }}</td></tr>
    <tr><th>Jumlah</th><td>{{ $rental->quantity }}</td></tr>
    <tr><th>Tanggal Pinjam</th><td>{{ $rental->start_date }} s/d {{ $rental->end_date }}</td></tr>
    <tr><th>Status</th><td>{{ ucfirst($rental->approval_status) }}</td></tr>
</table>

<div class="rules">
    <h3>Peraturan Peminjaman:</h3>
    <ol>
        <li>Barang harus dikembalikan dalam kondisi baik dan lengkap.</li>
        <li>Dilarang merusak atau mengubah fungsi alat.</li>
        <li>Apabila alat rusak atau hilang, peminjam bertanggung jawab penuh.</li>
        <li>Harap tunjukkan surat ini kepada pengurus saat mengambil alat.</li>
        <li>Waktu pengembalian harus sesuai tanggal yang tertera di surat.</li>
    </ol>
</div>

<div class="signature">
    <div>
        <p>Peminjam</p>
        @if($rental->signature && file_exists(storage_path('app/public/signatures/' . $rental->signature)))
            <img src="{{ storage_path('app/public/signatures/' . $rental->signature) }}" alt="Signature Peminjam">
        @else
            <p>( {{ $rental->user->name }} )</p>
        @endif
    </div>



<p style="margin-top:30px; font-size:12px; color:#555;">
    Surat berlaku sejak tanggal {{ $rental->start_date }} hingga {{ $rental->end_date }}.
</p>

</body>
</html>
