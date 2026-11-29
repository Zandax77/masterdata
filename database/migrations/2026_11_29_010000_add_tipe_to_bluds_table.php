<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bluds', function (Blueprint $table) {
            $table->string('tipe')->default('drive')->after('periode');
        });
    }

    public function down(): void
    {
        Schema::table('bluds', function (Blueprint $table) {
            $table->dropColumn('tipe');
        });
    }
};
