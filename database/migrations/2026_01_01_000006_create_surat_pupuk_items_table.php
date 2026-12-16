<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('surat_pupuk_items', function (Blueprint $table) {
            $table->id('id_surat_pupuk_items');
            $table->foreignId('surat_pupuk_id')->constrained('surat_pupuks', 'id_surat_pupuks')->cascadeOnDelete();
            $table->foreignId('poktan_anggota_id')->nullable()->constrained('poktan_anggotas', 'id_poktan_anggotas')->nullOnDelete();

            $table->string('nama_petani', 100);
            $table->string('nik', 16);
            $table->string('tempat_lahir', 60);
            $table->date('tanggal_lahir');
            $table->string('nama_ibu_kandung', 100);
            $table->text('alamat');
            $table->string('subsektor', 40);
            $table->json('musim');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('surat_pupuk_items');
    }
};