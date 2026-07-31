<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('heroes', function (Blueprint $table) {
            $table->string('stat1_hero')->nullable()->after('image_hero');
            $table->string('stat2_hero')->nullable()->after('stat1_hero');
            $table->string('stat3_hero')->nullable()->after('stat2_hero');
        });
    }

    public function down(): void
    {
        Schema::table('heroes', function (Blueprint $table) {
            $table->dropColumn(['stat1_hero', 'stat2_hero', 'stat3_hero']);
        });
    }
};
