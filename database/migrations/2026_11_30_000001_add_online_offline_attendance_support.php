<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->boolean('online_checkin_active')->default(false)->after('is_active');
            $table->string('online_checkin_token', 64)->nullable()->after('online_checkin_active');
        });

        // Generate initial token for existing events
        DB::table('events')->whereNull('online_checkin_token')->get()->each(function ($event) {
            DB::table('events')->where('id', $event->id)->update([
                'online_checkin_token' => Str::random(24),
            ]);
        });

        Schema::table('participants', function (Blueprint $table) {
            $table->string('attendance_mode', 20)->default('offline')->after('role');
        });
    }

    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn(['online_checkin_active', 'online_checkin_token']);
        });

        Schema::table('participants', function (Blueprint $table) {
            $table->dropColumn('attendance_mode');
        });
    }
};
