<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('surat_pupuks', function (Blueprint $table) {
            $table->id('id_surat_pupuks');
            $table->foreignId('user_id')->constrained('users', 'id_users')->cascadeOnDelete();
            $table->foreignId('poktan_id')->constrained('poktans', 'id_poktans')->cascadeOnDelete();
            $table->foreignId('disetujui_oleh')->nullable()->constrained('users', 'id_users')->nullOnDelete();

            $table->string('nama_penyuluh', 50)->nullable();
            $table->string('kode_desa', 20)->nullable();
            $table->string('kode_kios', 30)->nullable();
            $table->string('nama_kios', 100)->nullable();
            $table->string('gapoktan', 100)->nullable();

            $table->enum('status', ['diajukan', 'diproses', 'diterima', 'ditolak'])->default('diajukan');
            $table->text('catatan_admin')->nullable();
            $table->string('nomor_surat', 50)->nullable()->unique();
            $table->string('file_surat_resmi', 255)->nullable();

            $table->timestamp('disetujui_at')->nullable();
            $table->timestamp('ttd_dikirim_at')->nullable();
            $table->timestamp('ttd_kembali_at')->nullable();
            $table->timestamp('diserahkan_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('surat_pupuks');
    }
};