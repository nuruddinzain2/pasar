<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('active_users', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('pasar');
            $table->timestamp('login_time')->nullable();
            $table->string('status')->default('Aktif');
            $table->unsignedBigInteger('last_active_ms')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('active_users');
    }
};