<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('poktans', function (Blueprint $table) {
            $table->id('id_poktans');
            $table->foreignId('desa_id')->constrained('desas', 'id_desas')->restrictOnDelete();
            $table->foreignId('diajukan_oleh')->nullable()->constrained('users', 'id_users')->nullOnDelete();
            $table->foreignId('disetujui_oleh')->nullable()->constrained('users', 'id_users')->nullOnDelete();

            $table->string('nama_kelompok', 100);
            $table->string('nama_ketua', 100)->nullable();
            $table->unsignedSmallInteger('jumlah_anggota')->default(0);
            $table->decimal('luas_lahan_ha', 10, 2)->default(0);
            $table->text('alamat')->nullable();
            $table->char('kode_undangan', 6)->nullable()->unique();

            $table->enum('status', ['draft', 'diajukan', 'disetujui', 'ditolak'])->default('draft');
            $table->string('nomor_sk', 50)->nullable()->unique();
            $table->string('file_sk_resmi', 255)->nullable();
            $table->text('catatan_admin')->nullable();

            $table->timestamp('dikunci_at')->nullable();
            $table->timestamp('disetujui_at')->nullable();
            $table->timestamp('ttd_dikirim_at')->nullable();
            $table->timestamp('ttd_kembali_at')->nullable();
            $table->timestamp('diserahkan_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('poktans');
    }
};