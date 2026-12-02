<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('teknisi', function (Blueprint $table) {
            $table->unsignedInteger('id_user')->primary();
            $table->string('spesialisasi', 100)->nullable();

            $table->foreign('id_user', 'fk_teknisi_user')->references('id_user')->on('users');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('teknisi');
    }
};
