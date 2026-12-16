<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('poktan_anggotas', function (Blueprint $table) {
            $table->id('id_poktan_anggotas');
            $table->foreignId('poktan_id')->constrained('poktans', 'id_poktans')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users', 'id_users')->nullOnDelete();

            $table->string('nama', 100);
            $table->string('nik', 16)->nullable()->index();
            $table->string('nomor_kk', 16)->nullable();
            $table->string('tempat_lahir', 60)->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->string('nama_ibu_kandung', 100)->nullable();
            $table->string('no_hp', 15)->nullable();
            $table->text('alamat')->nullable();

            $table->decimal('luas_lahan_ha', 8, 2)->default(0);
            $table->enum('jabatan', ['ketua', 'sekretaris', 'bendahara', 'anggota'])->default('anggota');
            $table->enum('status', ['menunggu', 'lengkap', 'aktif', 'nonaktif'])->default('menunggu');
            $table->boolean('dibantu_petugas')->default(false);

            $table->string('file_ktp', 255)->nullable();
            $table->string('file_kk', 255)->nullable();
            $table->string('file_sppt', 255)->nullable();
            $table->timestamps();

            $table->unique(['poktan_id', 'nik']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('poktan_anggotas');
    }
};