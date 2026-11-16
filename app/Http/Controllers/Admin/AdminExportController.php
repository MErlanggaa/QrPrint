<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Participant;
use App\Services\MultiSheetExcelExporter;
use Illuminate\Support\Str;

class AdminExportController extends Controller
{
    /**
     * Export event data with 2 distinct sheets:
     * Sheet 1: Semua Pendaftar
     * Sheet 2: Masuk Venue (Check-In)
     */
    public function exportEvent(Event $event)
    {
        $fields = $event->fields()->orderBy('order_index')->get();

        // 1. Prepare Base Headers
        $dynamicHeaders = $fields->pluck('label')->toArray();
        $dynamicKeys = $fields->pluck('field_name')->toArray();

        // Sheet 1 Headers: Semua Pendaftar
        $sheet1Headers = array_merge(
            ['No', 'Kode Tiket', 'Nomor Barcode Kotak', 'Nama Lengkap', 'Alamat Email'],
            $dynamicHeaders,
            ['Waktu Registrasi', 'Status Masuk Venue (Gate 1)', 'Waktu Masuk Venue', 'Status Absensi (Gate 2)', 'Waktu Absensi']
        );

        // Sheet 2 Headers: Masuk Venue
        $sheet2Headers = array_merge(
            ['No', 'Kode Tiket', 'Nomor Barcode Kotak (Tercetak di Badge)', 'Nama Lengkap', 'Alamat Email'],
            $dynamicHeaders,
            ['Waktu Registrasi', 'Waktu Masuk Venue (Gate 1)', 'Status Absensi Venue (Gate 2)', 'Waktu Absensi']
        );

        // 2. Query Data
        $allParticipants = $event->participants()->orderBy('created_at', 'asc')->get();
        $venueParticipants = $event->participants()->where('status_venue', 'checked_in')->orderBy('venue_checked_in_at', 'asc')->get();

        // 3. Format Sheet 1 Rows
        $sheet1Rows = [];
        $no1 = 1;
        foreach ($allParticipants as $p) {
            $row = [
                $no1++,
                $p->ticket_code,
                $p->barcode_number,
                $p->name,
                $p->email ?? '-',
            ];

            foreach ($dynamicKeys as $key) {
                $row[] = $p->getCustomValue($key, '-');
            }

            $row[] = $p->created_at ? $p->created_at->format('Y-m-d H:i:s') : '-';
            $row[] = $p->isCheckedInVenue() ? 'SUDAH MASUK' : 'BELUM MASUK';
            $row[] = $p->venue_checked_in_at ? $p->venue_checked_in_at->format('Y-m-d H:i:s') : '-';
            $row[] = $p->isAttended() ? 'HADIR' : 'BELUM';
            $row[] = $p->attended_at ? $p->attended_at->format('Y-m-d H:i:s') : '-';

            $sheet1Rows[] = $row;
        }

        // 4. Format Sheet 2 Rows
        $sheet2Rows = [];
        $no2 = 1;
        foreach ($venueParticipants as $p) {
            $row = [
                $no2++,
                $p->ticket_code,
                $p->barcode_number,
                $p->name,
                $p->email ?? '-',
            ];

            foreach ($dynamicKeys as $key) {
                $row[] = $p->getCustomValue($key, '-');
            }

            $row[] = $p->created_at ? $p->created_at->format('Y-m-d H:i:s') : '-';
            $row[] = $p->venue_checked_in_at ? $p->venue_checked_in_at->format('Y-m-d H:i:s') : '-';
            $row[] = $p->isAttended() ? 'SUDAH ABSEN' : 'BELUM ABSEN';
            $row[] = $p->attended_at ? $p->attended_at->format('Y-m-d H:i:s') : '-';

            $sheet2Rows[] = $row;
        }

        // 5. Generate Multi-Sheet Excel
        $sheets = [
            [
                'title' => 'Semua Pendaftar',
                'headers' => $sheet1Headers,
                'rows' => $sheet1Rows,
            ],
            [
                'title' => 'Masuk Venue',
                'headers' => $sheet2Headers,
                'rows' => $sheet2Rows,
            ],
        ];

        $filePath = MultiSheetExcelExporter::createMultiSheetXlsx($sheets);
        $fileName = 'Data_Peserta_' . Str::slug($event->slug) . '_' . date('Ymd_His') . '.xlsx';

        return response()->streamDownload(function () use ($filePath) {
            $fp = fopen($filePath, 'rb');
            if ($fp) {
                fpassthru($fp);
                fclose($fp);
            }
            @unlink($filePath);
        }, $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
        ]);
    }
}
