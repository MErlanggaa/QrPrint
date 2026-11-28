<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\EventField;
use App\Models\Participant;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Admin User
        $admin = User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Administrator SNMIP',
                'password' => Hash::make('admin123'),
            ]
        );

        // 2. Focused Event: SNMIP 2026
        // Deactivate old events if any, focus on SNMIP 2026
        Event::where('slug', '!=', 'snmip-2026')->update(['is_active' => false]);

        $event = Event::updateOrCreate(
            ['slug' => 'snmip-2026'],
            [
                'title' => 'SNMIP 2026',
                'description' => 'Seminar Nasional Manajemen Industri dan Rantai Pasok 2026 diselenggarakan oleh Politeknik APP Jakarta dan MNC University.',
                'location' => 'Auditorium MNC University, Jakarta',
                'event_date' => '2026-12-03',
                'is_active' => true,
                'label_config' => [
                    'header_title' => 'SNMIP 2026',
                    'sub_header' => 'Seminar Nasional Manajemen Industri dan Rantai Pasok',
                    'date_venue' => 'JAKARTA, 3 DESEMBER 2026 | AUDITORIUM MNC UNIVERSITY',
                    'host_text' => 'HOST: Politeknik APP Jakarta & MNC University',
                    'label_width_mm' => 80,
                    'label_height_mm' => 40,
                    'show_barcode' => true,
                    'font_size' => 'normal',
                    'alignment' => 'center',
                ],
            ]
        );

        // 3. Form Fields for Event
        $fields = [
            [
                'label' => 'Asal Kampus / Instansi',
                'field_name' => 'campus',
                'field_type' => 'text',
                'options' => null,
                'is_required' => true,
                'placeholder' => 'Contoh: MNC UNIVERSITY atau POLITEKNIK APP JAKARTA',
                'order_index' => 1,
            ],
            [
                'label' => 'Status / Kategori Kehadiran',
                'field_name' => 'role',
                'field_type' => 'select',
                'options' => 'Peserta, Panitia, Undangan, Narasumber',
                'is_required' => true,
                'placeholder' => 'Pilih Status Kehadiran',
                'order_index' => 2,
            ],
            [
                'label' => 'Nomor WhatsApp / HP',
                'field_name' => 'whatsapp',
                'field_type' => 'tel',
                'options' => null,
                'is_required' => true,
                'placeholder' => '081234567890',
                'order_index' => 3,
            ],
            [
                'label' => 'Program Studi / Divisi / Jabatan',
                'field_name' => 'prodi',
                'field_type' => 'text',
                'options' => null,
                'is_required' => false,
                'placeholder' => 'Contoh: Manajemen / Teknik Industri / Staff',
                'order_index' => 4,
            ],
        ];

        foreach ($fields as $fieldData) {
            EventField::updateOrCreate(
                ['event_id' => $event->id, 'field_name' => $fieldData['field_name']],
                $fieldData
            );
        }

        // 4. Sample Participants (including reference sample from user card image)
        $sampleParticipants = [
            [
                'ticket_code' => 'TKT-SNMIP-1001',
                'barcode_number' => '20260001',
                'name' => 'MUHAMMAD REZKI',
                'email' => 'muhammad.rezki@mnc.ac.id',
                'campus' => 'MNC UNIVERSITY',
                'role' => 'PESERTA',
                'merchandise_eligible' => true,
                'merchandise_claimed' => false,
                'merchandise_claimed_at' => null,
                'custom_data' => [
                    'campus' => 'MNC UNIVERSITY',
                    'role' => 'Peserta',
                    'whatsapp' => '081234567891',
                    'prodi' => 'Manajemen Bisnis',
                ],
                'status_venue' => 'unattended',
                'venue_checked_in_at' => null,
                'status_attendance' => 'absent',
                'attended_at' => null,
            ],
            [
                'ticket_code' => 'TKT-SNMIP-1002',
                'barcode_number' => '20260002',
                'name' => 'DR. IR. HENDRA WIJAYA',
                'email' => 'hendra.wijaya@app.ac.id',
                'campus' => 'POLITEKNIK APP JAKARTA',
                'role' => 'NARASUMBER',
                'merchandise_eligible' => true,
                'merchandise_claimed' => true,
                'merchandise_claimed_at' => now()->subMinutes(30),
                'custom_data' => [
                    'campus' => 'POLITEKNIK APP JAKARTA',
                    'role' => 'Narasumber',
                    'whatsapp' => '081298765432',
                    'prodi' => 'Teknik Industri',
                ],
                'status_venue' => 'selesai',
                'venue_checked_in_at' => now()->subMinutes(30),
                'status_attendance' => 'selesai',
                'attended_at' => now()->subMinutes(25),
            ],
            [
                'ticket_code' => 'TKT-SNMIP-1003',
                'barcode_number' => '20260003',
                'name' => 'SARAH AMELIA PUTRI',
                'email' => 'sarah.amelia@gmail.com',
                'campus' => 'MULTIMEDIA NUSANTARA POLYTECHNIC',
                'role' => 'PANITIA',
                'merchandise_eligible' => false,
                'merchandise_claimed' => false,
                'merchandise_claimed_at' => null,
                'custom_data' => [
                    'campus' => 'MULTIMEDIA NUSANTARA POLYTECHNIC',
                    'role' => 'Panitia',
                    'whatsapp' => '085712345678',
                    'prodi' => 'Logistik & Supply Chain',
                ],
                'status_venue' => 'unattended',
                'venue_checked_in_at' => null,
                'status_attendance' => 'absent',
                'attended_at' => null,
            ],
            [
                'ticket_code' => 'TKT-SNMIP-1004',
                'barcode_number' => '20260004',
                'name' => 'PROF. BAMBANG SUTRISNO',
                'email' => 'bambang.sutrisno@unibi.ac.id',
                'campus' => 'UNIBI',
                'role' => 'UNDANGAN',
                'merchandise_eligible' => true,
                'merchandise_claimed' => false,
                'merchandise_claimed_at' => null,
                'custom_data' => [
                    'campus' => 'UNIBI',
                    'role' => 'Undangan',
                    'whatsapp' => '081398761234',
                    'prodi' => 'Rektorat',
                ],
                'status_venue' => 'unattended',
                'venue_checked_in_at' => null,
                'status_attendance' => 'absent',
                'attended_at' => null,
            ],
        ];

        foreach ($sampleParticipants as $pData) {
            Participant::updateOrCreate(
                ['ticket_code' => $pData['ticket_code']],
                array_merge($pData, ['event_id' => $event->id])
            );
        }
    }
}
