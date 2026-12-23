<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('portal_settings', function (Blueprint $table) {
            $table->id();
            $table->string('university_name', 150)->default('Universitas Negeri Banjarmasin');
            $table->string('university_abbr', 20)->default('UNIBAN');
            $table->string('hero_title', 200);
            $table->text('hero_subtitle');
            $table->string('hero_image')->nullable();
            $table->string('rector_name', 150);
            $table->string('rector_position', 150);
            $table->text('rector_greeting');
            $table->string('rector_photo')->nullable();
            $table->text('vision');
            $table->text('mission');
            $table->text('address');
            $table->string('phone', 50)->nullable();
            $table->string('email', 150)->nullable();
            $table->text('footer_description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('portal_settings');
    }
};
