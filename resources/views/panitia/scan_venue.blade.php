@extends('layouts.app')

@section('title', 'Meja Registrasi & Scanner Barcode - SNMIP 2026')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 py-6">

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center pb-4 mb-6 border-b border-slate-200 gap-3">
        <div>
            <div class="flex items-center space-x-2">
                <span class="px-2.5 py-0.5 rounded text-[11px] font-bold uppercase tracking-wider bg-slate-900 text-white">
                    Meja Registrasi
                </span>
                <span class="text-xs text-slate-500 font-medium">Auditorium MNC University</span>
            </div>
            <h1 class="text-xl sm:text-2xl font-bold text-slate-900 mt-1">Scanner Barcode & Verifikasi Tamu</h1>
        </div>

        <div class="flex items-center space-x-2 text-xs">
            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
            <span class="font-semibold text-slate-700">Scanner Siap & Aktif</span>
        </div>
    </div>

    <!-- Scanner Two-Column Layout -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        <!-- Left: Input & Scanner Gun (6 cols) -->
        <div class="lg:col-span-6 space-y-5">
            
            <!-- Barcode Gun Input Box -->
            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs">
                <label for="barcodeGunInput" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                    Input Barcode / Scanner Gun / Ketik Nama Tamu
                </label>
                <form id="manualScanForm" onsubmit="handleManualSubmit(event)" class="space-y-3">
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <i class="fa-solid fa-barcode text-lg"></i>
                        </div>
                        <input type="text" id="barcodeGunInput" autofocus autocomplete="off" placeholder="Scan barcode atau ketik Nama Tamu / Kode disini..."
                            class="w-full pl-11 pr-24 py-3 rounded-lg border-2 border-slate-300 focus:border-[#0f2b5c] focus:ring-2 focus:ring-blue-100 text-base font-mono font-bold text-slate-900 focus:outline-none transition">
                        <button type="submit" class="absolute right-2 top-2 bottom-2 px-4 rounded-md bg-[#0f2b5c] hover:bg-[#1b4d89] text-white font-bold text-xs transition cursor-pointer">
                            Submit
                        </button>
                    </div>

                    <div class="flex items-center justify-between text-xs text-slate-600 pt-1">
                        <label class="flex items-center cursor-pointer select-none">
                            <input type="checkbox" id="autoPrintToggle" checked class="w-4 h-4 rounded text-[#0f2b5c] focus:ring-[#0f2b5c] border-slate-300">
                            <span class="ml-2 font-medium">Otomatis Cetak Stiker (80x40mm)</span>
                        </label>
                        <button type="button" onclick="document.getElementById('barcodeGunInput').focus()" class="text-[#0f2b5c] font-semibold hover:underline">
                            Fokus Input
                        </button>
                    </div>
                </form>
            </div>

            <!-- Camera Scanner Box (Collapsible / Clean) -->
            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs">
                <div class="flex justify-between items-center mb-3">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-700">
                        <i class="fa-solid fa-camera mr-1 text-slate-500"></i> Kamera Scanner (Opsional)
                    </span>
                    <button id="startCamBtn" onclick="startCameraScanner()" class="px-3 py-1 rounded-md bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition">
                        Nyalakan Kamera
                    </button>
                    <button id="stopCamBtn" onclick="stopCameraScanner()" class="hidden px-3 py-1 rounded-md bg-rose-50 text-rose-700 text-xs font-semibold hover:bg-rose-100 transition">
                        Matikan Kamera
                    </button>
                </div>

                <div id="readerWrapper" class="bg-slate-900 rounded-lg overflow-hidden min-h-[160px] flex items-center justify-center text-slate-400 text-xs">
                    <div id="reader" class="w-full"></div>
                    <div id="camPlaceholder" class="p-6 text-center text-slate-400 text-xs">
                        Kamera non-aktif. Gunakan tombol di atas jika ingin scan menggunakan kamera laptop/HP.
                    </div>
                </div>
            </div>

        </div>

        <!-- Right: Verification Result & Details (6 cols) -->
        <div class="lg:col-span-6">
            <div id="resultCard" class="bg-white rounded-xl border border-slate-200 p-6 shadow-xs min-h-[360px] flex flex-col justify-center">

                <!-- Idle State -->
                <div id="idleState" class="py-12 text-center text-slate-400">
                    <div class="w-14 h-14 rounded-full bg-slate-100 flex items-center justify-center mx-auto mb-3 text-slate-400 text-2xl">
                        <i class="fa-solid fa-qrcode"></i>
                    </div>
                    <div class="font-bold text-slate-700 text-base">Menunggu Scan Barcode</div>
                    <div class="text-xs text-slate-400 mt-1 max-w-xs mx-auto">
                        Arahkan scanner ke kode barcode tamu yang dikirimkan via email atau cetakan e-tiket.
                    </div>
                </div>

                <!-- Processing State -->
                <div id="scanningState" class="hidden py-12 text-center">
                    <div class="w-10 h-10 border-4 border-[#0f2b5c] border-t-transparent rounded-full animate-spin mx-auto mb-3"></div>
                    <div class="text-xs font-bold text-slate-700">Memeriksa database...</div>
                </div>

                <!-- Active Result View -->
                <div id="activeResultState" class="hidden space-y-4 text-left">
                    <!-- Status Banner -->
                    <div id="resultBanner" class="p-3.5 rounded-lg flex items-center space-x-3">
                        <div id="resultIcon" class="w-9 h-9 rounded-md flex items-center justify-center text-base shrink-0"></div>
                        <div>
                            <div id="resultTitle" class="text-sm font-black tracking-wide"></div>
                            <div id="resultSubtitle" class="text-xs font-medium"></div>
                        </div>
                    </div>

                    <!-- Exact Visual Sticker Preview (80x40mm) Matching Print & Designer -->
                    <div class="border border-slate-300 rounded-xl p-3.5 bg-slate-800 flex flex-col items-center justify-center shadow-inner">
                        <div class="text-[10px] font-bold text-slate-300 mb-2 uppercase tracking-wider flex items-center justify-between w-full px-1">
                            <span><i class="fa-solid fa-tag text-amber-400 mr-1.5"></i> Desain Stiker Siap Cetak (80 x 40 mm)</span>
                            <span class="text-slate-400 font-mono text-[9px] px-1.5 py-0.5 rounded bg-slate-700">Thermal Label</span>
                        </div>
                        
                        <!-- 80x40mm Miniature Simulation (Matches print_label & designer) -->
                        <div id="scannedStickerPreview" class="bg-white text-black p-3.5 flex flex-row items-center justify-between select-none shadow-md border border-dashed border-slate-400 rounded-xs" style="width: 302px; height: 151px;">
                            <!-- Sisi Kiri: Nama, Asal Kampus, Status / Role (Auto-Fit Tanpa Titik-Titik) -->
                            <div id="stickerLeftContent" class="flex-1 flex flex-col justify-center pr-2 min-w-0 overflow-hidden">
                                <div id="stickerResName" class="font-black text-sm uppercase leading-tight text-black tracking-tight break-words" style="font-size: 13.5px;">
                                    -
                                </div>
                                <div id="stickerResCampus" class="font-bold uppercase text-slate-800 mt-1 break-words leading-tight" style="font-size: 10.5px;">
                                    -
                                </div>
                                <div id="stickerResRole" class="font-black uppercase text-black tracking-wide mt-1.5" style="font-size: 11.5px;">
                                    PESERTA
                                </div>
                            </div>

                            <!-- Pojok Kanan: Barcode / QR Code Kecil -->
                            <div class="flex flex-col items-center justify-center shrink-0 w-16">
                                <div id="stickerResQr" class="w-14 h-14 flex items-center justify-center"></div>
                                <div id="stickerResBarcodeNum" class="text-[9px] font-mono font-bold mt-1 text-black"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Participant Info Card -->
                    <div class="border border-slate-200 rounded-lg p-4 bg-slate-50/70 space-y-2.5 text-xs">
                        <div class="flex justify-between items-baseline border-b border-slate-200 pb-2">
                            <span class="text-slate-500 font-medium">Nama Tamu:</span>
                            <span id="resName" class="font-black text-slate-900 text-sm uppercase text-right"></span>
                        </div>
                        <div class="flex justify-between items-center border-b border-slate-200 pb-2">
                            <span class="text-slate-500 font-medium">Asal Kampus / Instansi:</span>
                            <span id="resCampus" class="font-bold text-slate-800 uppercase text-right"></span>
                        </div>
                        <div class="flex justify-between items-center border-b border-slate-200 pb-2">
                            <span class="text-slate-500 font-medium">Status / Role:</span>
                            <span id="resRole" class="px-2.5 py-0.5 rounded font-black text-xs uppercase"></span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-slate-500 font-medium">Kode Tiket / Barcode:</span>
                            <span class="font-mono font-bold text-slate-700 text-right">
                                <span id="resTicketCode" class="text-blue-800"></span> / <span id="resBarcodeNumber"></span>
                            </span>
                        </div>
                        <div class="flex justify-between items-center text-[11px] text-slate-500 pt-1">
                            <span>Waktu Verifikasi:</span>
                            <span id="resTime" class="font-medium text-slate-700"></span>
                        </div>
                    </div>

                    <!-- Merchandise Alert Card -->
                    <div id="merchandiseBox" class="hidden border rounded-lg p-3.5 transition">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-2">
                                <span class="text-lg">🎁</span>
                                <div>
                                    <div class="text-xs font-bold text-slate-900" id="merchTitle">Hak Merchandise</div>
                                    <div class="text-[11px] text-slate-600" id="merchStatusDesc"></div>
                                </div>
                            </div>
                            <span id="merchBadge" class="px-2 py-0.5 rounded text-[10px] font-bold uppercase"></span>
                        </div>
                        <div id="merchActionArea" class="mt-2.5 pt-2 border-t border-slate-200">
                            <button type="button" id="claimMerchBtn" onclick="handleClaimMerchandise()" class="w-full py-2 px-3 rounded bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs transition cursor-pointer flex items-center justify-center">
                                <i class="fa-solid fa-gift mr-1.5"></i> Serahkan Merchandise & Tandai Sudah Diambil
                            </button>
                        </div>
                    </div>

                    <!-- Print Button -->
                    <div class="pt-1 flex gap-2">
                        <a id="resPrintBtn" href="#" target="_blank" class="flex-1 py-2.5 px-3 rounded-lg bg-[#0f2b5c] hover:bg-[#1b4d89] text-white font-bold text-xs transition flex items-center justify-center">
                            <i class="fa-solid fa-print mr-1.5 text-amber-400"></i> Cetak Stiker (80x40mm)
                        </a>
                        <button type="button" onclick="resetToIdleState()" class="px-3.5 py-2.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs transition">
                            Scan Berikutnya
                        </button>
                    </div>
                </div>

            </div>
        </div>

    </div>

</div>

<!-- Hidden Iframe for silent printing -->
<iframe id="printFrame" style="display:none; position:absolute; width:0; height:0; border:0;"></iframe>
@endsection

@push('scripts')
<script>
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    const scanVenueUrl = "{{ route('api.scan-venue') }}";
    const claimMerchUrl = "{{ route('api.claim-merchandise') }}";
    const eventId = "{{ $selectedEventId }}";

    let html5QrCode = null;
    let isProcessing = false;
    let currentParticipantTicketCode = null;

    window.addEventListener('load', () => {
        document.getElementById('barcodeGunInput').focus();
    });

    document.addEventListener('click', (e) => {
        if (!['INPUT', 'TEXTAREA', 'SELECT', 'BUTTON', 'A'].includes(e.target.tagName)) {
            document.getElementById('barcodeGunInput').focus();
        }
    });

    function handleManualSubmit(e) {
        e.preventDefault();
        const input = document.getElementById('barcodeGunInput');
        const code = input.value.trim();
        if (code) {
            processTicketCode(code);
            input.value = '';
        }
    }

    async function processTicketCode(code) {
        if (isProcessing) return;
        isProcessing = true;

        showScanningState();

        try {
            const response = await fetch(scanVenueUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({
                    code: code,
                    event_id: eventId
                })
            });

            const data = await response.json();

            if (response.ok) {
                renderResult(data);
                if (document.getElementById('autoPrintToggle').checked && data.print_url) {
                    triggerSilentPrint(data.print_url);
                }
            } else {
                renderError(data.message || 'Kode barcode tidak ditemukan.');
            }
        } catch (err) {
            renderError('Koneksi ke server bermasalah.');
        } finally {
            isProcessing = false;
            document.getElementById('barcodeGunInput').focus();
        }
    }

    function renderResult(data) {
        document.getElementById('idleState').classList.add('hidden');
        document.getElementById('scanningState').classList.add('hidden');
        const activeState = document.getElementById('activeResultState');
        activeState.classList.remove('hidden');

        const banner = document.getElementById('resultBanner');
        const icon = document.getElementById('resultIcon');
        const title = document.getElementById('resultTitle');
        const subtitle = document.getElementById('resultSubtitle');

        const p = data.participant;
        currentParticipantTicketCode = p.ticket_code;

        if (data.status === 'success') {
            banner.className = 'p-3.5 rounded-lg flex items-center space-x-3 bg-emerald-50 text-emerald-900 border border-emerald-300';
            icon.className = 'w-9 h-9 rounded-md flex items-center justify-center text-base shrink-0 bg-emerald-600 text-white';
            icon.innerHTML = '<i class="fa-solid fa-check"></i>';
            title.textContent = 'STATUS: SELESAI';
            subtitle.textContent = 'Verifikasi kehadiran berhasil dicatat.';
        } else {
            banner.className = 'p-3.5 rounded-lg flex items-center space-x-3 bg-amber-50 text-amber-900 border border-amber-300';
            icon.className = 'w-9 h-9 rounded-md flex items-center justify-center text-base shrink-0 bg-amber-500 text-slate-900';
            icon.innerHTML = '<i class="fa-solid fa-clock-rotate-left"></i>';
            title.textContent = 'STATUS: SUDAH SELESAI SEBELUMNYA';
            subtitle.textContent = 'Tamu ini sudah pernah diverifikasi.';
        }

        document.getElementById('resName').textContent = p.name;
        document.getElementById('resCampus').textContent = p.campus || '-';
        
        const roleBadge = document.getElementById('resRole');
        roleBadge.textContent = p.role || 'PESERTA';
        roleBadge.className = 'px-2.5 py-0.5 rounded font-black text-xs uppercase bg-slate-200 text-slate-800 border border-slate-300';

        document.getElementById('resTicketCode').textContent = p.ticket_code;
        document.getElementById('resBarcodeNumber').textContent = p.barcode_number;
        document.getElementById('resTime').textContent = data.checked_in_at || 'Baru Saja';
        document.getElementById('resPrintBtn').href = data.print_url;

        // Synchronize Exact 80x40mm Sticker Preview (Auto-Scale Font Size Without Ellipsis)
        const stickerNameEl = document.getElementById('stickerResName');
        const stickerCampusEl = document.getElementById('stickerResCampus');
        
        stickerNameEl.textContent = p.name;
        stickerCampusEl.textContent = p.campus || '-';
        document.getElementById('stickerResRole').textContent = p.role || 'PESERTA';
        document.getElementById('stickerResBarcodeNum').textContent = p.barcode_number;

        // Auto-scale font sizes dynamically based on text length (No dots / ellipses)
        const nameLen = p.name.length;
        if (nameLen > 40) {
            stickerNameEl.style.fontSize = '8.5px';
        } else if (nameLen > 28) {
            stickerNameEl.style.fontSize = '10px';
        } else if (nameLen > 20) {
            stickerNameEl.style.fontSize = '11.5px';
        } else {
            stickerNameEl.style.fontSize = '13.5px';
        }

        const campusLen = (p.campus || '').length;
        if (campusLen > 40) {
            stickerCampusEl.style.fontSize = '7.5px';
        } else if (campusLen > 28) {
            stickerCampusEl.style.fontSize = '9px';
        } else {
            stickerCampusEl.style.fontSize = '10.5px';
        }

        const qrContainer = document.getElementById('stickerResQr');
        qrContainer.innerHTML = '';
        if (typeof QRCode !== 'undefined') {
            new QRCode(qrContainer, {
                text: p.ticket_code,
                width: 54,
                height: 54,
                colorDark: "#000000",
                colorLight: "#ffffff",
                correctLevel: QRCode.CorrectLevel.M
            });
        }

        // Merchandise check
        const merchBox = document.getElementById('merchandiseBox');
        const merchTitle = document.getElementById('merchTitle');
        const merchDesc = document.getElementById('merchStatusDesc');
        const merchBadge = document.getElementById('merchBadge');
        const merchAction = document.getElementById('merchActionArea');

        if (p.merchandise_eligible) {
            merchBox.classList.remove('hidden');
            if (p.merchandise_claimed) {
                merchBox.className = 'border rounded-lg p-3.5 bg-emerald-50 border-emerald-300';
                merchTitle.textContent = 'Merchandise: Berhak';
                merchDesc.textContent = 'Sudah diserahkan ' + (p.merchandise_claimed_at ? 'pukul ' + p.merchandise_claimed_at : '');
                merchBadge.className = 'px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-emerald-600 text-white';
                merchBadge.textContent = 'Sudah Diambil';
                merchAction.classList.add('hidden');
            } else {
                merchBox.className = 'border rounded-lg p-3.5 bg-amber-50 border-amber-300';
                merchTitle.textContent = 'PESERTA BERHAK MENDAPATKAN MERCHANDISE';
                merchDesc.textContent = 'Silakan serahkan paket souvenir kepada tamu.';
                merchBadge.className = 'px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-amber-500 text-slate-900';
                merchBadge.textContent = 'Belum Diambil';
                merchAction.classList.remove('hidden');
            }
        } else {
            merchBox.classList.add('hidden');
        }
    }

    async function handleClaimMerchandise() {
        if (!currentParticipantTicketCode) return;
        const btn = document.getElementById('claimMerchBtn');
        btn.disabled = true;
        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-1"></i> Menyimpan...';

        try {
            const res = await fetch(claimMerchUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ ticket_code: currentParticipantTicketCode })
            });

            const result = await res.json();
            if (res.ok) {
                const merchBox = document.getElementById('merchandiseBox');
                merchBox.className = 'border rounded-lg p-3.5 bg-emerald-50 border-emerald-300';
                document.getElementById('merchTitle').textContent = 'Merchandise: Berhak';
                document.getElementById('merchStatusDesc').textContent = 'Souvenir diserahkan pada ' + (result.claimed_at || 'Baru Saja');
                const badge = document.getElementById('merchBadge');
                badge.className = 'px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-emerald-600 text-white';
                badge.textContent = 'Sudah Diambil';
                document.getElementById('merchActionArea').classList.add('hidden');
            } else {
                alert(result.message || 'Gagal menyimpan status');
            }
        } catch (e) {
            alert('Koneksi terputus.');
        } finally {
            btn.disabled = false;
        }
    }

    function renderError(msg) {
        document.getElementById('idleState').classList.add('hidden');
        document.getElementById('scanningState').classList.add('hidden');
        const activeState = document.getElementById('activeResultState');
        activeState.classList.remove('hidden');

        const banner = document.getElementById('resultBanner');
        const icon = document.getElementById('resultIcon');
        const title = document.getElementById('resultTitle');
        const subtitle = document.getElementById('resultSubtitle');

        banner.className = 'p-3.5 rounded-lg flex items-center space-x-3 bg-rose-50 text-rose-900 border border-rose-300';
        icon.className = 'w-9 h-9 rounded-md flex items-center justify-center text-base shrink-0 bg-rose-600 text-white';
        icon.innerHTML = '<i class="fa-solid fa-xmark"></i>';
        title.textContent = 'DATA TIDAK DITEMUKAN';
        subtitle.textContent = msg;

        document.getElementById('resName').textContent = '-';
        document.getElementById('resCampus').textContent = '-';
        document.getElementById('resRole').textContent = '-';
        document.getElementById('resTicketCode').textContent = '-';
        document.getElementById('resBarcodeNumber').textContent = '-';
        document.getElementById('resTime').textContent = '-';
        document.getElementById('merchandiseBox').classList.add('hidden');
        document.getElementById('resPrintBtn').classList.add('hidden');

        document.getElementById('stickerResName').textContent = '-';
        document.getElementById('stickerResCampus').textContent = '-';
        document.getElementById('stickerResRole').textContent = '-';
        document.getElementById('stickerResBarcodeNum').textContent = '';
        const qrContainer = document.getElementById('stickerResQr');
        if (qrContainer) qrContainer.innerHTML = '';
    }

    function showScanningState() {
        document.getElementById('idleState').classList.add('hidden');
        document.getElementById('activeResultState').classList.add('hidden');
        document.getElementById('scanningState').classList.remove('hidden');
    }

    function resetToIdleState() {
        document.getElementById('activeResultState').classList.add('hidden');
        document.getElementById('scanningState').classList.add('hidden');
        document.getElementById('idleState').classList.remove('hidden');
        document.getElementById('resPrintBtn').classList.remove('hidden');
        const qrContainer = document.getElementById('stickerResQr');
        if (qrContainer) qrContainer.innerHTML = '';
        document.getElementById('barcodeGunInput').focus();
    }

    function triggerSilentPrint(url) {
        const iframe = document.getElementById('printFrame');
        iframe.src = url;
    }

    function startCameraScanner() {
        document.getElementById('camPlaceholder').classList.add('hidden');
        document.getElementById('startCamBtn').classList.add('hidden');
        document.getElementById('stopCamBtn').classList.remove('hidden');

        html5QrCode = new Html5Qrcode("reader");
        html5QrCode.start(
            { facingMode: "environment" },
            {
                fps: 10,
                qrbox: { width: 200, height: 200 }
            },
            (decodedText, decodedResult) => {
                processTicketCode(decodedText);
            },
            (errorMessage) => {}
        ).catch((err) => {
            alert('Tidak dapat mengakses kamera: ' + err);
            stopCameraScanner();
        });
    }

    function stopCameraScanner() {
        if (html5QrCode) {
            html5QrCode.stop().then(() => {
                html5QrCode.clear();
                document.getElementById('camPlaceholder').classList.remove('hidden');
                document.getElementById('startCamBtn').classList.remove('hidden');
                document.getElementById('stopCamBtn').classList.add('hidden');
            }).catch(err => {
                console.error(err);
            });
        }
    }
</script>
@endpush
