<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement('ALTER TABLE pages ALTER COLUMN content TYPE JSONB USING content::jsonb');

        Schema::table('pages', function (Blueprint $table) {
            $table->jsonb('meta')->nullable()->after('content');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement('ALTER TABLE pages ALTER COLUMN content TYPE TEXT');

        Schema::table('pages', function (Blueprint $table) {
            $table->dropColumn('meta');
        });
    }
};
