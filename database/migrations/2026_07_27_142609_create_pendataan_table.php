<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pendataan', function (Blueprint $table) {
            $table->id();
            $table->string('old_id')->nullable()->index();
            $table->string('pasar');
            $table->string('petugas');
            $table->string('nama_usaha');
            $table->string('alamat_blok')->nullable();
            $table->string('status')->default('Pending');
            $table->integer('no_urut')->nullable();
            $table->timestamp('tanggal_input')->nullable();
            $table->string('link_foto')->nullable();
            $table->decimal('latitude', 10, 6)->nullable();
            $table->decimal('longitude', 10, 6)->nullable();
            $table->string('diedit_oleh')->nullable();
            $table->timestamp('tanggal_diedit')->nullable();
            $table->string('link_kuesioner')->nullable();
            $table->string('metode_kuesioner')->nullable();
            $table->json('detail_kuesioner')->nullable();
            $table->timestamp('kuesioner_selesai_at')->nullable();
            $table->timestamps();

            $table->index(['pasar', 'status']);
            $table->index(['pasar', 'petugas']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pendataan');
    }
};