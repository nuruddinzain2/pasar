<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('draft_antrian', function (Blueprint $table) {
            $table->id();
            $table->integer('no_urut');
            $table->string('pasar');
            $table->string('petugas');
            $table->string('nama_usaha_sementara')->nullable();
            $table->timestamp('sejak')->nullable();
            $table->unsignedBigInteger('sejak_ms')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('draft_antrian');
    }
};