<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('edit_locks', function (Blueprint $table) {
            $table->id();
            $table->string('record_id');
            $table->string('nama_pengedit');
            $table->string('pasar');
            $table->timestamp('sejak')->nullable();
            $table->unsignedBigInteger('sejak_ms')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('edit_locks');
    }
};