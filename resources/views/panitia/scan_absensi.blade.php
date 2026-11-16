@extends('layouts.app')

@section('title', 'Gate 2: Absensi Barcode Ruangan Venue')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 py-8">

    <!-- Top Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between pb-6 border-b border-slate-200 mb-6 gap-4">
        <div>
            <div class="inline-flex items-center px-2.5 py-1 rounded-md text-[11px] font-bold uppercase tracking-wider bg-emerald-100 text-emerald-800 border border-emerald-200 mb-2">
                <i class="fa-solid fa-barcode mr-1.5"></i> Meja Panitia - Gate 2
            </div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Scan Barcode Kotak untuk Absensi Kehadiran Sesi</h1>
            <p class="text-xs text-slate-500 mt-1">Scan barcode kotak (QR code) yang tercetak pada badge peserta untuk mencatat kehadiran resmi di dalam ruangan.</p>
        </div>

        <!-- Event Filter Selector -->
        <div class="flex items-center space-x-3 bg-white p-2 rounded-2xl border border-slate-200 shadow-xs">
            <span class="text-xs font-bold text-slate-600 pl-2 shrink-0">Kegiatan:</span>
            <select id="eventSelector" class="text-xs font-semibold text-slate-800 bg-slate-50 border border-slate-300 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                <option value="">-- Semua Kegiatan Aktif --</option>
                @foreach($events as $ev)
                    <option value="{{ $ev->id }}" {{ $selectedEventId == $ev->id ? 'selected' : '' }}>{{ $ev->title }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <!-- Scanner Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        <!-- Left Column: Barcode Inputs (7 cols) -->
        <div class="lg:col-span-7 space-y-6">

            <!-- Hardware Barcode Gun Input -->
            <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-sm font-bold text-slate-900 flex items-center">
                        <i class="fa-solid fa-barcode text-emerald-600 mr-2 text-base"></i>
                        Scanner Gun Barcode (Gate 2)
                    </h2>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                        <i class="fa-solid fa-circle text-[7px] mr-1 text-emerald-500 animate-pulse"></i> Auto-Focus Siap
                    </span>
                </div>

                <p class="text-xs text-slate-500 mb-3">
                    Arahkan scanner gun ke barcode kotak pada badge stiker peserta:
                </p>

                <form id="barcodeForm" onsubmit="handleBarcodeSubmit(event)">
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <i class="fa-solid fa-barcode"></i>
                        </div>
                        <input type="text" id="barcodeInput" autofocus autocomplete="off" placeholder="Scan Barcode badge disini..."
                            class="w-full pl-10 pr-24 py-3 rounded-2xl border-2 border-emerald-400 focus:border-emerald-600 focus:ring-4 focus:ring-emerald-100 text-sm font-mono font-bold focus:outline-none transition shadow-inner">
                        <button type="submit" class="absolute right-2 top-2 bottom-2 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs transition">
                            Proses
                        </button>
                    </div>
                </form>

                <div class="mt-3 text-right">
                    <button type="button" onclick="document.getElementById('barcodeInput').focus()" class="text-xs text-emerald-600 hover:underline font-medium">
                        <i class="fa-solid fa-keyboard mr-1"></i> Fokuskan Input Barcode
                    </button>
                </div>
            </div>

            <!-- Camera Barcode Scanner -->
            <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-sm font-bold text-slate-900 flex items-center">
                        <i class="fa-solid fa-camera text-indigo-600 mr-2 text-base"></i>
                        Kamera Barcode / QR
                    </h2>
                    <div class="flex space-x-2">
                        <button id="startCamBtn" onclick="startCameraScanner()" class="px-3 py-1.5 rounded-xl bg-indigo-50 hover:bg-indigo-100 text-indigo-700 font-semibold text-xs transition border border-indigo-200">
                            <i class="fa-solid fa-play mr-1"></i> Nyalakan Kamera
                        </button>
                        <button id="stopCamBtn" onclick="stopCameraScanner()" class="hidden px-3 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 font-semibold text-xs transition border border-rose-200">
                            <i class="fa-solid fa-stop mr-1"></i> Matikan
                        </button>
                    </div>
                </div>

                <div id="readerWrapper" class="relative bg-slate-900 rounded-2xl overflow-hidden min-h-[240px] flex items-center justify-center text-slate-400 text-xs">
                    <div id="reader" class="w-full"></div>
                    <div id="camPlaceholder" class="p-6 text-center">
                        <i class="fa-solid fa-video-slash text-3xl mb-2 text-slate-500 block"></i>
                        Kamera dalam keadaan mati.
                    </div>
                </div>
            </div>

        </div>

        <!-- Right Column: Live Attendance Result & Counter (5 cols) -->
        <div class="lg:col-span-5 space-y-6">

            <!-- Attendance Result Card -->
            <div id="resultCard" class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm min-h-[300px] flex flex-col justify-center text-center transition">
                <div id="idleState" class="py-8">
                    <div class="w-16 h-16 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3 text-2xl">
                        <i class="fa-solid fa-barcode"></i>
                    </div>
                    <h3 class="font-bold text-base text-slate-800">Menunggu Scan Barcode</h3>
                    <p class="text-xs text-slate-400 mt-1 max-w-xs mx-auto">
                        Scan barcode pada badge fisik peserta untuk mencatat absensi masuk ruangan.
                    </p>
                </div>

                <div id="scanningState" class="hidden py-8">
                    <div class="w-12 h-12 border-4 border-emerald-600 border-t-transparent rounded-full animate-spin mx-auto mb-3"></div>
                    <p class="text-xs font-bold text-slate-700">Mencatat absensi ke sistem...</p>
                </div>

                <div id="activeResultState" class="hidden text-left space-y-4">
                    <!-- Status Header Banner -->
                    <div id="resultBanner" class="p-4 rounded-2xl flex items-center space-x-3">
                        <div id="resultIcon" class="w-10 h-10 rounded-xl flex items-center justify-center text-lg shrink-0"></div>
                        <div>
                            <h4 id="resultTitle" class="text-sm font-extrabold"></h4>
                            <p id="resultSubtitle" class="text-xs font-medium"></p>
                        </div>
                    </div>

                    <!-- Participant Card Info -->
                    <div class="bg-slate-50 p-4 rounded-2xl border border-slate-200 space-y-2 text-xs">
                        <div class="flex justify-between">
                            <span class="text-slate-500">Nama Peserta:</span>
                            <span id="resName" class="font-bold text-slate-900 text-right"></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-500">Kode Tiket:</span>
                            <span id="resTicketCode" class="font-mono font-bold text-slate-900 text-right"></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-500">Barcode:</span>
                            <span id="resBarcode" class="font-mono font-bold text-emerald-700 text-right"></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-500">Waktu Absensi:</span>
                            <span id="resTime" class="font-semibold text-slate-800 text-right"></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Attendance History -->
            <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-sm">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-3 flex items-center justify-between">
                    <span>Daftar Hadir Terakhir</span>
                    <span id="historyCount" class="text-[10px] bg-emerald-100 text-emerald-800 font-bold px-2 py-0.5 rounded-full">0 Hadir</span>
                </h3>
                <div id="historyList" class="space-y-2 max-h-56 overflow-y-auto text-xs divide-y divide-slate-100">
                    <p class="text-slate-400 text-center py-4 text-xs italic">Belum ada absensi pada sesi ini.</p>
                </div>
            </div>

        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
    let html5QrScanner = null;
    let isProcessing = false;
    const historyList = [];

    document.addEventListener('DOMContentLoaded', () => {
        const input = document.getElementById('barcodeInput');
        if (input) input.focus();

        document.addEventListener('click', (e) => {
            if (!['INPUT', 'SELECT', 'BUTTON', 'A', 'TEXTAREA'].includes(e.target.tagName)) {
                input.focus();
            }
        });
    });

    function handleBarcodeSubmit(e) {
        e.preventDefault();
        const input = document.getElementById('barcodeInput');
        const code = input.value.trim();
        if (code) {
            processAbsensi(code);
            input.value = '';
        }
    }

    async function processAbsensi(barcode) {
        if (isProcessing) return;
        isProcessing = true;

        showState('scanning');

        const eventId = document.getElementById('eventSelector').value;
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        try {
            const response = await fetch("{{ route('api.scan-absensi') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json",
                    "X-CSRF-TOKEN": csrfToken
                },
                body: JSON.stringify({
                    barcode: barcode,
                    event_id: eventId
                })
            });

            const data = await response.json();

            if (response.ok && data.status === 'success') {
                playScanBeep(true);
                showResultSuccess(data);
                addAttendanceLog(data.participant, 'success', data.attended_at);
            } else if (data.status === 'already_attended') {
                playScanBeep(false);
                showResultWarning(data);
            } else if (data.status === 'not_checked_in') {
                playScanBeep(false);
                showResultGate1Block(data);
            } else {
                playScanBeep(false);
                showResultError(data.message || 'Barcode tidak dikenali!');
            }
        } catch (err) {
            console.error('Absensi processing error', err);
            playScanBeep(false);
            showResultError('Gagal menghubungi server.');
        } finally {
            isProcessing = false;
            setTimeout(() => {
                const input = document.getElementById('barcodeInput');
                if (input) input.focus();
            }, 300);
        }
    }

    function showState(state) {
        document.getElementById('idleState').classList.toggle('hidden', state !== 'idle');
        document.getElementById('scanningState').classList.toggle('hidden', state !== 'scanning');
        document.getElementById('activeResultState').classList.toggle('hidden', state !== 'result');
    }

    function showResultSuccess(data) {
        showState('result');
        const p = data.participant;

        const banner = document.getElementById('resultBanner');
        banner.className = 'p-4 rounded-2xl flex items-center space-x-3 bg-emerald-50 border border-emerald-200 text-emerald-900';
        
        const icon = document.getElementById('resultIcon');
        icon.className = 'w-10 h-10 rounded-xl flex items-center justify-center text-lg shrink-0 bg-emerald-500 text-white shadow-xs';
        icon.innerHTML = '<i class="fa-solid fa-check"></i>';

        document.getElementById('resultTitle').textContent = 'ABSENSI BERHASIL DICATAT!';
        document.getElementById('resultSubtitle').textContent = 'Peserta resmi terdata hadir di ruangan.';

        document.getElementById('resName').textContent = p.name;
        document.getElementById('resTicketCode').textContent = p.ticket_code;
        document.getElementById('resBarcode').textContent = p.barcode_number;
        document.getElementById('resTime').textContent = data.attended_at;
    }

    function showResultWarning(data) {
        showState('result');
        const p = data.participant;

        const banner = document.getElementById('resultBanner');
        banner.className = 'p-4 rounded-2xl flex items-center space-x-3 bg-amber-50 border border-amber-200 text-amber-900';
        
        const icon = document.getElementById('resultIcon');
        icon.className = 'w-10 h-10 rounded-xl flex items-center justify-center text-lg shrink-0 bg-amber-500 text-white shadow-xs';
        icon.innerHTML = '<i class="fa-solid fa-clock-rotate-left"></i>';

        document.getElementById('resultTitle').textContent = 'SUDAH ABSEN SEBELUMNYA!';
        document.getElementById('resultSubtitle').textContent = 'Peserta telah tercatat absen pada: ' + (data.attended_at || '-');

        document.getElementById('resName').textContent = p.name;
        document.getElementById('resTicketCode').textContent = p.ticket_code;
        document.getElementById('resBarcode').textContent = p.barcode_number;
        document.getElementById('resTime').textContent = data.attended_at;
    }

    function showResultGate1Block(data) {
        showState('result');
        const p = data.participant;

        const banner = document.getElementById('resultBanner');
        banner.className = 'p-4 rounded-2xl flex items-center space-x-3 bg-rose-50 border border-rose-200 text-rose-900';
        
        const icon = document.getElementById('resultIcon');
        icon.className = 'w-10 h-10 rounded-xl flex items-center justify-center text-lg shrink-0 bg-rose-500 text-white shadow-xs';
        icon.innerHTML = '<i class="fa-solid fa-ban"></i>';

        document.getElementById('resultTitle').textContent = 'BELUM CHECK-IN GATE 1!';
        document.getElementById('resultSubtitle').textContent = 'Harap arahkan peserta ke Meja Gate 1 untuk penukaran tiket.';

        document.getElementById('resName').textContent = p.name;
        document.getElementById('resTicketCode').textContent = p.ticket_code;
        document.getElementById('resBarcode').textContent = p.barcode_number;
        document.getElementById('resTime').textContent = 'Belum Masuk Venue';
    }

    function showResultError(msg) {
        showState('result');

        const banner = document.getElementById('resultBanner');
        banner.className = 'p-4 rounded-2xl flex items-center space-x-3 bg-rose-50 border border-rose-200 text-rose-900';
        
        const icon = document.getElementById('resultIcon');
        icon.className = 'w-10 h-10 rounded-xl flex items-center justify-center text-lg shrink-0 bg-rose-500 text-white shadow-xs';
        icon.innerHTML = '<i class="fa-solid fa-xmark"></i>';

        document.getElementById('resultTitle').textContent = 'GAGAL MENEMUKAN BARCODE';
        document.getElementById('resultSubtitle').textContent = msg;

        document.getElementById('resName').textContent = '-';
        document.getElementById('resTicketCode').textContent = '-';
        document.getElementById('resBarcode').textContent = '-';
        document.getElementById('resTime').textContent = '-';
    }

    function addAttendanceLog(p, type, time) {
        const list = document.getElementById('historyList');
        if (historyList.length === 0) list.innerHTML = '';

        historyList.unshift({ p, time });
        if (historyList.length > 10) historyList.pop();

        document.getElementById('historyCount').textContent = historyList.length + ' Hadir';

        const item = document.createElement('div');
        item.className = 'pt-2 flex items-center justify-between';
        item.innerHTML = `
            <div>
                <p class="font-bold text-slate-800">${p.name}</p>
                <p class="text-[10px] text-slate-400">Barcode: ${p.barcode_number} &bull; ${time || 'Baru Saja'}</p>
            </div>
            <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-emerald-100 text-emerald-800">
                Hadir
            </span>
        `;
        list.prepend(item);
    }

    function startCameraScanner() {
        const placeholder = document.getElementById('camPlaceholder');
        placeholder.classList.add('hidden');
        document.getElementById('startCamBtn').classList.add('hidden');
        document.getElementById('stopCamBtn').classList.remove('hidden');

        html5QrScanner = new Html5Qrcode("reader");
        const config = { fps: 10, qrbox: { width: 280, height: 180 } };

        html5QrScanner.start(
            { facingMode: "environment" },
            config,
            (decodedText) => {
                if (!isProcessing) {
                    processAbsensi(decodedText);
                }
            },
            () => {}
        ).catch(err => {
            console.error("Camera error", err);
            alert("Tidak dapat mengakses kamera: " + err);
            stopCameraScanner();
        });
    }

    function stopCameraScanner() {
        if (html5QrScanner) {
            html5QrScanner.stop().then(() => {
                html5QrScanner.clear();
                document.getElementById('camPlaceholder').classList.remove('hidden');
                document.getElementById('startCamBtn').classList.remove('hidden');
                document.getElementById('stopCamBtn').classList.add('hidden');
            }).catch(e => console.error(e));
        }
    }
</script>
@endpush

