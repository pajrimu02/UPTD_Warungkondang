<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('surat_solars', function (Blueprint $table) {
            $table->id('id_surat_solars');
            $table->foreignId('user_id')->constrained('users', 'id_users')->cascadeOnDelete();
            $table->foreignId('poktan_id')->nullable()->constrained('poktans', 'id_poktans')->nullOnDelete();
            $table->foreignId('disetujui_oleh')->nullable()->constrained('users', 'id_users')->nullOnDelete();

            // Data pemohon
            $table->string('nama_pemohon', 100);
            $table->string('nik', 16);
            $table->text('alamat');
            $table->string('no_hp', 15);
            $table->string('status_konsumen', 50);
            $table->string('jenis_usaha', 100);
            $table->string('nama_kapal', 100)->nullable();

            // Data alat/mesin
            $table->string('jenis_alat_mesin', 80);
            $table->string('fungsi_alat_mesin', 150);
            $table->unsignedSmallInteger('jumlah_alat_mesin')->default(1);
            $table->string('daya_alat_mesin', 30)->nullable();
            $table->string('lama_penggunaan', 40)->nullable();
            $table->string('lama_operasi', 40)->nullable();

            // Volume BBM
            $table->decimal('usulan_volume_konsumsi', 10, 2);
            $table->enum('volume_periode', ['minggu', 'bulan', 'tiga_bulan'])->default('minggu');
            $table->decimal('estimasi_sisa_liter', 10, 2)->nullable();

            // Berkas
            $table->string('file_ktp', 255);
            $table->string('file_sku', 255);
            $table->string('file_foto_mesin', 255);

            // SPK SAW
            $table->unsignedTinyInteger('spk_skor')->nullable();
            $table->string('spk_label', 25)->nullable();

            // Status & hasil verifikasi admin
            $table->enum('status', ['diajukan', 'diproses', 'diterima', 'ditolak'])->default('diajukan');
            $table->text('catatan_admin')->nullable();
            $table->string('nomor_surat', 50)->nullable()->unique();
            $table->string('file_surat_resmi', 255)->nullable();

            $table->decimal('alokasi_volume', 10, 2)->nullable();
            $table->string('tempat_pengambilan', 120)->nullable();
            $table->string('nomor_penyalur', 50)->nullable();
            $table->text('alamat_penyalur')->nullable();
            $table->string('alat_pembelian', 100)->nullable();
            $table->date('berlaku_sampai')->nullable();

            // Tracking TTD & penyerahan
            $table->timestamp('disetujui_at')->nullable();
            $table->timestamp('ttd_dikirim_at')->nullable();
            $table->timestamp('ttd_kembali_at')->nullable();
            $table->timestamp('diserahkan_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('surat_solars');
    }
};