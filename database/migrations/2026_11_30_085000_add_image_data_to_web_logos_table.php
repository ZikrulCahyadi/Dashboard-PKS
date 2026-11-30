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
        if (Schema::hasTable('web_logos') && !Schema::hasColumn('web_logos', 'image_data')) {
            Schema::table('web_logos', function (Blueprint $table) {
                $table->longText('image_data')->nullable()->after('file_size');
                $table->string('mime_type', 100)->nullable()->after('image_data');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('web_logos') && Schema::hasColumn('web_logos', 'image_data')) {
            Schema::table('web_logos', function (Blueprint $table) {
                $table->dropColumn(['image_data', 'mime_type']);
            });
        }
    }
};
