<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengguna', function (Blueprint $table) {
            $table->id('id_pengguna');
            $table->string('kode_pengguna', 20)->unique();
            $table->string('nama_lengkap', 100);
            $table->string('jabatan', 50); // SuperAdmin, Perawat Hewan, Koordinator, Pengadopsi
            $table->string('kontak', 30);
            $table->string('nama_pengguna', 50)->unique();
            $table->string('kata_sandi', 255);
            $table->string('role', 30); // SuperAdmin, User
            $table->string('status', 30)->default('Aktif'); // Aktif, Suspended, Resign
            $table->timestamps();
        });

        Schema::create('jenis_hewan', function (Blueprint $table) {
            $table->id('id_jenis');
            $table->string('kode_jenis_hewan', 20)->unique();
            $table->string('nama_jenis', 50);
            $table->timestamps();
        });

        Schema::create('ras', function (Blueprint $table) {
            $table->id('id_ras');
            $table->string('kode_ras', 20)->unique();
            $table->foreignId('id_jenis')->constrained('jenis_hewan', 'id_jenis')->cascadeOnDelete();
            $table->string('nama_ras', 100);
            $table->timestamps();
        });

        Schema::create('kandang', function (Blueprint $table) {
            $table->id('id_kandang');
            $table->string('kode_kandang', 20)->unique();
            $table->string('nama_kandang', 80);
            $table->foreignId('id_jenis')->constrained('jenis_hewan', 'id_jenis')->cascadeOnDelete();
            $table->integer('kapasitas');
            $table->string('status', 30)->default('Tersedia'); // Tersedia, Penuh, Perbaikan
            $table->timestamps();
        });

        Schema::create('vaksin', function (Blueprint $table) {
            $table->id('id_vaksin');
            $table->string('kode_vaksin', 20)->unique();
            $table->string('nama_vaksin', 100);
            $table->foreignId('id_jenis')->constrained('jenis_hewan', 'id_jenis')->cascadeOnDelete();
            $table->text('deskripsi')->nullable();
            $table->string('status', 30)->default('Tersedia'); // Tersedia, Habis, Discontinue
            $table->integer('stok')->default(0);
            $table->timestamps();
        });

        Schema::create('hewan', function (Blueprint $table) {
            $table->id('id_hewan');
            $table->string('kode_hewan', 20)->unique();
            $table->foreignId('id_ras')->constrained('ras', 'id_ras')->cascadeOnDelete();
            $table->foreignId('id_jenis')->constrained('jenis_hewan', 'id_jenis')->cascadeOnDelete();
            $table->string('nama_hewan', 100);
            $table->integer('estimasi_umur')->default(0);
            $table->string('jenis_kelamin', 20); // Jantan, Betina
            $table->date('tanggal_lahir')->nullable();
            $table->string('status_adopsi', 30)->default('Tersedia'); // Karantina, Tersedia, Dalam Proses, Diadopsi, Meninggal
            $table->boolean('rekomendasi_adopsi')->default(false);
            $table->string('sumber_intake', 30); // Breeding, Donasi, Legacy
            $table->string('nama_donatur', 100)->nullable();
            $table->string('kontak_donatur', 30)->nullable();
            $table->date('tanggal_intake');
            $table->text('keterangan_intake')->nullable();
            $table->string('url_foto_hewan', 255)->nullable();
            $table->text('deskripsi')->nullable();
            $table->string('hobi', 255)->nullable();
            $table->string('funfact', 255)->nullable();
            $table->timestamps();
        });

        Schema::create('pengadopsi', function (Blueprint $table) {
            $table->id('id_pengadopsi');
            $table->string('kode_pengadopsi', 20)->unique();
            $table->string('nama_lengkap', 100);
            $table->string('nama_pengguna', 50)->unique();
            $table->text('alamat');
            $table->string('no_hp', 30);
            $table->string('email', 100)->unique();
            $table->string('nik', 30)->nullable();
            $table->string('kata_sandi', 255);
            $table->string('url_ktp', 255)->nullable();
            $table->string('status_verifikasi', 30)->default('Belum'); // Belum, Menunggu, Terverifikasi, Ditolak
            $table->date('tanggal_verifikasi')->nullable();
            $table->text('catatan_verifikasi')->nullable();
            $table->foreignId('id_pengguna')->nullable()->constrained('pengguna', 'id_pengguna')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('donasi', function (Blueprint $table) {
            $table->id('id_donasi');
            $table->string('kode_donasi', 20)->unique();
            $table->foreignId('id_pengadopsi')->nullable()->constrained('pengadopsi', 'id_pengadopsi')->nullOnDelete();
            $table->string('nama_donatur', 100);
            $table->decimal('nominal', 15, 2);
            $table->string('kategori', 30); // Pemasukan, Pengeluaran
            $table->string('keterangan', 200)->nullable();
            $table->date('tanggal');
            $table->string('metode_pembayaran', 40)->nullable(); // Transfer Bank, Tunai, E-Wallet, QRIS
            $table->string('url_bukti', 255)->nullable();
            $table->string('status_konfirmasi', 30)->default('Menunggu'); // Menunggu, Dikonfirmasi, Ditolak
            $table->timestamps();
        });

        Schema::create('riwayat_kesehatan', function (Blueprint $table) {
            $table->id('id_riwayat');
            $table->string('kode_riwayat_kesehatan', 20)->unique();
            $table->foreignId('id_hewan')->constrained('hewan', 'id_hewan')->cascadeOnDelete();
            $table->foreignId('id_pengguna')->constrained('pengguna', 'id_pengguna')->cascadeOnDelete();
            $table->string('tipe', 30); // Perawatan, Vaksinasi
            $table->foreignId('id_vaksin')->nullable()->constrained('vaksin', 'id_vaksin')->nullOnDelete();
            $table->date('tanggal');
            $table->text('deskripsi');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('penempatan_kandang', function (Blueprint $table) {
            $table->id('id_penempatan');
            $table->string('kode_penempatan_kandang', 20)->unique();
            $table->foreignId('id_hewan')->constrained('hewan', 'id_hewan')->cascadeOnDelete();
            $table->foreignId('id_kandang')->constrained('kandang', 'id_kandang')->cascadeOnDelete();
            $table->date('tanggal_masuk');
            $table->date('tanggal_keluar')->nullable();
            $table->string('status', 30)->default('Aktif'); // Aktif, Riwayat
            $table->timestamps();
        });

        Schema::create('jadwal_kunjungan', function (Blueprint $table) {
            $table->id('id_jadwal');
            $table->string('kode_jadwal_kunjungan', 20)->unique();
            $table->foreignId('id_pengadopsi')->constrained('pengadopsi', 'id_pengadopsi')->cascadeOnDelete();
            $table->foreignId('id_hewan')->constrained('hewan', 'id_hewan')->cascadeOnDelete();
            $table->foreignId('id_pengguna')->nullable()->constrained('pengguna', 'id_pengguna')->nullOnDelete();
            $table->string('metode', 50); // Kunjungan ke Shelter, Jemput ke Rumah
            $table->dateTime('tanggal_jadwal');
            $table->text('alamat_tujuan')->nullable();
            $table->string('status_jadwal', 30)->default('Menunggu'); // Menunggu, Dikonfirmasi, Selesai, Batal
            $table->timestamps();
        });

        Schema::create('transaksi_adopsi', function (Blueprint $table) {
            $table->id('id_adopsi');
            $table->string('kode_transaksi_adopsi', 20)->unique();
            $table->foreignId('id_hewan')->constrained('hewan', 'id_hewan')->cascadeOnDelete();
            $table->foreignId('id_pengadopsi')->constrained('pengadopsi', 'id_pengadopsi')->cascadeOnDelete();
            $table->foreignId('id_pengguna')->nullable()->constrained('pengguna', 'id_pengguna')->nullOnDelete();
            $table->date('tanggal_adopsi');
            $table->string('status_kontrak', 30)->default('Draft'); // Draft, Ditandatangani, Aktif, Batal
            $table->longText('ttd_adopter')->nullable();
            $table->longText('ttd_admin')->nullable();
            $table->timestamps();
        });

        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id('id_pembayaran');
            $table->string('kode_pembayaran', 24)->unique();
            $table->foreignId('id_pengadopsi')->nullable()->constrained('pengadopsi', 'id_pengadopsi')->nullOnDelete();
            $table->string('metode', 50);
            $table->string('provider', 50)->nullable();
            $table->string('reference', 100)->unique();
            $table->decimal('amount', 15, 2);
            $table->string('status', 30)->default('Pending'); // Pending, Success, Failed, Expired
            $table->json('metadata')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
        Schema::dropIfExists('transaksi_adopsi');
        Schema::dropIfExists('jadwal_kunjungan');
        Schema::dropIfExists('penempatan_kandang');
        Schema::dropIfExists('riwayat_kesehatan');
        Schema::dropIfExists('donasi');
        Schema::dropIfExists('pengadopsi');
        Schema::dropIfExists('hewan');
        Schema::dropIfExists('vaksin');
        Schema::dropIfExists('kandang');
        Schema::dropIfExists('ras');
        Schema::dropIfExists('jenis_hewan');
        Schema::dropIfExists('pengguna');
    }
};
