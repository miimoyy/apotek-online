<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Pelanggan;
use App\Models\Distributor;
use App\Models\JenisObat;
use App\Models\Obat;
use App\Models\MetodeBayar;
use App\Models\JenisPengiriman;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ===== USERS (Admin/Staff) =====
        User::create([
            'name' => 'Admin Apotek',
            'email' => 'admin@apotekonline.com',
            'password' => Hash::make('password'),
            'jabatan' => 'admin',
        ]);
        User::create([
            'name' => 'Apoteker Sari',
            'email' => 'apoteker@apotekonline.com',
            'password' => Hash::make('password'),
            'jabatan' => 'apoteker',
        ]);
        User::create([
            'name' => 'Kasir Budi',
            'email' => 'kasir@apotekonline.com',
            'password' => Hash::make('password'),
            'jabatan' => 'kasir',
        ]);
        User::create([
            'name' => 'Karyawan Dewi',
            'email' => 'karyawan@apotekonline.com',
            'password' => Hash::make('password'),
            'jabatan' => 'karyawan',
        ]);
        User::create([
            'name' => 'Pemilik Apotek',
            'email' => 'pemilik@apotekonline.com',
            'password' => Hash::make('password'),
            'jabatan' => 'pemilik',
        ]);

        // ===== PELANGGAN =====
        Pelanggan::create([
            'nama_pelanggan' => 'Andi Pratama',
            'email' => 'andi@gmail.com',
            'katakunci' => Hash::make('password'),
            'no_telp' => '081234567890',
            'alamat1' => 'Jl. Merdeka No. 10, RT 03/RW 05',
            'kota1' => 'Jakarta Selatan',
            'propinsi1' => 'DKI Jakarta',
            'kodepos1' => '12345',
            'alamat2' => 'Jl. Sudirman No. 50',
            'kota2' => 'Jakarta Pusat',
            'propinsi2' => 'DKI Jakarta',
            'kodepos2' => '10220',
        ]);
        Pelanggan::create([
            'nama_pelanggan' => 'Siti Nurhaliza',
            'email' => 'siti@gmail.com',
            'katakunci' => Hash::make('password'),
            'no_telp' => '081298765432',
            'alamat1' => 'Jl. Kebon Jeruk No. 25',
            'kota1' => 'Jakarta Barat',
            'propinsi1' => 'DKI Jakarta',
            'kodepos1' => '11530',
        ]);

        // ===== DISTRIBUTOR =====
        Distributor::create([
            'nama_distributor' => 'PT Kimia Farma Tbk',
            'telepon' => '021-8541240',
            'alamat' => 'Jl. Veteran No. 9, Jakarta Pusat',
        ]);
        Distributor::create([
            'nama_distributor' => 'PT Kalbe Farma Tbk',
            'telepon' => '021-4287 2888',
            'alamat' => 'Kawasan Industri Delta Silicon, Jl. MH Thamrin Blok A3-1, Bekasi',
        ]);
        Distributor::create([
            'nama_distributor' => 'PT Dexa Medica',
            'telepon' => '022-7819015',
            'alamat' => 'Jl. Letjen Bambang Oemarsono No.91, Palembang',
        ]);

        // ===== JENIS OBAT =====
        $jenisObat = [
            ['jenis' => 'Obat Bebas', 'deskripsi_jenis' => 'Obat yang dapat dibeli tanpa resep dokter'],
            ['jenis' => 'Obat Keras', 'deskripsi_jenis' => 'Obat yang memerlukan resep dokter'],
            ['jenis' => 'Vitamin & Suplemen', 'deskripsi_jenis' => 'Vitamin dan suplemen untuk menjaga kesehatan'],
            ['jenis' => 'Obat Herbal', 'deskripsi_jenis' => 'Obat yang terbuat dari bahan herbal alami'],
            ['jenis' => 'Alat Kesehatan', 'deskripsi_jenis' => 'Peralatan medis dan kesehatan'],
            ['jenis' => 'Perawatan Tubuh', 'deskripsi_jenis' => 'Produk perawatan tubuh dan kulit'],
        ];
        foreach ($jenisObat as $jenis) {
            JenisObat::create($jenis);
        }

        // ===== OBAT =====
        $obatList = [
            ['nama_obat' => 'Paracetamol 500mg', 'idjenis' => 1, 'harga_jual' => 5000, 'deskripsi_obat' => 'Obat pereda nyeri dan penurun demam. Aman untuk dewasa dan anak-anak di atas 6 tahun. Diminum 3-4 kali sehari setelah makan.', 'stok' => 150, 'foto1' => 'obat/paracetamol.png'],
            ['nama_obat' => 'Amoxicillin 500mg', 'idjenis' => 2, 'harga_jual' => 8500, 'deskripsi_obat' => 'Antibiotik untuk mengobati berbagai infeksi bakteri. Harus dengan resep dokter. Diminum 3x sehari.', 'stok' => 75, 'foto1' => 'obat/amoxicillin.png'],
            ['nama_obat' => 'Vitamin C 1000mg', 'idjenis' => 3, 'harga_jual' => 35000, 'deskripsi_obat' => 'Suplemen vitamin C dosis tinggi untuk meningkatkan daya tahan tubuh. Rasa jeruk yang segar.', 'stok' => 200, 'foto1' => 'obat/vitamin-c.png'],
            ['nama_obat' => 'Blackmores Multivitamin', 'idjenis' => 3, 'harga_jual' => 185000, 'deskripsi_obat' => 'Multivitamin lengkap untuk memenuhi kebutuhan nutrisi harian. Mengandung 18 nutrisi penting.', 'stok' => 50, 'foto1' => 'obat/multivitamin.png'],
            ['nama_obat' => 'Tolak Angin Cair', 'idjenis' => 4, 'harga_jual' => 12000, 'deskripsi_obat' => 'Obat herbal untuk masuk angin, perut kembung, dan mual. Terbuat dari bahan herbal alami pilihan.', 'stok' => 120, 'foto1' => 'obat/tolak-angin.png'],
            ['nama_obat' => 'Masker Medis 3 Ply', 'idjenis' => 5, 'harga_jual' => 25000, 'deskripsi_obat' => 'Masker medis 3 lapis, isi 50 pcs. Efektif melindungi dari partikel dan bakteri di udara.', 'stok' => 300, 'foto1' => 'obat/masker-medis.png'],
            ['nama_obat' => 'Ibuprofen 400mg', 'idjenis' => 1, 'harga_jual' => 7500, 'deskripsi_obat' => 'Anti inflamasi non-steroid untuk meredakan nyeri, demam, dan peradangan. Diminum setelah makan.', 'stok' => 90, 'foto1' => 'obat/ibuprofen.png'],
            ['nama_obat' => 'Antangin JRG', 'idjenis' => 4, 'harga_jual' => 10000, 'deskripsi_obat' => 'Jamu herbal untuk masuk angin dengan ekstrak jahe, royal jelly, dan ginseng.', 'stok' => 80, 'foto1' => 'obat/antangin.png'],
            ['nama_obat' => 'Hansaplast Plester', 'idjenis' => 5, 'harga_jual' => 18000, 'deskripsi_obat' => 'Plester luka dengan bantalan anti bakteri. Melindungi luka dari kotoran dan infeksi. Isi 20 lembar.', 'stok' => 100, 'foto1' => 'obat/hansaplast.png'],
            ['nama_obat' => 'Betadine Antiseptik 60ml', 'idjenis' => 5, 'harga_jual' => 28000, 'deskripsi_obat' => 'Cairan antiseptik untuk membersihkan dan mencegah infeksi pada luka. Mengandung Povidone-Iodine 10%.', 'stok' => 60, 'foto1' => 'obat/betadine.png'],
            ['nama_obat' => 'Bioderma Sensibio H2O', 'idjenis' => 6, 'harga_jual' => 195000, 'deskripsi_obat' => 'Pembersih wajah micellar water untuk kulit sensitif. Membersihkan makeup dan kotoran tanpa perlu dibilas.', 'stok' => 40, 'foto1' => 'obat/bioderma.png'],
            ['nama_obat' => 'Omeprazole 20mg', 'idjenis' => 2, 'harga_jual' => 15000, 'deskripsi_obat' => 'Obat untuk menurunkan produksi asam lambung. Untuk terapi tukak lambung dan GERD.', 'stok' => 65, 'foto1' => 'obat/omeprazole.png'],
            ['nama_obat' => 'Cetirizine 10mg', 'idjenis' => 1, 'harga_jual' => 6000, 'deskripsi_obat' => 'Antihistamin untuk meredakan gejala alergi seperti pilek, bersin, dan gatal-gatal.', 'stok' => 110, 'foto1' => 'obat/cetirizine.png'],
            ['nama_obat' => 'Enervon-C', 'idjenis' => 3, 'harga_jual' => 42000, 'deskripsi_obat' => 'Multivitamin dengan Vitamin C dan B Complex untuk menjaga daya tahan tubuh. Isi 30 tablet.', 'stok' => 85, 'foto1' => 'obat/enervon.png'],
            ['nama_obat' => 'Minyak Kayu Putih Cap Lang', 'idjenis' => 4, 'harga_jual' => 22000, 'deskripsi_obat' => 'Minyak kayu putih untuk meredakan perut kembung, gejala masuk angin, dan gigitan serangga. 60ml.', 'stok' => 95, 'foto1' => 'obat/minyak-kayu-putih.png'],
            ['nama_obat' => 'Thermometer Digital', 'idjenis' => 5, 'harga_jual' => 55000, 'deskripsi_obat' => 'Termometer digital akurat untuk mengukur suhu tubuh. Hasil dalam 60 detik. Tahan air.', 'stok' => 8, 'foto1' => 'obat/thermometer.png'],
        ];
        foreach ($obatList as $obat) {
            Obat::create($obat);
        }

        // ===== METODE BAYAR =====
        MetodeBayar::create([
            'metode_pembayaran' => 'Transfer Bank BCA',
            'tempat_bayar' => 'Bank BCA',
            'no_rekening' => '1234567890',
        ]);
        MetodeBayar::create([
            'metode_pembayaran' => 'Transfer Bank Mandiri',
            'tempat_bayar' => 'Bank Mandiri',
            'no_rekening' => '0987654321',
        ]);
        MetodeBayar::create([
            'metode_pembayaran' => 'GoPay',
            'tempat_bayar' => 'GoPay',
            'no_rekening' => '081234567890',
        ]);
        MetodeBayar::create([
            'metode_pembayaran' => 'OVO',
            'tempat_bayar' => 'OVO',
            'no_rekening' => '081298765432',
        ]);

        // ===== JENIS PENGIRIMAN =====
        JenisPengiriman::create(['jenis_kirim' => 'regular', 'nama_ekspedisi' => 'JNE Regular']);
        JenisPengiriman::create(['jenis_kirim' => 'ekonomi', 'nama_ekspedisi' => 'JNE Ekonomi']);
        JenisPengiriman::create(['jenis_kirim' => 'same day', 'nama_ekspedisi' => 'GoSend Same Day']);
        JenisPengiriman::create(['jenis_kirim' => 'standar', 'nama_ekspedisi' => 'SiCepat Regular']);
        JenisPengiriman::create(['jenis_kirim' => 'kargo', 'nama_ekspedisi' => 'JNE Cargo']);
    }
}
