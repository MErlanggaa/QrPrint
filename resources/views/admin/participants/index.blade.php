    @extends('layouts.admin')

    @section('title', 'Data Tamu & Peserta - ' . $event->title)
    @section('page_title', 'Data Tamu & Peserta: ' . $event->title)

    @section('top_actions')
        <div class="flex flex-wrap items-center gap-2 w-full sm:w-auto">
            <!-- Tambah Peserta Manual Button -->
            <button type="button" onclick="openCreateModal()" class="px-3 py-1.5 sm:px-3.5 sm:py-2 rounded-lg bg-[#0f2b5c] hover:bg-[#1b4d89] text-white font-semibold text-[11px] sm:text-xs transition flex items-center cursor-pointer shadow-xs">
                <i class="fa-solid fa-user-plus mr-1.5 text-amber-300"></i> Tambah Tamu
            </button>

            <!-- Upload Excel Button -->
            <button type="button" onclick="document.getElementById('uploadExcelModal').classList.remove('hidden')" class="px-3 py-1.5 sm:px-3.5 sm:py-2 rounded-lg bg-slate-900 hover:bg-slate-800 text-white font-semibold text-[11px] sm:text-xs transition flex items-center cursor-pointer shadow-xs">
                <i class="fa-solid fa-file-arrow-up mr-1.5 text-amber-400"></i> Upload Excel
            </button>

            <!-- Filter-Aware 2-Sheet Excel Download Button -->
            <a href="{{ route('admin.events.export-excel', array_merge(['event' => $event->id], request()->query())) }}" class="px-3 py-1.5 sm:px-3.5 sm:py-2 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white font-semibold text-[11px] sm:text-xs transition flex items-center shadow-xs" title="Download Excel 2 Sheet sesuai filter yang sedang aktif">
                <i class="fa-solid fa-file-excel mr-1.5 text-emerald-200"></i> Download Excel ({{ $stats['filtered_count'] }})
            </a>
        </div>
    @endsection

    @section('content')
    <div class="space-y-5">

        <!-- Overview Stats Cards -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            <div class="bg-white p-4 rounded-xl border border-slate-200">
                <div class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Total Pendaftar</div>
                <div class="text-2xl font-bold text-slate-900 mt-1">{{ $stats['total'] }}</div>
                <div class="text-[11px] text-blue-700 font-medium mt-0.5">Sheet 1 Excel (Semua Data)</div>
            </div>

            <div class="bg-white p-4 rounded-xl border border-slate-200">
                <div class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Selesai Hadir</div>
                <div class="text-2xl font-bold text-emerald-700 mt-1">{{ $stats['completed'] }}</div>
                <div class="text-[11px] text-emerald-700 font-medium mt-0.5">Sheet 2 Excel (Sudah Scan)</div>
            </div>

            <div class="bg-white p-4 rounded-xl border border-slate-200">
                <div class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Belum Hadir</div>
                <div class="text-2xl font-bold text-amber-700 mt-1">{{ $stats['unattended'] }}</div>
                <div class="text-[11px] text-slate-400 mt-0.5">Menunggu scan barcode</div>
            </div>

            <div class="bg-white p-4 rounded-xl border border-slate-200">
                <div class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Hak Merchandise</div>
                <div class="text-2xl font-bold text-slate-800 mt-1">{{ $stats['merchandise_eligible'] }}</div>
                <div class="text-[11px] text-slate-500 mt-0.5">{{ $stats['merchandise_claimed'] }} sudah diambil</div>
            </div>
        </div>

    <!-- Filter & Search Toolbar (Multi-Dimensional) -->
    <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-2xs space-y-3">
        <form action="{{ route('admin.events.participants.index', $event) }}" method="GET" class="space-y-3">
            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 text-xs">
                <!-- 1. Mode Kehadiran Filter (Online / Offline) -->
                <div class="lg:col-span-2">
                    <label class="block font-bold text-slate-700 mb-1">
                        <i class="fa-solid fa-laptop-file mr-1 text-emerald-600"></i> Mode
                    </label>
                    <select name="mode" class="w-full px-3 py-2 rounded-lg border border-slate-300 bg-white font-medium focus:outline-none focus:border-[#0f2b5c]">
                        <option value="all" {{ ($mode ?? 'all') === 'all' ? 'selected' : '' }}>-- Semua Mode --</option>
                        <option value="offline" {{ ($mode ?? '') === 'offline' ? 'selected' : '' }}>🏢 Offline</option>
                        <option value="online" {{ ($mode ?? '') === 'online' ? 'selected' : '' }}>💻 Online</option>
                    </select>
                </div>

                <!-- 2. Role / VIP Filter -->
                <div class="lg:col-span-2">
                    <label class="block font-bold text-slate-700 mb-1">
                        <i class="fa-solid fa-user-tag mr-1 text-[#0f2b5c]"></i> Role / Kategori
                    </label>
                    <select name="role" class="w-full px-3 py-2 rounded-lg border border-slate-300 bg-white font-medium focus:outline-none focus:border-[#0f2b5c]">
                        <option value="all" {{ ($role ?? 'all') === 'all' ? 'selected' : '' }}>-- Semua Role --</option>
                        <option value="vip" {{ ($role ?? '') === 'vip' || ($role ?? '') === 'undangan' ? 'selected' : '' }}>⭐ Undangan / VIP</option>
                        <option value="panitia" {{ ($role ?? '') === 'panitia' ? 'selected' : '' }}>🛡️ Panitia</option>
                        <option value="peserta" {{ ($role ?? '') === 'peserta' ? 'selected' : '' }}>🎓 Peserta</option>
                    </select>
                </div>

                <!-- 3. Attendance Filter -->
                <div class="lg:col-span-3">
                    <label class="block font-bold text-slate-700 mb-1">
                        <i class="fa-solid fa-clipboard-check mr-1 text-emerald-600"></i> Status Kehadiran
                    </label>
                    <select name="attendance" class="w-full px-3 py-2 rounded-lg border border-slate-300 bg-white font-medium focus:outline-none focus:border-[#0f2b5c]">
                        <option value="all" {{ ($attendance ?? 'all') === 'all' ? 'selected' : '' }}>-- Semua Kehadiran --</option>
                        <option value="selesai" {{ in_array(($attendance ?? ''), ['selesai', 'hadir', 'venue_checked_in']) ? 'selected' : '' }}>✅ Sudah Hadir / Absen</option>
                        <option value="belum" {{ in_array(($attendance ?? ''), ['belum', 'venue_unattended']) ? 'selected' : '' }}>⏳ Belum Hadir</option>
                    </select>
                </div>

                <!-- 4. Merchandise Filter -->
                <div class="lg:col-span-2">
                    <label class="block font-bold text-slate-700 mb-1">
                        <i class="fa-solid fa-gift mr-1 text-amber-500"></i> Merchandise
                    </label>
                    <select name="merchandise" class="w-full px-3 py-2 rounded-lg border border-slate-300 bg-white font-medium focus:outline-none focus:border-[#0f2b5c]">
                        <option value="all" {{ ($merchandise ?? 'all') === 'all' ? 'selected' : '' }}>-- Semua --</option>
                        <option value="dapat" {{ in_array(($merchandise ?? ''), ['dapat', 'eligible', 'ya']) ? 'selected' : '' }}>🎁 Berhak (Semua)</option>
                        <option value="sudah" {{ in_array(($merchandise ?? ''), ['sudah', 'claimed']) ? 'selected' : '' }}>🎁 Sudah Diambil</option>
                        <option value="belum" {{ ($merchandise ?? '') === 'belum' ? 'selected' : '' }}>🎁 Belum Diambil</option>
                        <option value="tidak" {{ ($merchandise ?? '') === 'tidak' ? 'selected' : '' }}>- Tidak Berhak -</option>
                    </select>
                </div>

                <!-- 5. Search Box -->
                <div class="lg:col-span-3">
                    <label class="block font-bold text-slate-700 mb-1">
                        <i class="fa-solid fa-magnifying-glass mr-1 text-slate-500"></i> Cari Nama / Kampus
                    </label>
                    <div class="flex gap-1.5">
                        <input type="text" name="q" value="{{ $search }}" placeholder="Nama, email, kampus..."
                            class="w-full px-3 py-2 rounded-lg border border-slate-300 focus:outline-none focus:border-[#0f2b5c]">
                        <button type="submit" class="px-3.5 py-2 rounded-lg bg-[#0f2b5c] hover:bg-[#1b4d89] text-white font-bold transition shrink-0 cursor-pointer" title="Terapkan Filter">
                            Filter
                        </button>
                    </div>
                </div>
            </div>

            <!-- Active Filter Badges & Reset -->
                <div class="pt-2 border-t border-slate-100 flex flex-wrap items-center justify-between gap-2 text-xs">
                    <div class="flex flex-wrap items-center gap-1.5">
                        <span class="text-slate-500 font-medium">Filter Aktif:</span>
                        @php
                            $hasFilter = false;
                        @endphp

                    @if(!empty($mode) && $mode !== 'all')
                        @php $hasFilter = true; @endphp
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-teal-100 text-teal-900 border border-teal-200">
                            Mode: {{ strtoupper($mode) }}
                        </span>
                    @endif

                        @if(!empty($role) && $role !== 'all')
                            @php $hasFilter = true; @endphp
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-blue-100 text-blue-900 border border-blue-200">
                                Role: {{ strtoupper($role) }}
                            </span>
                        @endif

                        @if(!empty($attendance) && $attendance !== 'all')
                            @php $hasFilter = true; @endphp
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-900 border border-emerald-200">
                                Kehadiran: {{ $attendance === 'selesai' ? 'SELESAI HADIR' : 'BELUM HADIR' }}
                            </span>
                        @endif

                        @if(!empty($merchandise) && $merchandise !== 'all')
                            @php $hasFilter = true; @endphp
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-100 text-amber-900 border border-amber-200">
                                Merchandise: {{ strtoupper($merchandise) }}
                            </span>
                        @endif

                        @if(!empty($search))
                            @php $hasFilter = true; @endphp
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-slate-200 text-slate-800">
                                Cari: "{{ $search }}"
                            </span>
                        @endif

                        @if(!$hasFilter)
                            <span class="text-slate-400 italic text-[11px]">Semua data ditampilkan</span>
                        @else
                            <a href="{{ route('admin.events.participants.index', $event) }}" class="ml-1 text-rose-600 hover:text-rose-800 font-bold text-[11px] flex items-center">
                                <i class="fa-solid fa-rotate-left mr-1"></i> Reset Semua Filter
                            </a>
                        @endif
                    </div>

                    <div class="flex items-center space-x-3 text-xs">
                        <span class="text-slate-600">
                            Menampilkan <strong>{{ $stats['filtered_count'] }}</strong> data (Total: {{ $stats['total'] }})
                        </span>
                        <a href="{{ route('admin.events.export-excel', array_merge(['event' => $event->id], request()->query())) }}" class="font-bold text-emerald-700 hover:text-emerald-800 flex items-center">
                            <i class="fa-solid fa-download mr-1"></i> Download Excel Hasil Filter
                        </a>
                    </div>
                </div>

            </form>
        </div>

        <!-- Participants Table -->
        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-2xs">
            <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-600 uppercase font-bold text-[10px] tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="py-3 px-5">Nama Lengkap & Email</th>
                        <th class="py-3 px-4">Asal Kampus / Instansi</th>
                        <th class="py-3 px-4">Status / Role</th>
                        <th class="py-3 px-4 text-center">Hak Merchandise</th>
                        <th class="py-3 px-4 text-center">Status Verifikasi</th>
                        <th class="py-3 px-4">Kode Tiket / Barcode</th>
                        <th class="py-3 px-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($participants as $p)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-3 px-5">
                                <div class="font-bold text-slate-900 text-sm uppercase">{{ $p->name }}</div>
                                <div class="text-[11px] text-slate-400 mt-0.5">{{ $p->email ?? 'Tanpa Email' }}</div>
                            </td>

                            <td class="py-3 px-4 font-semibold text-slate-800 uppercase">
                                {{ $p->campus ?? $p->getCustomValue('campus', 'MNC UNIVERSITY') }}
                                @if(!empty($p->breakout_room) || !empty($p->article_number))
                                    <div class="mt-1 flex flex-wrap gap-1 normal-case font-medium">
                                        @if(!empty($p->breakout_room))
                                            <span class="px-1.5 py-0.5 rounded bg-indigo-50 text-indigo-800 border border-indigo-200 text-[10px]">
                                                Room: <strong>{{ $p->breakout_room }}</strong>
                                            </span>
                                        @endif
                                        @if(!empty($p->article_number))
                                            <span class="px-1.5 py-0.5 rounded bg-amber-50 text-amber-900 border border-amber-200 text-[10px]">
                                                Artikel: <strong>#{{ $p->article_number }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                @endif
                            </td>

                            <td class="py-3 px-4 space-y-1">
                                <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-slate-100 text-slate-800 border border-slate-200">
                                    {{ $p->formatted_role }}
                                </span>
                                @if(($p->attendance_mode ?? 'offline') === 'online')
                                    <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <i class="fa-solid fa-laptop mr-0.5"></i> ONLINE
                                    </span>
                                @else
                                    <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-blue-50 text-[#0f2b5c] border border-blue-200">
                                        <i class="fa-solid fa-building-user mr-0.5"></i> OFFLINE
                                    </span>
                                @endif
                            </td>

                            <!-- Merchandise Status -->
                            <td class="py-3 px-4 text-center">
                                @if($p->merchandise_eligible)
                                    <form action="{{ route('admin.participants.toggle-merchandise', $p) }}" method="POST">
                                        @csrf
                                        @if($p->merchandise_claimed)
                                            <button type="submit" title="Klik untuk membatalkan klaim" class="px-2.5 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-300 hover:bg-emerald-200 transition">
                                                <i class="fa-solid fa-check mr-1"></i> Sudah Diambil ({{ $p->merchandise_claimed_at ? $p->merchandise_claimed_at->format('H:i') : '' }})
                                            </button>
                                        @else
                                            <button type="submit" title="Klik untuk tandai sudah diambil" class="px-2.5 py-0.5 rounded text-[10px] font-bold bg-amber-100 hover:bg-amber-200 text-amber-900 border border-amber-300 transition">
                                                🎁 Dapat (Belum Diambil)
                                            </button>
                                        @endif
                                    </form>
                                @else
                                    <form action="{{ route('admin.participants.toggle-merchandise-eligible', $p) }}" method="POST">
                                        @csrf
                                        <button type="submit" title="Klik untuk beri hak merchandise" class="text-[11px] text-slate-400 hover:text-slate-700">
                                            - Tidak -
                                        </button>
                                    </form>
                                @endif
                            </td>

                            <!-- Selesai Check-in Status -->
                            <td class="py-3 px-4 text-center">
                                <form action="{{ route('admin.participants.toggle-venue', $p) }}" method="POST">
                                    @csrf
                                    @if($p->isCompleted())
                                        <button type="submit" title="Klik untuk membatalkan status selesai" class="px-2.5 py-0.5 rounded text-[11px] font-bold bg-emerald-700 hover:bg-emerald-800 text-white transition">
                                            SELESAI ({{ $p->venue_checked_in_at ? $p->venue_checked_in_at->format('H:i') : '' }})
                                        </button>
                                    @elseif($p->isAttended() && ($p->attendance_mode ?? 'offline') === 'online')
                                        <span class="inline-block px-2.5 py-0.5 rounded text-[11px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-300">
                                            <i class="fa-solid fa-laptop mr-1"></i> HADIR ONLINE ({{ $p->attended_at ? $p->attended_at->format('H:i') : '' }})
                                        </span>
                                    @else
                                        <button type="submit" title="Klik untuk tandai selesai" class="px-2.5 py-0.5 rounded text-[11px] font-medium bg-slate-100 hover:bg-slate-200 text-slate-600 border border-slate-300 transition">
                                            Belum Selesai
                                        </button>
                                    @endif
                                </form>
                            </td>

                            <!-- Code -->
                            <td class="py-3 px-4 font-mono">
                                <div class="font-bold text-blue-900 text-xs">{{ $p->ticket_code }}</div>
                                <div class="text-[11px] text-slate-500">Barcode: {{ $p->barcode_number }}</div>
                            </td>

                            <!-- Action -->
                            <td class="py-3 px-5 text-right whitespace-nowrap">
                                <div class="flex items-center justify-end space-x-1.5">
                                    <a href="{{ route('panitia.print-label', ['ticket_code' => $p->ticket_code]) }}" target="_blank" title="Cetak Stiker 80x40mm" class="px-2.5 py-1 rounded bg-slate-100 hover:bg-slate-200 text-slate-800 font-semibold text-xs transition border border-slate-200">
                                        <i class="fa-solid fa-print mr-1"></i> Stiker 80x40
                                    </a>

                                    <!-- Push Barcode Trigger -->
                                    <button type="button" onclick="openResendModal({{ json_encode([
                                        'id' => $p->id,
                                        'name' => $p->name,
                                        'email' => $p->email ?? '',
                                        'ticket_code' => $p->ticket_code,
                                        'resend_url' => route('admin.participants.resend-ticket', $p),
                                    ]) }})" title="Kirim Barcode ke Gmail Tamu" class="px-2.5 py-1 rounded bg-blue-50 hover:bg-blue-100 text-[#0f2b5c] font-semibold text-xs transition border border-blue-200 cursor-pointer">
                                        <i class="fa-solid fa-paper-plane mr-1 text-blue-600"></i> Push Barcode
                                    </button>

                                    <!-- Edit Modal Trigger -->
                                    <button type="button" onclick="openEditModal({{ json_encode([
                                        'id' => $p->id,
                                        'name' => $p->name,
                                        'email' => $p->email ?? '',
                                        'campus' => $p->campus ?? $p->getCustomValue('campus', ''),
                                        'role' => $p->role,
                                        'status_venue' => $p->status_venue,
                                        'merchandise_eligible' => (bool)$p->merchandise_eligible,
                                        'merchandise_claimed' => (bool)$p->merchandise_claimed,
                                        'update_url' => route('admin.participants.update', $p),
                                    ]) }})" title="Edit Peserta" class="px-2.5 py-1 rounded bg-slate-100 hover:bg-slate-200 text-slate-800 font-semibold text-xs transition border border-slate-200 cursor-pointer">
                                        <i class="fa-solid fa-pen-to-square mr-1 text-blue-600"></i> Edit
                                    </button>

                                    <!-- Delete Modal Trigger -->
                                    <button type="button" onclick="openDeleteModal('{{ addslashes($p->name) }}', '{{ route('admin.participants.destroy', $p) }}')" title="Hapus Peserta" class="p-1.5 rounded text-slate-400 hover:text-rose-600 transition cursor-pointer">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-slate-400">
                                Tidak ada data yang sesuai.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($participants->hasPages())
            <div class="p-3 border-t border-slate-200">
                {{ $participants->links() }}
            </div>
        @endif
    </div>

</div>

<!-- Upload Excel Modal -->
<div id="uploadExcelModal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-slate-900/50 flex items-center justify-center p-4">
    <div class="bg-white rounded-xl max-w-md w-full p-4 sm:p-6 shadow-xl border border-slate-200 max-h-[90vh] overflow-y-auto">
        <div class="flex justify-between items-center mb-3">
            <h3 class="text-base font-bold text-slate-900">Upload Data Tamu (Excel / CSV)</h3>
            <button type="button" onclick="document.getElementById('uploadExcelModal').classList.add('hidden')" class="text-slate-400 hover:text-slate-600">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <p class="text-xs text-slate-600 mb-4 leading-relaxed">
            Upload file <strong>.xlsx</strong> atau <strong>.csv</strong> data tamu. Sistem akan otomatis mencocokkan nama/email: jika sudah terdaftar, status role & merchandise diperbarui; jika belum, tamu akan didaftarkan otomatis.
        </p>

        <!-- Template Link -->
        <div class="mb-4 p-3 bg-slate-50 border border-slate-200 rounded-lg flex items-center justify-between text-xs">
            <span class="text-slate-600">Belum punya format kolom?</span>
            <a href="{{ route('admin.events.participants.template-excel', $event) }}" class="font-bold text-blue-700 hover:underline">
                Download Template Excel
            </a>
        </div>

        <form action="{{ route('admin.events.participants.upload-excel', $event) }}" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs">
            @csrf
            <div>
                <label class="block font-bold text-slate-700 mb-1.5">Pilih File (.xlsx atau .csv)</label>
                <input type="file" name="file" required accept=".xlsx,.xls,.csv" class="w-full border border-slate-300 rounded-lg p-2 text-xs">
                <div class="text-[11px] text-slate-500 mt-1.5 space-y-0.5">
                    <div>&bull; Kolom didukung: <strong>Nama Lengkap, Asal Kampus, Status / Role, Merchandise (Ya/Tidak), Email (Boleh Kosong)</strong></div>
                    <div>&bull; <em>Catatan:</em> Email bersifat opsional. Jika data tamu tidak ada email, sistem otomatis mencocokkan data berdasarkan <strong>Nama Lengkap</strong>.</div>
                </div>
            </div>

            <div class="pt-3 flex justify-end space-x-2">
                <button type="button" onclick="document.getElementById('uploadExcelModal').classList.add('hidden')" class="px-3.5 py-2 rounded-lg bg-slate-100 text-slate-700 font-semibold">
                    Batal
                </button>
                <button type="submit" class="px-4 py-2 rounded-lg bg-[#0f2b5c] text-white font-bold hover:bg-[#1b4d89]">
                    Upload & Proses Data
                </button>
            </div>
        </form>
    </div>
</div>

<!-- 1. Modal Tambah Tamu / Peserta (Create Modal) -->
<div id="createParticipantModal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-slate-900/50 flex items-center justify-center p-4">
    <div class="bg-white rounded-xl max-w-lg w-full p-4 sm:p-6 shadow-xl border border-slate-200 max-h-[90vh] overflow-y-auto">
        <div class="flex justify-between items-center mb-4 pb-2 border-b border-slate-100">
            <div>
                <h3 class="text-base font-bold text-slate-900">Tambah Tamu / Peserta Baru</h3>
                <p class="text-xs text-slate-500">Daftarkan tamu manual ke dalam sistem SNMIP 2026.</p>
            </div>
            <button type="button" onclick="closeCreateModal()" class="text-slate-400 hover:text-slate-600">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <form action="{{ route('admin.events.participants.store', $event) }}" method="POST" class="space-y-3.5 text-xs">
            @csrf

            <div>
                <label class="block font-bold text-slate-700 mb-1">Nama Lengkap <span class="text-rose-500">*</span></label>
                <input type="text" name="name" required placeholder="Contoh: Prof. Dr. Ir. Budi Santoso"
                    class="w-full px-3 py-2 rounded-lg border border-slate-300 focus:outline-none focus:border-[#0f2b5c] font-medium">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Email <span class="text-slate-400 font-normal">(Boleh Kosong)</span></label>
                    <input type="email" name="email" placeholder="budi@univ.ac.id"
                        class="w-full px-3 py-2 rounded-lg border border-slate-300 focus:outline-none focus:border-[#0f2b5c]">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Asal Kampus / Instansi</label>
                    <input type="text" name="campus" value="MNC UNIVERSITY" placeholder="Nama Kampus / Lembaga"
                        class="w-full px-3 py-2 rounded-lg border border-slate-300 focus:outline-none focus:border-[#0f2b5c]">
                </div>
            </div>

            <div>
                <label class="block font-bold text-slate-700 mb-1">Status / Role <span class="text-rose-500">*</span></label>
                <select name="role" required class="w-full px-3 py-2 rounded-lg border border-slate-300 bg-white font-medium focus:outline-none focus:border-[#0f2b5c]">
                    <option value="Undangan / VIP">Undangan / VIP</option>
                    <option value="Narasumber">Narasumber</option>
                    <option value="Panitia">Panitia</option>
                    <option value="Peserta" selected>Peserta</option>
                </select>
            </div>

            <!-- Merchandise Option -->
            <div class="p-3 bg-amber-50/60 border border-amber-200 rounded-lg">
                <label class="flex items-center cursor-pointer select-none">
                    <input type="checkbox" name="merchandise_eligible" value="1" class="w-4 h-4 rounded text-amber-600 focus:ring-amber-500 border-slate-300">
                    <span class="ml-2 font-bold text-slate-800 text-xs">🎁 Berhak Mendapatkan Merchandise Souvenir</span>
                </label>
                <p class="text-[11px] text-slate-500 mt-1 ml-6">
                    Centang jika tamu ini berhak menerima paket merchandise saat hadir di lokasi.
                </p>
            </div>

            <div class="pt-3 border-t border-slate-100 flex justify-end space-x-2">
                <button type="button" onclick="closeCreateModal()" class="px-4 py-2 rounded-lg bg-slate-100 text-slate-700 font-semibold hover:bg-slate-200 transition">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 rounded-lg bg-[#0f2b5c] hover:bg-[#1b4d89] text-white font-bold transition">
                    Simpan Tamu
                </button>
            </div>
        </form>
    </div>
</div>

<!-- 2. Modal Edit Tamu / Peserta (Edit Modal) -->
<div id="editParticipantModal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-slate-900/50 flex items-center justify-center p-4">
    <div class="bg-white rounded-xl max-w-lg w-full p-4 sm:p-6 shadow-xl border border-slate-200 max-h-[90vh] overflow-y-auto">
        <div class="flex justify-between items-center mb-4 pb-2 border-b border-slate-100">
            <div>
                <h3 class="text-base font-bold text-slate-900">Edit Data Tamu / Peserta</h3>
                <p class="text-xs text-slate-500">Perbarui identitas, status kehadiran, atau hak souvenir.</p>
            </div>
            <button type="button" onclick="closeEditModal()" class="text-slate-400 hover:text-slate-600">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <form id="editParticipantForm" action="" method="POST" class="space-y-3.5 text-xs">
            @csrf
            @method('PUT')

            <div>
                <label class="block font-bold text-slate-700 mb-1">Nama Lengkap <span class="text-rose-500">*</span></label>
                <input type="text" id="editName" name="name" required class="w-full px-3 py-2 rounded-lg border border-slate-300 focus:outline-none focus:border-[#0f2b5c] font-medium">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Email <span class="text-slate-400 font-normal">(Boleh Kosong)</span></label>
                    <input type="email" id="editEmail" name="email" class="w-full px-3 py-2 rounded-lg border border-slate-300 focus:outline-none focus:border-[#0f2b5c]">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Asal Kampus / Instansi</label>
                    <input type="text" id="editCampus" name="campus" class="w-full px-3 py-2 rounded-lg border border-slate-300 focus:outline-none focus:border-[#0f2b5c]">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Status / Role <span class="text-rose-500">*</span></label>
                    <select id="editRole" name="role" required class="w-full px-3 py-2 rounded-lg border border-slate-300 bg-white font-medium focus:outline-none focus:border-[#0f2b5c]">
                        <option value="Undangan / VIP">Undangan / VIP</option>
                        <option value="Narasumber">Narasumber</option>
                        <option value="Panitia">Panitia</option>
                        <option value="Peserta">Peserta</option>
                    </select>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Status Kehadiran di Lokasi</label>
                    <select id="editStatusVenue" name="status_venue" class="w-full px-3 py-2 rounded-lg border border-slate-300 bg-white font-medium focus:outline-none focus:border-[#0f2b5c]">
                        <option value="unattended">Belum Hadir</option>
                        <option value="selesai">Selesai (Sudah Hadir / Check-In)</option>
                    </select>
                </div>
            </div>

            <!-- Merchandise Controls -->
            <div class="p-3 bg-amber-50/70 border border-amber-200 rounded-lg space-y-2">
                <label class="flex items-center cursor-pointer select-none">
                    <input type="checkbox" id="editMerchEligible" name="merchandise_eligible" value="1" onchange="toggleEditMerchClaimedState()" class="w-4 h-4 rounded text-amber-600 focus:ring-amber-500 border-slate-300">
                    <span class="ml-2 font-bold text-slate-800 text-xs">🎁 Berhak Mendapatkan Merchandise</span>
                </label>

                <div id="editMerchClaimedWrapper" class="pl-6 pt-1">
                    <label class="flex items-center cursor-pointer select-none">
                        <input type="checkbox" id="editMerchClaimed" name="merchandise_claimed" value="1" class="w-4 h-4 rounded text-emerald-600 focus:ring-emerald-500 border-slate-300">
                        <span class="ml-2 font-semibold text-emerald-800 text-xs">Tandai Sudah Diambil (Terceklis)</span>
                    </label>
                </div>
            </div>

            <div class="pt-3 border-t border-slate-100 flex justify-end space-x-2">
                <button type="button" onclick="closeEditModal()" class="px-4 py-2 rounded-lg bg-slate-100 text-slate-700 font-semibold hover:bg-slate-200 transition">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 rounded-lg bg-[#0f2b5c] hover:bg-[#1b4d89] text-white font-bold transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- 3. Modal Konfirmasi Hapus (Delete Modal) -->
<div id="deleteConfirmModal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-slate-900/50 flex items-center justify-center p-4">
    <div class="bg-white rounded-xl max-w-sm w-full p-4 sm:p-6 shadow-xl border border-slate-200 text-center max-h-[90vh] overflow-y-auto">
        <div class="w-12 h-12 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center mx-auto mb-3 text-xl">
            <i class="fa-solid fa-trash-can"></i>
        </div>
        <h3 class="text-base font-bold text-slate-900">Hapus Data Tamu / Peserta?</h3>
        <p class="text-xs text-slate-600 mt-1 leading-relaxed">
            Apakah Anda yakin ingin menghapus peserta <strong id="deleteParticipantName" class="text-slate-900"></strong> dari kegiatan ini? Tindakan ini tidak dapat dibatalkan.
        </p>

        <form id="deleteParticipantForm" action="" method="POST" class="mt-5 flex justify-center space-x-2.5">
            @csrf
            @method('DELETE')
            <button type="button" onclick="closeDeleteModal()" class="px-4 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs transition">
                Batal
            </button>
            <button type="submit" class="px-4 py-2 rounded-lg bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs transition">
                Ya, Hapus Data
            </button>
        </form>
    </div>
</div>

<!-- 4. Modal Push Barcode E-Tiket ke Gmail (Resend Ticket Modal) -->
<div id="resendTicketModal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-slate-900/50 flex items-center justify-center p-4">
    <div class="bg-white rounded-xl max-w-md w-full p-4 sm:p-6 shadow-xl border border-slate-200 max-h-[90vh] overflow-y-auto">
        <div class="flex justify-between items-center mb-4 pb-2 border-b border-slate-100">
            <div>
                <h3 class="text-base font-bold text-slate-900 flex items-center">
                    <i class="fa-solid fa-paper-plane text-blue-600 mr-2"></i> Push Barcode E-Tiket
                </h3>
                <p class="text-xs text-slate-500">Kirim ulang barcode tiket ke Gmail tamu secara langsung.</p>
            </div>
            <button type="button" onclick="closeResendModal()" class="text-slate-400 hover:text-slate-600">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <form id="resendTicketForm" action="" method="POST" onsubmit="handleResendSubmit()" class="space-y-3.5 text-xs">
            @csrf

            <!-- Guest Info Box -->
            <div class="p-3 bg-slate-50 border border-slate-200 rounded-lg space-y-1">
                <div class="flex justify-between">
                    <span class="text-slate-500">Nama Tamu:</span>
                    <strong id="resendGuestName" class="text-slate-900 uppercase"></strong>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">Kode Tiket:</span>
                    <span id="resendTicketCode" class="font-mono font-bold text-blue-700"></span>
                </div>
            </div>

            <div>
                <label class="block font-bold text-slate-700 mb-1">
                    Alamat Email Penerima <span class="text-rose-500">*</span>
                </label>
                <input type="email" id="resendEmailInput" name="email" required placeholder="Masukkan alamat Gmail tamu..."
                    class="w-full px-3 py-2 rounded-lg border border-slate-300 focus:outline-none focus:border-[#0f2b5c] font-medium">
                <div class="text-[11px] text-slate-400 mt-1">
                    Jika tamu salah ketik email sebelumnya, Anda dapat langsung mengoreksinya di sini.
                </div>
            </div>

            <!-- Animated Loading Progress Bar (Shown During SMTP Send) -->
            <div id="resendLoadingBar" class="hidden space-y-2 p-3 rounded-lg bg-emerald-50 border border-emerald-200">
                <div class="flex items-center justify-between text-[11px] font-bold text-emerald-800">
                    <span><i class="fa-solid fa-spinner fa-spin mr-1.5"></i> Mengirim E-Tiket & Barcode via Gmail SMTP...</span>
                    <span class="animate-pulse">Mohon Tunggu</span>
                </div>
                <div class="w-full bg-emerald-200 rounded-full h-1.5 overflow-hidden">
                    <div class="bg-emerald-600 h-1.5 rounded-full animate-[pulse_1s_ease-in-out_infinite] w-full"></div>
                </div>
            </div>

            <div class="p-2.5 rounded bg-blue-50 border border-blue-200 text-[11px] text-blue-900 leading-relaxed">
                <i class="fa-solid fa-circle-info mr-1 text-blue-600"></i>
                E-tiket resmi berisikan <strong>Barcode & QR Code</strong> serta jadwal acara SNMIP 2026 akan langsung dikirimkan ke inbox Gmail tersebut.
            </div>

            <div class="pt-3 border-t border-slate-100 flex justify-end space-x-2">
                <button type="button" id="resendCancelBtn" onclick="closeResendModal()" class="px-4 py-2 rounded-lg bg-slate-100 text-slate-700 font-semibold hover:bg-slate-200 transition">
                    Batal
                </button>
                <button type="submit" id="resendSubmitBtn" class="px-4 py-2 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white font-bold transition flex items-center shadow-xs cursor-pointer">
                    <i class="fa-solid fa-paper-plane mr-1.5"></i> Kirim Barcode Sekarang
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function openResendModal(p) {
        document.getElementById('resendTicketForm').action = p.resend_url;
        document.getElementById('resendGuestName').textContent = p.name;
        document.getElementById('resendTicketCode').textContent = p.ticket_code;
        document.getElementById('resendEmailInput').value = p.email || '';
        document.getElementById('resendLoadingBar').classList.add('hidden');
        const btn = document.getElementById('resendSubmitBtn');
        btn.disabled = false;
        btn.innerHTML = '<i class="fa-solid fa-paper-plane mr-1.5"></i> Kirim Barcode Sekarang';
        document.getElementById('resendTicketModal').classList.remove('hidden');
    }

    function handleResendSubmit() {
        document.getElementById('resendLoadingBar').classList.remove('hidden');
        const btn = document.getElementById('resendSubmitBtn');
        btn.disabled = true;
        btn.classList.add('opacity-75', 'cursor-not-allowed');
        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-1.5"></i> Mengirim...';
    }

    function closeResendModal() {
        document.getElementById('resendTicketModal').classList.add('hidden');
    }
    function openCreateModal() {
        document.getElementById('createParticipantModal').classList.remove('hidden');
    }
    function closeCreateModal() {
        document.getElementById('createParticipantModal').classList.add('hidden');
    }

    function openEditModal(p) {
        document.getElementById('editParticipantForm').action = p.update_url;
        document.getElementById('editName').value = p.name || '';
        document.getElementById('editEmail').value = p.email || '';
        document.getElementById('editCampus').value = p.campus || '';
        document.getElementById('editRole').value = p.role || 'Peserta';
        document.getElementById('editStatusVenue').value = p.status_venue || 'unattended';
        
        const merchEligible = document.getElementById('editMerchEligible');
        merchEligible.checked = p.merchandise_eligible;

        const merchClaimed = document.getElementById('editMerchClaimed');
        merchClaimed.checked = p.merchandise_claimed;

        toggleEditMerchClaimedState();
        document.getElementById('editParticipantModal').classList.remove('hidden');
    }

    function closeEditModal() {
        document.getElementById('editParticipantModal').classList.add('hidden');
    }

    function toggleEditMerchClaimedState() {
        const eligible = document.getElementById('editMerchEligible').checked;
        const wrapper = document.getElementById('editMerchClaimedWrapper');
        if (eligible) {
            wrapper.classList.remove('hidden');
        } else {
            wrapper.classList.add('hidden');
            document.getElementById('editMerchClaimed').checked = false;
        }
    }

    function openDeleteModal(name, deleteUrl) {
        document.getElementById('deleteParticipantName').textContent = name;
        document.getElementById('deleteParticipantForm').action = deleteUrl;
        document.getElementById('deleteConfirmModal').classList.remove('hidden');
    }

    function closeDeleteModal() {
        document.getElementById('deleteConfirmModal').classList.add('hidden');
    }
</script>
@endpush
@endsection
