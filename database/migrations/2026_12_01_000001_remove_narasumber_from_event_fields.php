<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Hapus opsi 'Narasumber' dari field role pada form pendaftaran (Narasumber masuk kategori Undangan)
        DB::table('event_fields')
            ->where('field_name', 'role')
            ->update([
                'options' => 'Peserta, Panitia, Undangan',
            ]);
    }

    public function down(): void
    {
        DB::table('event_fields')
            ->where('field_name', 'role')
            ->update([
                'options' => 'Peserta, Panitia, Undangan, Narasumber',
            ]);
    }
};
