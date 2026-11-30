<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mpls', function (Blueprint $table) {
            $table->string('periode', 9)->nullable();
            $table->string('tipe')->default('drive');
        });
    }

    public function down(): void
    {
        Schema::table('mpls', function (Blueprint $table) {
            $table->dropColumn(['periode', 'tipe']);
        });
    }
};
