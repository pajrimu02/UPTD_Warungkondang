<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('kritik_sarans');

        Schema::create('kritik_sarans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('nama_pengirim', 120);
            $table->string('email_pengirim', 120)->nullable();
            $table->string('kategori', 30)->default('lainnya');
            $table->unsignedTinyInteger('rating')->default(5);
            $table->text('isi');
            $table->string('status', 20)->default('baru');
            $table->text('tanggapan_admin')->nullable();
            $table->timestamp('ditanggapi_pada')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kritik_sarans');
    }
};
