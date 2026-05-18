(<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->string('nama_user');
            $table->string('nama_item');
            $table->dateTime('tgl_transaksi')->useCurrent();
            $table->enum('jenis_mutasi', ['Order In', 'Order Out']);
            $table->integer('sebelum_qty')->default(0);
            $table->integer('perubahan_qty')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};
