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
        Schema::create('app_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        Schema::create('web_logos', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('file_path');
            $table->boolean('is_active')->default(false);
            $table->boolean('is_default')->default(false);
            $table->integer('file_size')->nullable(); // in bytes
            $table->timestamps();
        });

        // Insert initial default
        \Illuminate\Support\Facades\DB::table('app_settings')->insert([
            ['key' => 'app_name', 'value' => 'Mill Performance', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'app_logo', 'value' => 'images/fr-logo.png', 'created_at' => now(), 'updated_at' => now()],
        ]);

        \Illuminate\Support\Facades\DB::table('web_logos')->insert([
            [
                'judul' => 'Logo Standar',
                'file_path' => 'images/fr-logo.png',
                'is_active' => true,
                'is_default' => true,
                'file_size' => file_exists(public_path('images/fr-logo.png')) ? filesize(public_path('images/fr-logo.png')) : 61212,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('web_logos');
        Schema::dropIfExists('app_settings');
    }
};
