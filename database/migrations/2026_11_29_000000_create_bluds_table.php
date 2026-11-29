<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bluds', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string('periode', 9);   // contoh: 2023-2024
            $table->string('judul')->nullable();
            $table->string('link');         // tautan Google Drive
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bluds');
    }
};
