<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['services', 'posts'] as $table) {
            Schema::table($table, function (Blueprint $table) {
                $table->string('featured_image_alt_text')->nullable();
            });
        }
    }

    public function down(): void
    {
        foreach (['services', 'posts'] as $table) {
            Schema::table($table, function (Blueprint $table) {
                $table->dropColumn('featured_image_alt_text');
            });
        }
    }
};
