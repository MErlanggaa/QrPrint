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
        Schema::table('participants', function (Blueprint $table) {
            $table->string('campus')->nullable()->after('email');
            $table->string('role')->default('Peserta')->after('campus'); // Peserta, Panitia, Undangan, Narasumber
            $table->boolean('merchandise_eligible')->default(false)->after('role');
            $table->boolean('merchandise_claimed')->default(false)->after('merchandise_eligible');
            $table->dateTime('merchandise_claimed_at')->nullable()->after('merchandise_claimed');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('participants', function (Blueprint $table) {
            $table->dropColumn([
                'campus',
                'role',
                'merchandise_eligible',
                'merchandise_claimed',
                'merchandise_claimed_at',
            ]);
        });
    }
};
