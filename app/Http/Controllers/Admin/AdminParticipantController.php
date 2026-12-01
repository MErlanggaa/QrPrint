<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\RegistrationTicketMail;
use App\Models\Event;
use App\Models\Participant;
use App\Services\ExcelImporter;
use App\Services\MultiSheetExcelExporter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class AdminParticipantController extends Controller
{
    /**
     * List participants for a specific event with multi-dimensional filtering.
     */
    public function index(Request $request, Event $event)
    {
        $role = $request->query('role', 'all');
        $mode = $request->query('mode', 'all');
        $attendance = $request->query('attendance', 'all');
        $merchandise = $request->query('merchandise', 'all');
        $status = $request->query('status', 'all');
        $search = $request->query('q');

        $query = $event->participants()->latest();

        // 0. Filter Mode Kehadiran (Online / Offline)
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

        // 1. Filter Role / VIP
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

        // 2. Filter Attendance / Kehadiran (Offline Venue OR Online Absensi)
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

        // 3. Filter Merchandise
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

        // 4. Search Filter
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

        $participants = $query->paginate(25)->withQueryString();
        $fields = $event->fields()->get();

        $stats = [
            'total' => $event->participants()->count(),
            'completed' => $event->participants()->where(function ($q) {
                $q->whereIn('status_venue', ['checked_in', 'selesai'])
                  ->orWhereIn('status_attendance', ['present', 'selesai']);
            })->count(),
            'unattended' => $event->participants()->where('status_venue', 'unattended')
                ->whereNotIn('status_attendance', ['present', 'selesai'])
                ->count(),
            'merchandise_eligible' => $event->participants()->where('merchandise_eligible', true)->count(),
            'merchandise_claimed' => $event->participants()->where('merchandise_claimed', true)->count(),
            'filtered_count' => $participants->total(),
        ];

        return view('admin.participants.index', compact(
            'event', 'participants', 'fields', 'role', 'mode', 'attendance', 'merchandise', 'status', 'search', 'stats'
        ));
    }

    /**
     * Store new participant manually.
     */
    public function store(Request $request, Event $event)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'campus' => 'nullable|string|max:255',
            'role' => 'required|string|max:100',
        ]);

        $cleanName = trim($validated['name']);
        $cleanEmail = !empty($validated['email']) ? strtolower(trim($validated['email'])) : null;
        $campus = !empty($validated['campus']) ? trim($validated['campus']) : 'MNC UNIVERSITY';
        $role = trim($validated['role']);
        $merchandiseEligible = $request->has('merchandise_eligible');

        // Duplicate check within event
        if (!empty($cleanEmail)) {
            $existing = Participant::where('event_id', $event->id)
                ->whereRaw('LOWER(TRIM(email)) = ?', [$cleanEmail])
                ->first();
            if ($existing) {
                return back()->withInput()->with('error', "Gagal: Email '{$cleanEmail}' sudah terdaftar pada kegiatan ini!");
            }
        }

        $existingName = Participant::where('event_id', $event->id)
            ->whereRaw('LOWER(TRIM(name)) = ?', [strtolower($cleanName)])
            ->first();
        if ($existingName) {
            return back()->withInput()->with('error', "Gagal: Tamu dengan nama '{$cleanName}' sudah terdaftar!");
        }

        // Generate unique ticket code and barcode
        $slugPrefix = strtoupper(substr(preg_replace('/[^a-zA-Z0-9]/', '', $event->slug), 0, 5));
        do {
            $ticketCode = 'TKT-' . $slugPrefix . '-' . strtoupper(Str::random(6));
        } while (Participant::where('ticket_code', $ticketCode)->exists());

        do {
            $barcodeNumber = date('ymd') . rand(1000, 9999);
        } while (Participant::where('barcode_number', $barcodeNumber)->exists());

        $participant = Participant::create([
            'event_id' => $event->id,
            'ticket_code' => $ticketCode,
            'barcode_number' => $barcodeNumber,
            'name' => $cleanName,
            'email' => $cleanEmail,
            'campus' => $campus,
            'role' => $role,
            'merchandise_eligible' => $merchandiseEligible,
            'merchandise_claimed' => false,
            'status_venue' => 'unattended',
            'status_attendance' => 'absent',
        ]);

        return back()->with('success', "Tamu/Peserta '{$cleanName}' ({$role}) berhasil ditambahkan!");
    }

    /**
     * Update participant data.
     */
    public function update(Request $request, Participant $participant)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'campus' => 'nullable|string|max:255',
            'role' => 'required|string|max:100',
            'status_venue' => 'required|in:unattended,selesai',
        ]);

        $cleanName = trim($validated['name']);
        $cleanEmail = !empty($validated['email']) ? strtolower(trim($validated['email'])) : null;
        $campus = !empty($validated['campus']) ? trim($validated['campus']) : 'MNC UNIVERSITY';
        $role = trim($validated['role']);
        $statusVenue = $validated['status_venue'];
        $merchandiseEligible = $request->has('merchandise_eligible');
        $merchandiseClaimed = $request->has('merchandise_claimed') && $merchandiseEligible;

        // Check duplicate email if changed
        if (!empty($cleanEmail) && strtolower($cleanEmail) !== strtolower((string)$participant->email)) {
            $existing = Participant::where('event_id', $participant->event_id)
                ->where('id', '!=', $participant->id)
                ->whereRaw('LOWER(TRIM(email)) = ?', [$cleanEmail])
                ->first();
            if ($existing) {
                return back()->withInput()->with('error', "Gagal: Email '{$cleanEmail}' sudah digunakan peserta lain!");
            }
        }

        // Attendance timestamp update
        $venueCheckedInAt = $participant->venue_checked_in_at;
        if ($statusVenue === 'selesai' && !$participant->isCompleted()) {
            $venueCheckedInAt = now();
        } elseif ($statusVenue === 'unattended') {
            $venueCheckedInAt = null;
        }

        // Merchandise claimed timestamp update
        $merchandiseClaimedAt = $participant->merchandise_claimed_at;
        if ($merchandiseClaimed && !$participant->merchandise_claimed) {
            $merchandiseClaimedAt = now();
        } elseif (!$merchandiseClaimed) {
            $merchandiseClaimedAt = null;
        }

        $participant->update([
            'name' => $cleanName,
            'email' => $cleanEmail,
            'campus' => $campus,
            'role' => $role,
            'status_venue' => $statusVenue,
            'status_attendance' => $statusVenue === 'selesai' ? 'selesai' : 'absent',
            'venue_checked_in_at' => $venueCheckedInAt,
            'attended_at' => $venueCheckedInAt,
            'merchandise_eligible' => $merchandiseEligible,
            'merchandise_claimed' => $merchandiseClaimed,
            'merchandise_claimed_at' => $merchandiseClaimedAt,
        ]);

        return back()->with('success', "Data peserta '{$cleanName}' berhasil diperbarui.");
    }

    /**
     * Upload Excel / CSV file with guest & participant data to compare, match, and update roles & merchandise.
     */
    public function uploadExcel(Request $request, Event $event)
    {
        if (!$request->hasFile('file')) {
            return back()->with('error', 'Pilih file Excel (.xlsx) atau CSV terlebih dahulu.');
        }

        $file = $request->file('file');
        if (!$file->isValid()) {
            return back()->with('error', 'Upload file gagal atau file rusak.');
        }

        $extension = strtolower($file->getClientOriginalExtension());
        if (!in_array($extension, ['xlsx', 'xls', 'csv', 'txt'])) {
            return back()->with('error', 'Format file harus berupa .xlsx atau .csv.');
        }

        if ($file->getSize() > 10 * 1024 * 1024) {
            return back()->with('error', 'Ukuran file maksimal adalah 10 MB.');
        }

        $realPath = $file->getRealPath();

        try {
            $rows = ExcelImporter::parse($realPath, $extension);
        } catch (\Throwable $e) {
            return back()->with('error', 'Gagal membaca file Excel: ' . $e->getMessage());
        }

        if (empty($rows)) {
            return back()->with('error', 'File Excel kosong atau tidak berisi baris data yang valid.');
        }

        $updatedCount = 0;
        $createdCount = 0;
        $slugPrefix = strtoupper(substr(preg_replace('/[^a-zA-Z0-9]/', '', $event->slug), 0, 5));

        foreach ($rows as $row) {
            $name = '';
            $email = '';
            $campus = '';
            $role = 'Peserta';
            $merchandiseEligible = false;

            foreach ($row as $colKey => $val) {
                $cleanCol = strtolower(trim((string)$colKey));
                $cleanVal = trim((string)$val);

                if (str_contains($cleanCol, 'nama') || str_contains($cleanCol, 'name')) {
                    $name = $cleanVal;
                } elseif (str_contains($cleanCol, 'email') || str_contains($cleanCol, 'mail')) {
                    $email = strtolower($cleanVal);
                } elseif (str_contains($cleanCol, 'kampus') || str_contains($cleanCol, 'univ') || str_contains($cleanCol, 'instansi') || str_contains($cleanCol, 'campus')) {
                    $campus = $cleanVal;
                } elseif (str_contains($cleanCol, 'status') || str_contains($cleanCol, 'role') || str_contains($cleanCol, 'kategori') || str_contains($cleanCol, 'jabatan')) {
                    $role = $cleanVal;
                } elseif (str_contains($cleanCol, 'merchandise') || str_contains($cleanCol, 'merch') || str_contains($cleanCol, 'souvenir') || str_contains($cleanCol, 'goodie')) {
                    $valLower = strtolower($cleanVal);
                    if (in_array($valLower, ['ya', 'yes', '1', 'true', 'dapat', 'berhak', 'y'])) {
                        $merchandiseEligible = true;
                    }
                }
            }

            if (empty($name)) {
                continue;
            }

            // Normalize Role: PESERTA, PANITIA, UNDANGAN, NARASUMBER
            $roleUpper = strtoupper($role);
            if (str_contains($roleUpper, 'PANITIA')) {
                $normalizedRole = 'Panitia';
            } elseif (str_contains($roleUpper, 'NARASUMBER') || str_contains($roleUpper, 'SPEAKER')) {
                $normalizedRole = 'Narasumber';
            } elseif (str_contains($roleUpper, 'UNDANGAN') || str_contains($roleUpper, 'VIP') || str_contains($roleUpper, 'GUEST')) {
                $normalizedRole = 'Undangan';
            } else {
                $normalizedRole = 'Peserta';
            }

            // Match by Email (if provided) or by Name
            $existing = null;
            if (!empty($email)) {
                $existing = Participant::where('event_id', $event->id)
                    ->whereRaw('LOWER(TRIM(email)) = ?', [$email])
                    ->first();
            }

            if (!$existing) {
                $existing = Participant::where('event_id', $event->id)
                    ->whereRaw('LOWER(TRIM(name)) = ?', [strtolower($name)])
                    ->first();
            }

            if ($existing) {
                $existing->role = $normalizedRole;
                if (!empty($campus)) {
                    $existing->campus = $campus;
                }
                $existing->merchandise_eligible = $merchandiseEligible;
                if (!empty($email) && empty($existing->email)) {
                    $existing->email = $email;
                }

                $custom = $existing->custom_data ?? [];
                $custom['role'] = $normalizedRole;
                if (!empty($campus)) {
                    $custom['campus'] = $campus;
                }
                $existing->custom_data = $custom;

                $existing->save();
                $updatedCount++;
            } else {
                do {
                    $ticketCode = 'TKT-' . $slugPrefix . '-' . strtoupper(Str::random(6));
                } while (Participant::where('ticket_code', $ticketCode)->exists());

                do {
                    $barcodeNumber = date('ymd') . rand(1000, 9999);
                } while (Participant::where('barcode_number', $barcodeNumber)->exists());

                Participant::create([
                    'event_id' => $event->id,
                    'ticket_code' => $ticketCode,
                    'barcode_number' => $barcodeNumber,
                    'name' => $name,
                    'email' => !empty($email) ? $email : null,
                    'campus' => !empty($campus) ? $campus : 'MNC UNIVERSITY',
                    'role' => $normalizedRole,
                    'merchandise_eligible' => $merchandiseEligible,
                    'merchandise_claimed' => false,
                    'status_venue' => 'unattended',
                    'status_attendance' => 'absent',
                    'custom_data' => [
                        'campus' => !empty($campus) ? $campus : 'MNC UNIVERSITY',
                        'role' => $normalizedRole,
                    ],
                ]);

                $createdCount++;
            }
        }

        return back()->with('success', "Sinkronisasi Excel Berhasil! {$updatedCount} data peserta terdaftar diperbarui status & merchandise-nya, {$createdCount} data tamu baru berhasil ditambahkan.");
    }

    /**
     * Download Excel/CSV template for guest data comparison.
     */
    public function downloadTemplate(Event $event)
    {
        $headers = ['Nama Lengkap', 'Asal Kampus / Instansi', 'Status / Role', 'Merchandise (Ya/Tidak)', 'Email (Boleh Kosong)'];
        $sampleRows = [
            ['MUHAMMAD REZKI', 'MNC UNIVERSITY', 'Peserta', 'Ya', ''],
            ['DR. IR. HENDRA WIJAYA', 'POLITEKNIK APP JAKARTA', 'Narasumber', 'Ya', ''],
            ['SARAH AMELIA PUTRI', 'MULTIMEDIA NUSANTARA POLYTECHNIC', 'Panitia', 'Tidak', ''],
            ['PROF. BAMBANG SUTRISNO', 'UNIBI', 'Undangan', 'Ya', ''],
        ];

        $sheets = [
            [
                'title' => 'Template Tamu SNMIP',
                'headers' => $headers,
                'rows' => $sampleRows,
            ]
        ];

        $filePath = MultiSheetExcelExporter::createMultiSheetXlsx($sheets);
        $fileName = 'Template_Data_Tamu_SNMIP_2026.xlsx';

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

    /**
     * Toggle Gate 1 (Venue Check-in / Selesai) status manually.
     */
    public function toggleVenue(Participant $participant)
    {
        if ($participant->isCompleted()) {
            $participant->update([
                'status_venue' => 'unattended',
                'status_attendance' => 'absent',
                'venue_checked_in_at' => null,
            ]);
            $msg = "Status peserta '{$participant->name}' diubah menjadi: Belum Selesai.";
        } else {
            $participant->update([
                'status_venue' => 'selesai',
                'status_attendance' => 'selesai',
                'venue_checked_in_at' => now(),
                'attended_at' => now(),
            ]);
            $msg = "Status peserta '{$participant->name}' diubah menjadi: SELESAI.";
        }

        return back()->with('success', $msg);
    }

    /**
     * Toggle Merchandise Claimed status.
     */
    public function toggleMerchandise(Participant $participant)
    {
        if ($participant->isMerchandiseClaimed()) {
            $participant->update([
                'merchandise_claimed' => false,
                'merchandise_claimed_at' => null,
            ]);
            $msg = "Status klaim merchandise untuk '{$participant->name}' dibatalkan.";
        } else {
            $participant->update([
                'merchandise_claimed' => true,
                'merchandise_claimed_at' => now(),
                'merchandise_eligible' => true,
            ]);
            $msg = "Merchandise berhasil ditandai SUDAH DIAMBIL oleh '{$participant->name}'.";
        }

        return back()->with('success', $msg);
    }

    /**
     * Toggle Merchandise Eligibility status.
     */
    public function toggleMerchandiseEligible(Participant $participant)
    {
        $newVal = !$participant->merchandise_eligible;
        $participant->update([
            'merchandise_eligible' => $newVal,
            'merchandise_claimed' => $newVal ? $participant->merchandise_claimed : false,
        ]);

        $stateText = $newVal ? 'BERHAK mendapatkan merchandise' : 'TIDAK berhak mendapatkan merchandise';
        return back()->with('success', "Status '{$participant->name}' diubah: {$stateText}.");
    }

    /**
     * Resend / Push Barcode ticket email to participant.
     */
    public function resendTicket(Request $request, Participant $participant)
    {
        $targetEmail = trim($request->input('email', (string)$participant->email));

        if (empty($targetEmail)) {
            return back()->with('error', "Peserta '{$participant->name}' belum memiliki alamat email. Masukkan alamat email terlebih dahulu.");
        }

        // If email was changed or newly provided, update participant email
        if (strtolower($targetEmail) !== strtolower((string)$participant->email)) {
            $participant->update(['email' => strtolower($targetEmail)]);
        }

        try {
            Mail::to($participant->email)->send(new RegistrationTicketMail($participant, $participant->event));
            return back()->with('success', "Barcode e-tiket resmi berhasil dikirimkan ke Gmail '{$participant->email}' untuk tamu '{$participant->name}'!");
        } catch (\Throwable $e) {
            return back()->with('error', "Gagal mengirim barcode email: " . $e->getMessage() . ". Periksa pengaturan Gmail SMTP Anda.");
        }
    }

    /**
     * Delete participant record.
     */
    public function destroy(Participant $participant)
    {
        $name = $participant->name;
        $participant->delete();

        return back()->with('success', "Peserta '{$name}' berhasil dihapus.");
    }
}
