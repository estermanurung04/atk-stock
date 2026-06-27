<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Purchase Order</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        .kop { margin-bottom: 20px; overflow: hidden; }
        .kop-logo { float: left; width: 80px; margin-right: 15px; }
        .kop-logo img { width: 80px; }
        .kop-text { text-align: center; }
        .kop h1 { margin: 0; font-size: 16px; letter-spacing: 1px; }
        .kop h2, .kop h3 { margin: 2px 0; font-size: 13px; }
        .kop p { margin: 6px 0 0; font-size: 11px; }
        .kop .separator { margin-top: 10px; border-bottom: 1px solid #000; clear: both; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #0a3a5c; padding-bottom: 10px; }
        .header h2 { color: #0a3a5c; margin: 0; }
        .header h4 { color: #f9b81b; margin: 5px 0; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid black; padding: 8px; }
        th { background: #0a3a5c; color: white; }
        .text-center { text-align: center; }
        .signature { margin-top: 50px; width: 100%; }
        .signature td { border: none; text-align: center; }
        .garis { border-top: 1px solid black; width: 80%; margin: 30px auto 5px auto; }
        .footer { margin-top: 30px; text-align: center; font-size: 10px; color: gray; }
    </style>
</head>
<body>

@php $logo = 'data:image/jpeg;base64,'.base64_encode(file_get_contents(public_path('images/logo.jpg'))); @endphp

<div class="kop">
    <div class="kop-logo">
        <img src="{{ $logo }}" alt="Logo BBWS Sumatera II">
    </div>
    <div class="kop-text">
        <h1>KEMENTERIAN PEKERJAAN UMUM</h1>
        <h2>DIREKTORAT JENDERAL SUMBER DAYA AIR</h2>
        <h2>BALAI BESAR WILAYAH SUNGAI SUMATERA II MEDAN</h2>
        <h3>SATUAN KERJA OPERASI DAN PEMELIHARAAN SUMBER DAYA AIR SUMATERA II</h3>
        <p>Jln Jend Besar DR. A.H. Nasution No. 30 Pkl Mansyur Telp. (061) 7861522 – 7861455 Kode Pos 20143</p>
    </div>
    <div class="separator"></div>
</div>

<div class="header">
    <h2>SATKER OPERASI DAN PEMELIHARAAN SDA SII</h2>
    <h4>SURAT PESANAN PEMBELIAN BARANG ATK</h4>
    <p><strong>Purchase Order (PO)</strong></p>
</div>

<p><strong>Nomor PO:</strong> {{ $permintaan->nomor_po }}</p>
<p><strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($permintaan->tanggal_permintaan)->format('d F Y') }}</p>

<p><strong>Kepada Yth,</strong><br>CV. PRATAMA MANDIRI<br>Supplier ATK Terpercaya<br>Medan</p>

<p>Dengan hormat,<br>Bersama ini kami memesan barang-barang sebagai berikut:</p>

<table>
    <thead>
        <tr><th class="text-center">No</th><th>Kode Barang</th><th>Nama Barang</th><th class="text-center">Jumlah</th><th class="text-center">Satuan</th></tr>
    </thead>
    <tbody>
        @foreach($daftarBarang as $item)
        <tr>
            <td class="text-center">{{ $loop->iteration }}</td>
            <td>{{ $item['kode'] }}</td>
            <td>{{ $item['nama'] }}</td>
            <td class="text-center">{{ number_format($item['jumlah']) }}</td>
            <td class="text-center">{{ $item['satuan'] }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<p>Mohon kesediaan Bapak/Ibu untuk segera memproses pesanan ini. Barang akan diambil/dikirim setelah ada konfirmasi lebih lanjut.</p>
<p>Atas perhatian dan kerjasamanya, kami ucapkan terima kasih.</p>

<table class="signature">
    <tr>
        <td style="width: 50%;">
            Petugas ATK OP II<br><br><br><br>
            ________________________
        </td>
        <td style="width: 50%;">
            Mengetahui,<br>Koordinator Administrasi<br><br><br><br>
            ________________________
        </td>
    </tr>
</table>

<div class="footer">
    Dokumen ini dibuat oleh Sistem Informasi Manajemen Stok ATK<br>
    Balai Besar Wilayah Sungai Sumatera II Medan - Satker OP II
</div>

</body>
</html>