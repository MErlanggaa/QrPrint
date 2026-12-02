<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Participant;
use App\Services\MultiSheetExcelExporter;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminExportController extends Controller
{
    /**
     * Export event data with 2 distinct sheets:
     * Sheet 1: Data Tamu & Peserta (Filtered by user active filter)
     * Sheet 2: Selesai Hadir / Check-In (Filtered by user active filter)
     */
    public function exportEvent(Request $request, Event $event)
    {
        $fields = $event->fields()->orderBy('order_index')->get();

        $dynamicHeaders = $fields->pluck('label')->toArray();
        $dynamicKeys = $fields->pluck('field_name')->toArray();

        // Sheet 1 Headers: Data Tamu & Peserta
        $sheet1Headers = array_merge(
            ['No', 'Kode Tiket', 'Nomor Barcode', 'Nama Lengkap', 'Alamat Email', 'Asal Kampus / Instansi', 'Status / Role', 'Mode Kehadiran', 'Breakout Room', 'Nomor Artikel', 'Hak Merchandise', 'Status Ambil Merchandise'],
            $dynamicHeaders,
            ['Waktu Registrasi', 'Status Kehadiran', 'Waktu Verifikasi']
        );

        // Sheet 2 Headers: Selesai Hadir
        $sheet2Headers = array_merge(
            ['No', 'Kode Tiket', 'Nomor Barcode (Stiker)', 'Nama Lengkap', 'Alamat Email', 'Asal Kampus / Instansi', 'Status / Role', 'Mode Kehadiran', 'Breakout Room', 'Nomor Artikel', 'Hak Merchandise', 'Status Ambil Merchandise'],
            $dynamicHeaders,
            ['Waktu Registrasi', 'Waktu Selesai Verifikasi', 'Status Absensi Sesi', 'Waktu Sesi']
        );

        // Apply Exact Filters from User Selection
        $query = $event->participants();

        $role = $request->query('role');
        $mode = $request->query('mode');
        $attendance = $request->query('attendance');
        $merchandise = $request->query('merchandise');
        $status = $request->query('status');
        $search = $request->query('q');

        // Filter Mode Kehadiran (Online / Offline)
        if (!empty($mode) && $mode !== 'all') {
            if ($mode === 'online') {
                $query->where('attendance_mode', 'online');
            } elseif ($mode === 'offline') {
                $query->where(function ($q) {
                    $q->where('attendance_mode', 'offline')
                      ->orWhereNull('attendance_mode');
                });
            }
        }

        // Filter Role / VIP
        if (!empty($role) && $role !== 'all') {
            if ($role === 'vip' || $role === 'undangan') {
                $query->where(function($q) {
                    $q->where('role', 'LIKE', '%undangan%')
                      ->orWhere('role', 'LIKE', '%vip%')
                      ->orWhere('role', 'LIKE', '%narasumber%')
                      ->orWhere('role', 'LIKE', '%speaker%');
                });
            } else {
                $query->where('role', 'LIKE', "%{$role}%");
            }
        }

        // Filter Attendance (Offline Venue OR Online Absensi)
        if (!empty($attendance) && $attendance !== 'all') {
            if (in_array($attendance, ['hadir', 'selesai', 'venue_checked_in'])) {
                $query->where(function ($q) {
                    $q->whereIn('status_venue', ['checked_in', 'selesai'])
                      ->orWhereIn('status_attendance', ['present', 'selesai']);
                });
            } elseif ($attendance === 'belum' || $attendance === 'venue_unattended') {
                $query->where('status_venue', 'unattended')
                      ->whereNotIn('status_attendance', ['present', 'selesai']);
            }
        } elseif (!empty($status) && $status !== 'all') {
            if ($status === 'venue_checked_in' || $status === 'selesai') {
                $query->where(function ($q) {
                    $q->whereIn('status_venue', ['checked_in', 'selesai'])
                      ->orWhereIn('status_attendance', ['present', 'selesai']);
                });
            } elseif ($status === 'venue_unattended') {
                $query->where('status_venue', 'unattended')
                      ->whereNotIn('status_attendance', ['present', 'selesai']);
            }
        }

        // Filter Merchandise
        if (!empty($merchandise) && $merchandise !== 'all') {
            if ($merchandise === 'dapat' || $merchandise === 'eligible' || $merchandise === 'ya') {
                $query->where('merchandise_eligible', true);
            } elseif ($merchandise === 'sudah' || $merchandise === 'claimed') {
                $query->where('merchandise_eligible', true)->where('merchandise_claimed', true);
            } elseif ($merchandise === 'belum') {
                $query->where('merchandise_eligible', true)->where('merchandise_claimed', false);
            } elseif ($merchandise === 'tidak') {
                $query->where('merchandise_eligible', false);
            }
        } elseif (!empty($status)) {
            if ($status === 'merchandise_eligible') {
                $query->where('merchandise_eligible', true);
            } elseif ($status === 'merchandise_claimed') {
                $query->where('merchandise_claimed', true);
            }
        }

        // Search Filter
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%")
                  ->orWhere('campus', 'LIKE', "%{$search}%")
                  ->orWhere('role', 'LIKE', "%{$search}%")
                  ->orWhere('ticket_code', 'LIKE', "%{$search}%")
                  ->orWhere('barcode_number', 'LIKE', "%{$search}%");
            });
        }

        // 2. Query Filtered Data
        $allParticipants = (clone $query)->orderBy('created_at', 'asc')->get();
        $completedParticipants = (clone $query)
            ->where(function ($q) {
                $q->whereIn('status_venue', ['checked_in', 'selesai'])
                  ->orWhereIn('status_attendance', ['present', 'selesai']);
            })
            ->orderBy('venue_checked_in_at', 'asc')
            ->get();

        // 3. Format Sheet 1 Rows
        $sheet1Rows = [];
        $no1 = 1;
        foreach ($allParticipants as $p) {
            $modeLabel = strtoupper($p->attendance_mode ?? 'offline');
            $row = [
                $no1++,
                $p->ticket_code,
                $p->barcode_number,
                $p->name,
                $p->email ?? '-',
                $p->campus ?? $p->getCustomValue('campus', '-'),
                $p->formatted_role,
                $modeLabel,
                $p->breakout_room ?? '-',
                $p->article_number ?? '-',
                $p->merchandise_eligible ? 'YA' : 'TIDAK',
                $p->merchandise_claimed ? 'SUDAH DIAMBIL (' . ($p->merchandise_claimed_at ? $p->merchandise_claimed_at->format('H:i') : '') . ')' : ($p->merchandise_eligible ? 'BELUM DIAMBIL' : '-'),
            ];

            foreach ($dynamicKeys as $key) {
                $row[] = $p->getCustomValue($key, '-');
            }

            $statusLabel = 'BELUM SELESAI';
            if ($p->isCompleted()) {
                $statusLabel = 'SELESAI (OFFLINE)';
            } elseif ($p->isAttended()) {
                $statusLabel = 'HADIR (ONLINE)';
            }

            $verifiedAt = $p->venue_checked_in_at ?? $p->attended_at;

            $row[] = $p->created_at ? $p->created_at->format('Y-m-d H:i:s') : '-';
            $row[] = $statusLabel;
            $row[] = $verifiedAt ? $verifiedAt->format('Y-m-d H:i:s') : '-';

            $sheet1Rows[] = $row;
        }

        // 4. Format Sheet 2 Rows
        $sheet2Rows = [];
        $no2 = 1;
        foreach ($completedParticipants as $p) {
            $modeLabel = strtoupper($p->attendance_mode ?? 'offline');
            $row = [
                $no2++,
                $p->ticket_code,
                $p->barcode_number,
                $p->name,
                $p->email ?? '-',
                $p->campus ?? $p->getCustomValue('campus', '-'),
                $p->formatted_role,
                $modeLabel,
                $p->breakout_room ?? '-',
                $p->article_number ?? '-',
                $p->merchandise_eligible ? 'YA' : 'TIDAK',
                $p->merchandise_claimed ? 'SUDAH DIAMBIL (' . ($p->merchandise_claimed_at ? $p->merchandise_claimed_at->format('H:i') : '') . ')' : ($p->merchandise_eligible ? 'BELUM DIAMBIL' : '-'),
            ];

            foreach ($dynamicKeys as $key) {
                $row[] = $p->getCustomValue($key, '-');
            }

            $verifiedAt = $p->venue_checked_in_at ?? $p->attended_at;

            $row[] = $p->created_at ? $p->created_at->format('Y-m-d H:i:s') : '-';
            $row[] = $verifiedAt ? $verifiedAt->format('Y-m-d H:i:s') : '-';
            $row[] = $p->isAttended() ? "HADIR ({$modeLabel})" : 'BELUM';
            $row[] = $p->attended_at ? $p->attended_at->format('Y-m-d H:i:s') : '-';

            $sheet2Rows[] = $row;
        }

        // 5. Generate Multi-Sheet Excel
        $sheets = [
            [
                'title' => 'Hasil Filter (' . count($allParticipants) . ')',
                'headers' => $sheet1Headers,
                'rows' => $sheet1Rows,
            ],
            [
                'title' => 'Selesai Hadir (' . count($completedParticipants) . ')',
                'headers' => $sheet2Headers,
                'rows' => $sheet2Rows,
            ],
        ];

        $filePath = MultiSheetExcelExporter::createMultiSheetXlsx($sheets);
        $fileName = 'Data_Peserta_' . Str::slug($event->slug) . '_Filtered_' . date('Ymd_His') . '.xlsx';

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
