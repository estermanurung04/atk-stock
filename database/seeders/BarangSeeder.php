<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Barang;
use App\Models\Stok;

class BarangSeeder extends Seeder
{
    public function run(): void
    {
        $barang = [
            // Kertas & Glossy (id_kategori = 1)
            ['kode_barang'=>'ATK-001','nama_barang'=>'Kertas HVS A3 70 gr Paper One','id_kategori'=>1,'satuan'=>'Rim','harga'=>96000,'stok_minimal'=>2],
            ['kode_barang'=>'ATK-002','nama_barang'=>'Kertas HVS A3 80 gr Paper One','id_kategori'=>1,'satuan'=>'Rim','harga'=>106000,'stok_minimal'=>2],
            ['kode_barang'=>'ATK-003','nama_barang'=>'Kertas HVS A4 75 gr Paper One','id_kategori'=>1,'satuan'=>'Rim','harga'=>50000,'stok_minimal'=>5],
            ['kode_barang'=>'ATK-004','nama_barang'=>'Kertas HVS F4 75 gr Paper One','id_kategori'=>1,'satuan'=>'Rim','harga'=>56000,'stok_minimal'=>5],
            ['kode_barang'=>'ATK-005','nama_barang'=>'Kertas HVS F4 80 gr Paper One','id_kategori'=>1,'satuan'=>'Rim','harga'=>64000,'stok_minimal'=>5],
            ['kode_barang'=>'ATK-006','nama_barang'=>'Kertas HVS A4 80 gr Paper One','id_kategori'=>1,'satuan'=>'Rim','harga'=>58000,'stok_minimal'=>5],
            ['kode_barang'=>'ATK-007','nama_barang'=>'Kertas HVS F4 80 gr Sinar Dunia','id_kategori'=>1,'satuan'=>'Rim','harga'=>64000,'stok_minimal'=>5],
            ['kode_barang'=>'ATK-008','nama_barang'=>'Kertas HVS A4 70 gr Natural','id_kategori'=>1,'satuan'=>'Rim','harga'=>49000,'stok_minimal'=>5],
            ['kode_barang'=>'ATK-009','nama_barang'=>'Kertas HVS F4 70 gr Happy','id_kategori'=>1,'satuan'=>'Rim','harga'=>55000,'stok_minimal'=>5],
            ['kode_barang'=>'ATK-010','nama_barang'=>'Kertas HVS F4 80 gr SIDU','id_kategori'=>1,'satuan'=>'Rim','harga'=>64000,'stok_minimal'=>5],
            ['kode_barang'=>'ATK-011','nama_barang'=>'Kertas HVS A4 75 gr April','id_kategori'=>1,'satuan'=>'Rim','harga'=>50000,'stok_minimal'=>5],
            ['kode_barang'=>'ATK-012','nama_barang'=>'Kertas HVS A4 70 gr','id_kategori'=>1,'satuan'=>'Rim','harga'=>49800,'stok_minimal'=>5],
            ['kode_barang'=>'ATK-013','nama_barang'=>'Kertas HVS A4 80 gr','id_kategori'=>1,'satuan'=>'Rim','harga'=>58000,'stok_minimal'=>5],
            ['kode_barang'=>'ATK-014','nama_barang'=>'Kertas HVS F4 80 gr','id_kategori'=>1,'satuan'=>'Rim','harga'=>64000,'stok_minimal'=>5],
            ['kode_barang'=>'ATK-015','nama_barang'=>'Kertas HVS 80 gr A3','id_kategori'=>1,'satuan'=>'Rim','harga'=>106000,'stok_minimal'=>2],
            ['kode_barang'=>'ATK-016','nama_barang'=>'Kertas Jeruk','id_kategori'=>1,'satuan'=>'Bks','harga'=>51000,'stok_minimal'=>3],
            ['kode_barang'=>'ATK-017','nama_barang'=>'Glossy Paper A4 isi 20 Mitsubishi','id_kategori'=>1,'satuan'=>'Pak','harga'=>195500,'stok_minimal'=>1],
            ['kode_barang'=>'ATK-018','nama_barang'=>'Glossy Photo Paper A4 115 gr','id_kategori'=>1,'satuan'=>'Bks','harga'=>75900,'stok_minimal'=>2],
            ['kode_barang'=>'ATK-019','nama_barang'=>'Glossy Photo Paper A4 230 gsm','id_kategori'=>1,'satuan'=>'Buah','harga'=>20100,'stok_minimal'=>5],
            ['kode_barang'=>'ATK-020','nama_barang'=>'Kertas Foto F4 70 gsm','id_kategori'=>1,'satuan'=>'Rim','harga'=>217000,'stok_minimal'=>1],
            ['kode_barang'=>'ATK-021','nama_barang'=>'Kertas Foto A4 180 gr','id_kategori'=>1,'satuan'=>'Rim','harga'=>34500,'stok_minimal'=>2],
            
            // Amplop (id_kategori = 2)
            ['kode_barang'=>'ATK-022','nama_barang'=>'Amplop Coklat Tali Uk Folio','id_kategori'=>2,'satuan'=>'Kotak','harga'=>27500,'stok_minimal'=>3],
            ['kode_barang'=>'ATK-023','nama_barang'=>'Amplop Coklat B4','id_kategori'=>2,'satuan'=>'Kotak','harga'=>149000,'stok_minimal'=>1],
            ['kode_barang'=>'ATK-024','nama_barang'=>'Amplop Coklat Kecil','id_kategori'=>2,'satuan'=>'Kotak','harga'=>21800,'stok_minimal'=>5],
            ['kode_barang'=>'ATK-025','nama_barang'=>'Amplop Putih Besar','id_kategori'=>2,'satuan'=>'Kotak','harga'=>19500,'stok_minimal'=>5],
            ['kode_barang'=>'ATK-026','nama_barang'=>'Amplop Putih Tebal','id_kategori'=>2,'satuan'=>'Kotak','harga'=>43500,'stok_minimal'=>3],
            
            // DVD/CD (id_kategori = 3)
            ['kode_barang'=>'ATK-027','nama_barang'=>'CD-R Verbatim 52X','id_kategori'=>3,'satuan'=>'Keping','harga'=>4600,'stok_minimal'=>10],
            ['kode_barang'=>'ATK-028','nama_barang'=>'DVD-R 16X Sony','id_kategori'=>3,'satuan'=>'Keping','harga'=>5700,'stok_minimal'=>10],
            ['kode_barang'=>'ATK-029','nama_barang'=>'DVD-R 16X Verbatim','id_kategori'=>3,'satuan'=>'Keping','harga'=>11500,'stok_minimal'=>5],
            ['kode_barang'=>'ATK-030','nama_barang'=>'DVD-RW 4X Verbatim','id_kategori'=>3,'satuan'=>'Keping','harga'=>16000,'stok_minimal'=>5],
            
            // Ballpoint/Pensil (id_kategori = 4)
            ['kode_barang'=>'ATK-031','nama_barang'=>'Ballpoint Standard 0.5','id_kategori'=>4,'satuan'=>'Lusin','harga'=>19000,'stok_minimal'=>5],
            ['kode_barang'=>'ATK-032','nama_barang'=>'Ballpoint Biasa','id_kategori'=>4,'satuan'=>'Lusin','harga'=>21000,'stok_minimal'=>5],
            ['kode_barang'=>'ATK-033','nama_barang'=>'Pilot Ballpoint','id_kategori'=>4,'satuan'=>'Lusin','harga'=>19000,'stok_minimal'=>5],
            ['kode_barang'=>'ATK-034','nama_barang'=>'Ballpoint Faber Castle','id_kategori'=>4,'satuan'=>'Lusin','harga'=>99800,'stok_minimal'=>2],
            ['kode_barang'=>'ATK-035','nama_barang'=>'Ballpoint My Gel Hitam','id_kategori'=>4,'satuan'=>'Lusin','harga'=>68000,'stok_minimal'=>3],
            ['kode_barang'=>'ATK-036','nama_barang'=>'Pensil Biasa','id_kategori'=>4,'satuan'=>'Lusin','harga'=>10300,'stok_minimal'=>5],
            ['kode_barang'=>'ATK-037','nama_barang'=>'Pensil 2B Faber Castle','id_kategori'=>4,'satuan'=>'Lusin','harga'=>42500,'stok_minimal'=>3],
            ['kode_barang'=>'ATK-038','nama_barang'=>'Ballpoint Uniball Signo Biru','id_kategori'=>4,'satuan'=>'Buah','harga'=>18200,'stok_minimal'=>5],
            
            // Buku & Agenda (id_kategori = 5)
            ['kode_barang'=>'ATK-039','nama_barang'=>'Buku Kas Kiky isi 100 lbr Kwarto','id_kategori'=>5,'satuan'=>'Buah','harga'=>27000,'stok_minimal'=>2],
            ['kode_barang'=>'ATK-040','nama_barang'=>'Buku Kas Kiky isi 100 lbr Folio','id_kategori'=>5,'satuan'=>'Buah','harga'=>85000,'stok_minimal'=>2],
            ['kode_barang'=>'ATK-041','nama_barang'=>'Buku Agenda Surat Keluar/Masuk','id_kategori'=>5,'satuan'=>'Buah','harga'=>92000,'stok_minimal'=>2],
            ['kode_barang'=>'ATK-042','nama_barang'=>'Buku Tulis Kiky Isi 100 Ibr Folio','id_kategori'=>5,'satuan'=>'Buah','harga'=>40000,'stok_minimal'=>3],
            
            // Map & Odner (id_kategori = 6)
            ['kode_barang'=>'ATK-043','nama_barang'=>'Map Biasa Folio','id_kategori'=>6,'satuan'=>'Buah','harga'=>1800,'stok_minimal'=>10],
            ['kode_barang'=>'ATK-044','nama_barang'=>'Map Odner Folio','id_kategori'=>6,'satuan'=>'Buah','harga'=>33000,'stok_minimal'=>5],
            ['kode_barang'=>'ATK-045','nama_barang'=>'Box File','id_kategori'=>6,'satuan'=>'Buah','harga'=>29500,'stok_minimal'=>5],
            ['kode_barang'=>'ATK-046','nama_barang'=>'Map Plastik Folio','id_kategori'=>6,'satuan'=>'Buah','harga'=>11500,'stok_minimal'=>10],
            
            // Lem & Perekat (id_kategori = 7)
            ['kode_barang'=>'ATK-047','nama_barang'=>'Lem UHU Stick 21 gr','id_kategori'=>7,'satuan'=>'Buah','harga'=>23000,'stok_minimal'=>5],
            ['kode_barang'=>'ATK-048','nama_barang'=>'Lem Kertas UHU Tube Besar 35 gr','id_kategori'=>7,'satuan'=>'Buah','harga'=>34500,'stok_minimal'=>3],
            ['kode_barang'=>'ATK-049','nama_barang'=>'Lem Kertas FOX','id_kategori'=>7,'satuan'=>'Buah','harga'=>11500,'stok_minimal'=>5],
            
            // Tinta & Catridge (id_kategori = 8)
            ['kode_barang'=>'ATK-050','nama_barang'=>'Catrige HP 955XL Black','id_kategori'=>8,'satuan'=>'Pcs','harga'=>565000,'stok_minimal'=>2],
            ['kode_barang'=>'ATK-051','nama_barang'=>'Tinta Epson 664 BK 70 ml','id_kategori'=>8,'satuan'=>'Botol','harga'=>97000,'stok_minimal'=>3],
            ['kode_barang'=>'ATK-052','nama_barang'=>'Tinta Epson 664 C 70 ml','id_kategori'=>8,'satuan'=>'Botol','harga'=>97000,'stok_minimal'=>3],
            ['kode_barang'=>'ATK-053','nama_barang'=>'Tinta Epson 664 M 70 ml','id_kategori'=>8,'satuan'=>'Botol','harga'=>97000,'stok_minimal'=>3],
            ['kode_barang'=>'ATK-054','nama_barang'=>'Tinta Epson 664 Y 70 ml','id_kategori'=>8,'satuan'=>'Botol','harga'=>97000,'stok_minimal'=>3],
            ['kode_barang'=>'ATK-055','nama_barang'=>'Refil Toner HP 107A Compatible','id_kategori'=>8,'satuan'=>'Buah','harga'=>175000,'stok_minimal'=>2],
            ['kode_barang'=>'ATK-056','nama_barang'=>'Tinta Canon 790 BK 135 ml','id_kategori'=>8,'satuan'=>'Botol','harga'=>177000,'stok_minimal'=>2],
            
            // Spidol & Stabilo (id_kategori = 9)
            ['kode_barang'=>'ATK-057','nama_barang'=>'Spidol Snowman G-12 T','id_kategori'=>9,'satuan'=>'Buah','harga'=>13000,'stok_minimal'=>5],
            ['kode_barang'=>'ATK-058','nama_barang'=>'Spidol Hitam Non Permanen','id_kategori'=>9,'satuan'=>'Buah','harga'=>10300,'stok_minimal'=>5],
            ['kode_barang'=>'ATK-059','nama_barang'=>'Stabilo Kenko','id_kategori'=>9,'satuan'=>'Buah','harga'=>6600,'stok_minimal'=>5],
            ['kode_barang'=>'ATK-060','nama_barang'=>'Stabilo Boss','id_kategori'=>9,'satuan'=>'Buah','harga'=>6900,'stok_minimal'=>5],
            
            // Pelubang & Hekter (id_kategori = 10)
            ['kode_barang'=>'ATK-061','nama_barang'=>'Pelubang Kertas MAX A','id_kategori'=>10,'satuan'=>'Buah','harga'=>100000,'stok_minimal'=>1],
            ['kode_barang'=>'ATK-062','nama_barang'=>'Hekter Max HD-10','id_kategori'=>10,'satuan'=>'Buah','harga'=>13200,'stok_minimal'=>3],
            ['kode_barang'=>'ATK-063','nama_barang'=>'Hekter Besar No.03','id_kategori'=>10,'satuan'=>'Buah','harga'=>40200,'stok_minimal'=>2],
            ['kode_barang'=>'ATK-064','nama_barang'=>'Rautan Faber Castle 120 LV','id_kategori'=>10,'satuan'=>'Pcs','harga'=>6700,'stok_minimal'=>5],
            ['kode_barang'=>'ATK-065','nama_barang'=>'Isi Hekter No.10 MAX','id_kategori'=>10,'satuan'=>'Kotak','harga'=>2700,'stok_minimal'=>10],
            
            // Penggaris & Penghapus (id_kategori = 11)
            ['kode_barang'=>'ATK-066','nama_barang'=>'Penggaris Besi Butterfly 60 cm','id_kategori'=>11,'satuan'=>'Pcs','harga'=>31000,'stok_minimal'=>2],
            ['kode_barang'=>'ATK-067','nama_barang'=>'Penggaris Besi Kenko 60 cm','id_kategori'=>11,'satuan'=>'Pcs','harga'=>35000,'stok_minimal'=>2],
            ['kode_barang'=>'ATK-068','nama_barang'=>'Pensil Plastik Uk 30 cm','id_kategori'=>11,'satuan'=>'Buah','harga'=>2300,'stok_minimal'=>5],
            
            // Klip & Cutter & Isolasi (id_kategori = 12)
            ['kode_barang'=>'ATK-069','nama_barang'=>'Binder Klip No.105 Kenko','id_kategori'=>12,'satuan'=>'Buah','harga'=>3000,'stok_minimal'=>10],
            ['kode_barang'=>'ATK-070','nama_barang'=>'Paper Klip No.3 Atom','id_kategori'=>12,'satuan'=>'Buah','harga'=>5000,'stok_minimal'=>10],
            ['kode_barang'=>'ATK-071','nama_barang'=>'Lakban Hitam 2" Daimaru','id_kategori'=>12,'satuan'=>'Rol','harga'=>22000,'stok_minimal'=>5],
            ['kode_barang'=>'ATK-072','nama_barang'=>'Lakban Tranparan','id_kategori'=>12,'satuan'=>'Rol','harga'=>9500,'stok_minimal'=>5],
            ['kode_barang'=>'ATK-073','nama_barang'=>'Pisau Cutter Kecil A300','id_kategori'=>12,'satuan'=>'Buah','harga'=>5000,'stok_minimal'=>5],
            
            // HDD/Flash Disk (id_kategori = 13)
            ['kode_barang'=>'ATK-074','nama_barang'=>'HDD External Toshiba 500 GB','id_kategori'=>13,'satuan'=>'Buah','harga'=>655000,'stok_minimal'=>1],
            ['kode_barang'=>'ATK-075','nama_barang'=>'Flash Disk HP 16 Gb','id_kategori'=>13,'satuan'=>'Buah','harga'=>56000,'stok_minimal'=>2],
            ['kode_barang'=>'ATK-076','nama_barang'=>'Flash Disk Sandisk 32 Gb','id_kategori'=>13,'satuan'=>'Buah','harga'=>75000,'stok_minimal'=>2],
            ['kode_barang'=>'ATK-077','nama_barang'=>'Mouse USB Logitek','id_kategori'=>13,'satuan'=>'Buah','harga'=>84000,'stok_minimal'=>2],
            ['kode_barang'=>'ATK-078','nama_barang'=>'Keyboard USB Logitek','id_kategori'=>13,'satuan'=>'Buah','harga'=>135000,'stok_minimal'=>1],
            
            // Bantal Stempel (id_kategori = 14)
            ['kode_barang'=>'ATK-079','nama_barang'=>'Bantal Stempel Joyko No.0','id_kategori'=>14,'satuan'=>'Buah','harga'=>13000,'stok_minimal'=>3],
            ['kode_barang'=>'ATK-080','nama_barang'=>'Bantal Stempel Kenko No.1','id_kategori'=>14,'satuan'=>'Buah','harga'=>14100,'stok_minimal'=>3],
            ['kode_barang'=>'ATK-081','nama_barang'=>'Pita Mesin Tik Swallow','id_kategori'=>14,'satuan'=>'Rol','harga'=>35000,'stok_minimal'=>2],
            
            // Kalkulator (id_kategori = 15)
            ['kode_barang'=>'ATK-082','nama_barang'=>'Kalkulator Citizen SDC 810','id_kategori'=>15,'satuan'=>'Buah','harga'=>100000,'stok_minimal'=>2],
            ['kode_barang'=>'ATK-083','nama_barang'=>'Kalkulator Canon AS-220 RTS','id_kategori'=>15,'satuan'=>'Buah','harga'=>120000,'stok_minimal'=>2],
            
            // Kotak Arsip & Baterai (id_kategori = 16)
            ['kode_barang'=>'ATK-084','nama_barang'=>'Kotak File Ordner Bantex A4','id_kategori'=>16,'satuan'=>'Buah','harga'=>43700,'stok_minimal'=>2],
            ['kode_barang'=>'ATK-085','nama_barang'=>'Baterai Alkaline AA','id_kategori'=>16,'satuan'=>'Buah','harga'=>5100,'stok_minimal'=>8],
            ['kode_barang'=>'ATK-086','nama_barang'=>'Baterai Kalkulator CR 2032','id_kategori'=>16,'satuan'=>'Buah','harga'=>10000,'stok_minimal'=>5],
        ];

        foreach ($barang as $item) {
            $barangModel = Barang::create($item);
            Stok::create(['id_barang' => $barangModel->id, 'jumlah' => 0]);
        }
    }
}