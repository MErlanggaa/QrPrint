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
                'name' => 'Administrator',
                'password' => Hash::make('admin123'),
            ]
        );

        // 2. Sample Event
        $event = Event::updateOrCreate(
            ['slug' => 'seminar-ti-2026'],
            [
                'title' => 'Seminar Nasional Artificial Intelligence & IoT 2026',
                'description' => 'Seminar nasional tahunan menghadirkan pakar industri dan akademisi terkemuka.',
                'location' => 'Auditorium Utama Lantai 3',
                'event_date' => now()->addDays(7)->toDateString(),
                'is_active' => true,
                'label_config' => [
                    'header_title' => 'SEMINAR NASIONAL AI 2026',
                    'sub_header' => 'BADGE RESMI PESERTA',
                    'show_event_name' => true,
                    'show_participant_name' => true,
                    'custom_field_key' => 'prodi',
                    'show_barcode' => true,
                    'show_timestamp' => true,
                    'footer_note' => 'Tunjukkan barcode ini untuk absensi di dalam venue',
                    'label_width_mm' => 58,
                    'font_size' => 'normal',
                    'alignment' => 'center',
                ],
            ]
        );

        // 3. Form Fields for Event
        $fields = [
            [
                'label' => 'Program Studi',
                'field_name' => 'prodi',
                'field_type' => 'select',
                'options' => 'Teknik Informatika, Sistem Informasi, Teknik Komputer, Rekayasa Perangkat Lunak, Manajemen Bisnis',
                'is_required' => true,
                'placeholder' => 'Pilih Program Studi',
                'order_index' => 1,
            ],
            [
                'label' => 'Alamat Domisili',
                'field_name' => 'alamat',
                'field_type' => 'text',
                'options' => null,
                'is_required' => true,
                'placeholder' => 'Contoh: Jl. Sudirman No. 45, Jakarta',
                'order_index' => 2,
            ],
            [
                'label' => 'Nomor WhatsApp',
                'field_name' => 'whatsapp',
                'field_type' => 'tel',
                'options' => null,
                'is_required' => true,
                'placeholder' => '081234567890',
                'order_index' => 3,
            ],
            [
                'label' => 'Asal Instansi / Universitas',
                'field_name' => 'instansi',
                'field_type' => 'text',
                'options' => null,
                'is_required' => false,
                'placeholder' => 'Nama Kampus atau Perusahaan',
                'order_index' => 4,
            ],
        ];

        foreach ($fields as $fieldData) {
            EventField::updateOrCreate(
                ['event_id' => $event->id, 'field_name' => $fieldData['field_name']],
                $fieldData
            );
        }

        // 4. Sample Participants
        $participants = [
            [
                'ticket_code' => 'TKT-AI26-1001',
                'barcode_number' => '20261001',
                'name' => 'Dimas Arya Pratama',
                'email' => 'dimas@gmail.com',
                'custom_data' => [
                    'prodi' => 'Teknik Informatika',
                    'alamat' => 'Kota Surabaya',
                    'whatsapp' => '081234567891',
                    'instansi' => 'Institut Teknologi Sepuluh Nopember',
                ],
                'status_venue' => 'unattended',
                'venue_checked_in_at' => null,
                'status_attendance' => 'absent',
                'attended_at' => null,
            ],
            [
                'ticket_code' => 'TKT-AI26-1002',
                'barcode_number' => '20261002',
                'name' => 'Siti Nurhaliza Putri',
                'email' => 'siti@gmail.com',
                'custom_data' => [
                    'prodi' => 'Sistem Informasi',
                    'alamat' => 'Kota Malang',
                    'whatsapp' => '081298765432',
                    'instansi' => 'Universitas Brawijaya',
                ],
                'status_venue' => 'checked_in',
                'venue_checked_in_at' => now()->subMinutes(45),
                'status_attendance' => 'absent',
                'attended_at' => null,
            ],
            [
                'ticket_code' => 'TKT-AI26-1003',
                'barcode_number' => '20261003',
                'name' => 'Rian Hidayatullah',
                'email' => 'rian@gmail.com',
                'custom_data' => [
                    'prodi' => 'Teknik Komputer',
                    'alamat' => 'Kota Bandung',
                    'whatsapp' => '085712345678',
                    'instansi' => 'Telkom University',
                ],
                'status_venue' => 'checked_in',
                'venue_checked_in_at' => now()->subHours(1),
                'status_attendance' => 'present',
                'attended_at' => now()->subMinutes(20),
            ],
        ];

        foreach ($participants as $p) {
            Participant::updateOrCreate(
                ['ticket_code' => $p['ticket_code']],
                array_merge(['event_id' => $event->id], $p)
            );
        }
    }
}
