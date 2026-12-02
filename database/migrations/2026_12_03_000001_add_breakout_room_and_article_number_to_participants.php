<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('participants', function (Blueprint $table) {
            $table->string('breakout_room', 100)->nullable()->after('attendance_mode');
            $table->string('article_number', 100)->nullable()->after('breakout_room');
        });
    }

    public function down(): void
    {
        Schema::table('participants', function (Blueprint $table) {
            $table->dropColumn(['breakout_room', 'article_number']);
        });
    }
};
