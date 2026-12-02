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
        // One row per editable home page section. Content is stored as JSON.
        // No row = the section uses the defaults from config/home_page.php
        Schema::create('home_sections', function (Blueprint $table) {
            $table->id();
            $table->string('section_key', 50)->unique();
            $table->json('content')->nullable();
            $table->boolean('is_visible')->default(true);
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        // Which doctors / departments appear on the public website
        Schema::table('doctors', function (Blueprint $table) {
            $table->boolean('show_on_website')->default(false)->after('status');
            $table->boolean('is_featured')->default(false)->after('show_on_website');
        });

        Schema::table('departments', function (Blueprint $table) {
            $table->string('icon', 50)->nullable()->after('description');           // e.g. bi-heart-pulse
            $table->boolean('show_on_website')->default(false)->after('icon');
        });
    }

    public function down(): void
    {
        Schema::table('departments', function (Blueprint $table) {
            $table->dropColumn(['icon', 'show_on_website']);
        });

        Schema::table('doctors', function (Blueprint $table) {
            $table->dropColumn(['show_on_website', 'is_featured']);
        });

        Schema::dropIfExists('home_sections');
    }
};
