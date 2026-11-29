<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->string('campus_map_mode', 20)->default('paraiso')->after('is_active');
            $table->string('campus_map_image', 255)->nullable()->after('campus_map_mode');
        });
    }

    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn(['campus_map_mode', 'campus_map_image']);
        });
    }
};
