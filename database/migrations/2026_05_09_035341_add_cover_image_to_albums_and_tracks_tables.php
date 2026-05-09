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
        Schema::table('albums', function (Blueprint $table) {
            // Adds the cover_image column after the description column
            $table->string('cover_image')->nullable()->after('description');
        });

        Schema::table('tracks', function (Blueprint $table) {
            // Adds the cover_image column after the file_path column
            $table->string('cover_image')->nullable()->after('file_path');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('albums', function (Blueprint $table) {
            $table->dropColumn('cover_image');
        });

        Schema::table('tracks', function (Blueprint $table) {
            $table->dropColumn('cover_image');
        });
    }
};
