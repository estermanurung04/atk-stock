<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Stok ATK</title>
    <style>
        body { font-family: 'Arial', sans-serif; font-size: 12px; }
        .kop { margin-bottom: 20px; overflow: hidden; }
        .kop-logo { float: left; width: 80px; margin-right: 15px; }
        .kop-logo img { width: 80px; }
        .kop-text { text-align: center; }
        .kop h1 { margin: 0; font-size: 16px; letter-spacing: 1px; }
        .kop h2, .kop h3 { margin: 2px 0; font-size: 13px; }
        .kop p { margin: 6px 0 0; font-size: 11px; }
        .kop .separator { margin-top: 10px; border-bottom: 1px solid #000; clear: both; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h2 { margin-bottom: 5px; }
        .header h4 { margin: 0; color: #555; }
        .periode { text-align: center; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #000; padding: 6px; vertical-align: top; }
        th { background-color: #f0f0f0; text-align: center; }
        .text-center { text-align: center; }
        .footer { margin-top: 30px; text-align: right; }
        .badge { background-color: #f0f0f0; padding: 2px 5px; }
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
        <h2>LAPORAN STOK BARANG ATK</h2>
        <h4>Balai Besar Wilayah Sungai Sumatera II Medan</h4>
        <h4>Divisi Satker Operasi & Pemeliharaan SDA SII</h4>
    </div>
    <div class="periode">
        <strong>Periode: {{ $nama_bulan }} {{ $tahun }}</strong>
    </div>

    <h4>A. MUTASI STOK</h4>
    <table>
        <thead>
            <tr><th>No</th><th>Tanggal</th><th>Barang</th><th>Jenis</th><th>Jumlah</th><th>Keterangan/Tujuan</th></tr>
        </thead>
        <tbody>
            @foreach($mutasi as $index => $m)
            <tr>
                <td class="text-center">{{ $index+1 }}</td>
                <td>{{ $m->tanggal }}</td>
                <td>{{ $m->barang->nama_barang }}</td>
                <td class="text-center">{{ ucfirst($m->jenis) }}</td>
                <td class="text-center">{{ $m->jumlah }} {{ $m->barang->satuan }}</td>
                <td>{{ $m->tujuan_keterangan ?? '-' }}</td>
            </tr>
            @endforeach
            @if($mutasi->isEmpty())
            <tr><td colspan="6" class="text-center">Tidak ada transaksi pada periode ini</td></tr>
            @endif
        </tbody>
    </table>

    <h4>B. STOK AKHIR PERIODE</h4>
    <table>
        <thead>
            <tr><th>No</th><th>Nama Barang</th><th>Satuan</th><th>Stok Akhir</th></tr>
        </thead>
        <tbody>
            @foreach($stokAkhir as $index => $s)
            <tr>
                <td class="text-center">{{ $index+1 }}</td>
                <td>{{ $s->nama_barang }}</td>
                <td class="text-center">{{ $s->satuan }}</td>
                <td class="text-center">{{ $s->stok_akhir }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Medan, {{ $tanggal_cetak }}<br>
        Petugas Gudang ATK<br><br><br><br>
        <br>
        ________________________
    </div>
</body>
</html>