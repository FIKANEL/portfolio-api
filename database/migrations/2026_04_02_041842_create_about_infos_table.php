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
        Schema::create('about_infos', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->string('tagline');
            $table->string('university');
            $table->string('program_studi');
            $table->text('description');
            $table->string('location')->default('Surabaya, Jawa Timur');
            $table->string('focus')->default('Web Development & IT Solutions');
            $table->string('hero_greeting')->default('Halo, saya');
            $table->string('hero_subtitle')->default('Membangun solusi digital yang inovatif melalui kode dan kreativitas.');
            $table->string('email')->nullable();
            $table->string('profile_image')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('about_infos');
    }
};
