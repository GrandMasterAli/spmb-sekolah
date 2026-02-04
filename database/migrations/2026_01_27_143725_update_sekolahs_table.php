<?php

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
        Schema::table('sekolahs', function (Blueprint $table) {
            $table->string('npsn')->nullable();
            $table->string('alamat')->nullable();
            $table->string('kepala_sekolah')->nullable();
            $table->string('email_sekolah')->nullable();
            $table->string('telp_lokal')->nullable();
            $table->string('telp_seluler')->nullable();
            $table->boolean('has_whatsapp')->default(false);
            $table->text('visi')->nullable();
            $table->text('misi')->nullable();
            $table->string('logo')->nullable();
            $table->string('website')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sekolahs', function (Blueprint $table) {
            //
        });
    }
};
