@extends('layouts.app')

@section('title', 'Gate 1: Check-in & Auto-Print Barcode Blueprint')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 py-8">

    <!-- Top Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between pb-6 border-b border-slate-200 mb-6 gap-4">
        <div>
            <div class="inline-flex items-center px-2.5 py-1 rounded-md text-[11px] font-bold uppercase tracking-wider bg-amber-100 text-amber-800 border border-amber-200 mb-2">
                <i class="fa-solid fa-print mr-1.5"></i> Meja Panitia - Gate 1
            </div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Scan QR & Otomatis Cetak Barcode Blueprint</h1>
            <p class="text-xs text-slate-500 mt-1">Scan kode QR e-tiket peserta. Sistem akan mencatat check-in venue dan otomatis mencetak badge barcode fisik.</p>
        </div>

        <!-- Event Filter Selector -->
        <div class="flex items-center space-x-3 bg-white p-2 rounded-2xl border border-slate-200 shadow-xs">
            <span class="text-xs font-bold text-slate-600 pl-2 shrink-0">Kegiatan:</span>
            <select id="eventSelector" class="text-xs font-semibold text-slate-800 bg-slate-50 border border-slate-300 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="">-- Semua Kegiatan Aktif --</option>
                @foreach($events as $ev)
                    <option value="{{ $ev->id }}" {{ $selectedEventId == $ev->id ? 'selected' : '' }}>{{ $ev->title }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <!-- Main Scanner Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        <!-- Left Column: Scanner Tools & Inputs (7 cols) -->
        <div class="lg:col-span-7 space-y-6">

            <!-- Card: Scanner Input Box (Hardware Scanner Gun & Keyboard Wedge) -->
            <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-sm font-bold text-slate-900 flex items-center">
                        <i class="fa-solid fa-barcode text-blue-600 mr-2 text-base"></i>
                        Scanner Gun (USB / Bluetooth)
                    </h2>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                        <i class="fa-solid fa-circle text-[7px] mr-1 text-emerald-500 animate-pulse"></i> Auto-Focus Siap
                    </span>
                </div>

                <p class="text-xs text-slate-500 mb-3">
                    Arahkan scanner barcode/QR gun Anda ke tiket peserta, atau ketik kode tiket secara manual:
                </p>

                <form id="manualScanForm" onsubmit="handleManualSubmit(event)" class="relative">
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <i class="fa-solid fa-qrcode"></i>
                        </div>
                        <input type="text" id="barcodeGunInput" autofocus autocomplete="off" placeholder="Scan QR disini (otomatis enter)..."
                            class="w-full pl-10 pr-24 py-3 rounded-2xl border-2 border-blue-400 focus:border-blue-600 focus:ring-4 focus:ring-blue-100 text-sm font-mono font-bold focus:outline-none transition shadow-inner">
                        <button type="submit" class="absolute right-2 top-2 bottom-2 px-4 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs transition">
                            Submit
                        </button>
                    </div>
                </form>

                <!-- Auto-Print Toggle Options -->
                <div class="mt-4 pt-4 border-t border-slate-100 flex items-center justify-between">
                    <label class="flex items-center cursor-pointer select-none">
                        <input type="checkbox" id="autoPrintToggle" checked class="w-4 h-4 rounded text-blue-600 focus:ring-blue-500 border-slate-300">
                        <span class="ml-2.5 text-xs font-bold text-slate-800">
                            <i class="fa-solid fa-print text-amber-600 mr-1"></i> Otomatis Print ke Printer Blueprint
                        </span>
                    </label>

                    <button type="button" onclick="document.getElementById('barcodeGunInput').focus()" class="text-xs text-blue-600 hover:underline font-medium">
                        <i class="fa-solid fa-keyboard mr-1"></i> Fokuskan Input
                    </button>
                </div>
            </div>

            <!-- Card: Camera QR Scanner -->
            <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-sm font-bold text-slate-900 flex items-center">
                        <i class="fa-solid fa-camera text-indigo-600 mr-2 text-base"></i>
                        Kamera Web / Smartphone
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

                <div id="readerWrapper" class="relative bg-slate-900 rounded-2xl overflow-hidden min-h-[260px] flex items-center justify-center text-slate-400 text-xs">
                    <div id="reader" class="w-full"></div>
                    <div id="camPlaceholder" class="p-6 text-center">
                        <i class="fa-solid fa-video-slash text-3xl mb-2 text-slate-500 block"></i>
                        Kamera dalam keadaan mati. Klik <strong>Nyalakan Kamera</strong> jika menggunakan webcam atau HP.
                    </div>
                </div>
            </div>

        </div>

        <!-- Right Column: Live Scan Result & Reprint (5 cols) -->
        <div class="lg:col-span-5 space-y-6">

            <!-- Result Card -->
            <div id="resultCard" class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm min-h-[340px] flex flex-col justify-center text-center transition">
                <div id="idleState" class="py-8">
                    <div class="w-16 h-16 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3 text-2xl">
                        <i class="fa-solid fa-qrcode"></i>
                    </div>
                    <h3 class="font-bold text-base text-slate-800">Menunggu Scan Peserta</h3>
                    <p class="text-xs text-slate-400 mt-1 max-w-xs mx-auto">
                        Silakan scan kode QR tiket peserta dengan kamera atau barcode gun.
                    </p>
                </div>

                <div id="scanningState" class="hidden py-8">
                    <div class="w-12 h-12 border-4 border-blue-600 border-t-transparent rounded-full animate-spin mx-auto mb-3"></div>
                    <p class="text-xs font-bold text-slate-700">Memverifikasi tiket ke server...</p>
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
                            <span class="text-slate-500">Info / Prodi:</span>
                            <span id="resCustom" class="font-semibold text-slate-800 text-right"></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-500">Kode Tiket:</span>
                            <span id="resTicketCode" class="font-mono font-bold text-slate-900 text-right"></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-500">Nomor Barcode:</span>
                            <span id="resBarcode" class="font-mono font-bold text-indigo-700 text-right"></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-500">Waktu Check-In:</span>
                            <span id="resTime" class="font-semibold text-slate-800 text-right"></span>
                        </div>
                    </div>

                    <!-- Print Action Button -->
                    <div class="pt-2">
                        <button id="reprintBtn" type="button" onclick="triggerPrintNow()" class="w-full py-3 px-4 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs transition flex items-center justify-center shadow-sm">
                            <i class="fa-solid fa-print mr-2 text-sm text-amber-400"></i> Cetak Ulang Badge Blueprint
                        </button>
                    </div>
                </div>
            </div>

            <!-- Recent Scans History -->
            <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-sm">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-3 flex items-center justify-between">
                    <span>Riwayat Scan Terakhir</span>
                    <span id="historyCount" class="text-[10px] bg-slate-100 text-slate-600 px-2 py-0.5 rounded-full">0 Peserta</span>
                </h3>
                <div id="historyList" class="space-y-2 max-h-56 overflow-y-auto text-xs divide-y divide-slate-100">
                    <p class="text-slate-400 text-center py-4 text-xs italic">Belum ada scan sesi ini.</p>
                </div>
            </div>

        </div>

    </div>
</div>

<!-- Hidden Iframe for silent / background thermal printing -->
<iframe id="printIframe" style="position: absolute; width: 0; height: 0; border: 0; visibility: hidden;"></iframe>
@endsection

@push('scripts')
<script>
    let html5QrScanner = null;
    let isProcessing = false;
    let currentPrintUrl = '';
    const scanHistory = [];

    // Auto-focus input on click anywhere or keypress
    document.addEventListener('DOMContentLoaded', () => {
        const input = document.getElementById('barcodeGunInput');
        if (input) input.focus();

        document.addEventListener('click', (e) => {
            // Keep input focused unless user is interacting with another control
            if (!['INPUT', 'SELECT', 'BUTTON', 'A', 'TEXTAREA'].includes(e.target.tagName)) {
                input.focus();
            }
        });
    });

    function handleManualSubmit(e) {
        e.preventDefault();
        const input = document.getElementById('barcodeGunInput');
        const code = input.value.trim();
        if (code) {
            processScan(code);
            input.value = '';
        }
    }

    async function processScan(scannedCode) {
        if (isProcessing) return;
        isProcessing = true;

        showState('scanning');

        const eventId = document.getElementById('eventSelector').value;
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        try {
            const response = await fetch("{{ route('api.scan-venue') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json",
                    "X-CSRF-TOKEN": csrfToken
                },
                body: JSON.stringify({
                    code: scannedCode,
                    event_id: eventId
                })
            });

            const data = await response.json();

            if (response.ok && data.status === 'success') {
                playScanBeep(true);
                showResultSuccess(data);
                addToHistory(data.participant, 'success', data.checked_in_at);

                // Auto-print if enabled
                if (document.getElementById('autoPrintToggle').checked && data.print_url) {
                    executePrint(data.print_url);
                }
            } else if (data.status === 'already_checked_in') {
                playScanBeep(false);
                showResultWarning(data);
                addToHistory(data.participant, 'warning', data.checked_in_at);
            } else {
                playScanBeep(false);
                showResultError(data.message || 'Tiket tidak valid!');
            }
        } catch (err) {
            console.error('Scan processing error', err);
            playScanBeep(false);
            showResultError('Gagal menghubungi server. Periksa koneksi.');
        } finally {
            isProcessing = false;
            // Refocus barcode gun input
            setTimeout(() => {
                const input = document.getElementById('barcodeGunInput');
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
        currentPrintUrl = data.print_url;

        const banner = document.getElementById('resultBanner');
        banner.className = 'p-4 rounded-2xl flex items-center space-x-3 bg-emerald-50 border border-emerald-200 text-emerald-900';
        
        const icon = document.getElementById('resultIcon');
        icon.className = 'w-10 h-10 rounded-xl flex items-center justify-center text-lg shrink-0 bg-emerald-500 text-white shadow-xs';
        icon.innerHTML = '<i class="fa-solid fa-check"></i>';

        document.getElementById('resultTitle').textContent = 'CHECK-IN BERHASIL!';
        document.getElementById('resultSubtitle').textContent = document.getElementById('autoPrintToggle').checked 
            ? 'Tiket valid. Mencetak barcode Blueprint...' 
            : 'Tiket valid. Siap dicetak.';

        document.getElementById('resName').textContent = p.name;
        document.getElementById('resCustom').textContent = p.custom_value || '-';
        document.getElementById('resTicketCode').textContent = p.ticket_code;
        document.getElementById('resBarcode').textContent = p.barcode_number;
        document.getElementById('resTime').textContent = data.checked_in_at;
    }

    function showResultWarning(data) {
        showState('result');
        const p = data.participant;
        currentPrintUrl = data.print_url;

        const banner = document.getElementById('resultBanner');
        banner.className = 'p-4 rounded-2xl flex items-center space-x-3 bg-amber-50 border border-amber-200 text-amber-900';
        
        const icon = document.getElementById('resultIcon');
        icon.className = 'w-10 h-10 rounded-xl flex items-center justify-center text-lg shrink-0 bg-amber-500 text-white shadow-xs';
        icon.innerHTML = '<i class="fa-solid fa-triangle-exclamation"></i>';

        document.getElementById('resultTitle').textContent = 'SUDAH PERNAH CHECK-IN!';
        document.getElementById('resultSubtitle').textContent = 'Peserta sudah ditukar tiket pada: ' + (data.checked_in_at || '-');

        document.getElementById('resName').textContent = p.name;
        document.getElementById('resCustom').textContent = p.custom_value || '-';
        document.getElementById('resTicketCode').textContent = p.ticket_code;
        document.getElementById('resBarcode').textContent = p.barcode_number;
        document.getElementById('resTime').textContent = data.checked_in_at;
    }

    function showResultError(msg) {
        showState('result');
        currentPrintUrl = '';

        const banner = document.getElementById('resultBanner');
        banner.className = 'p-4 rounded-2xl flex items-center space-x-3 bg-rose-50 border border-rose-200 text-rose-900';
        
        const icon = document.getElementById('resultIcon');
        icon.className = 'w-10 h-10 rounded-xl flex items-center justify-center text-lg shrink-0 bg-rose-500 text-white shadow-xs';
        icon.innerHTML = '<i class="fa-solid fa-xmark"></i>';

        document.getElementById('resultTitle').textContent = 'SCAN GAGAL / TIDAK VALID';
        document.getElementById('resultSubtitle').textContent = msg;

        document.getElementById('resName').textContent = '-';
        document.getElementById('resCustom').textContent = '-';
        document.getElementById('resTicketCode').textContent = '-';
        document.getElementById('resBarcode').textContent = '-';
        document.getElementById('resTime').textContent = '-';
    }

    function executePrint(url) {
        const iframe = document.getElementById('printIframe');
        iframe.src = url + (url.includes('?') ? '&' : '?') + 'auto=1&t=' + Date.now();
    }

    function triggerPrintNow() {
        if (currentPrintUrl) {
            executePrint(currentPrintUrl);
        } else {
            alert('Tidak ada tiket yang dapat dicetak saat ini.');
        }
    }

    function addToHistory(p, type, time) {
        const list = document.getElementById('historyList');
        if (scanHistory.length === 0) list.innerHTML = '';

        scanHistory.unshift({ p, type, time });
        if (scanHistory.length > 10) scanHistory.pop();

        document.getElementById('historyCount').textContent = scanHistory.length + ' Peserta';

        const item = document.createElement('div');
        item.className = 'pt-2 flex items-center justify-between';
        
        const badgeClass = type === 'success' 
            ? 'bg-emerald-100 text-emerald-800' 
            : 'bg-amber-100 text-amber-800';
        const badgeLabel = type === 'success' ? 'Sukses' : 'Duplikat';

        item.innerHTML = `
            <div>
                <p class="font-bold text-slate-800">${p.name}</p>
                <p class="text-[10px] text-slate-400">${p.ticket_code} &bull; ${time || 'Baru'}</p>
            </div>
            <span class="px-2 py-0.5 rounded-md text-[10px] font-bold ${badgeClass}">
                ${badgeLabel}
            </span>
        `;
        list.prepend(item);
    }

    // Camera Scanner logic
    function startCameraScanner() {
        const placeholder = document.getElementById('camPlaceholder');
        placeholder.classList.add('hidden');
        document.getElementById('startCamBtn').classList.add('hidden');
        document.getElementById('stopCamBtn').classList.remove('hidden');

        html5QrScanner = new Html5Qrcode("reader");
        const config = { fps: 10, qrbox: { width: 250, height: 250 } };

        html5QrScanner.start(
            { facingMode: "environment" },
            config,
            (decodedText) => {
                if (!isProcessing) {
                    processScan(decodedText);
                }
            },
            (errorMessage) => {
                // scanning...
            }
        ).catch(err => {
            console.error("Camera start failed", err);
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

