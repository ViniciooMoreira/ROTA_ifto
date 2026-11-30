<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('establishments', function (Blueprint $table) {
            $table->text('description')->nullable()->after('address');
            $table->string('image_path')->nullable()->after('description');
            $table->string('image_alt')->nullable()->after('image_path');
            $table->string('image_credit')->nullable()->after('image_alt');
        });
    }

    public function down(): void
    {
        Schema::table('establishments', function (Blueprint $table) {
            $table->dropColumn(['description', 'image_path', 'image_alt', 'image_credit']);
        });
    }
};
