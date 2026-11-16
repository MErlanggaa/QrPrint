@extends('layouts.admin')

@section('title', 'Desain Cetak Badge Blueprint')
@section('page_title', 'Desain Badge Blueprint: ' . $event->title)

@section('top_actions')
    <button type="button" onclick="printSampleLabel()" class="px-3.5 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-semibold text-xs transition flex items-center shadow-xs">
        <i class="fa-solid fa-print mr-1.5 text-amber-400"></i> Tes Cetak Blueprint
    </button>
@endsection

@section('content')
<div class="space-y-6">

    <!-- Header Navigation -->
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.events.index') }}" class="text-xs font-semibold text-slate-500 hover:text-blue-600 transition flex items-center">
            <i class="fa-solid fa-arrow-left mr-1.5"></i> Kembali ke Daftar Kegiatan
        </a>
    </div>

    <!-- Info Guide Banner -->
    <div class="bg-amber-50 border border-amber-200 rounded-2xl p-4 text-xs text-amber-950 flex items-start space-x-3">
        <i class="fa-solid fa-print text-amber-600 text-base mt-0.5 shrink-0"></i>
        <div class="leading-relaxed">
            <strong>Desain Cetak Printer Thermal Blueprint (Barcode Kotak):</strong>
            Anda dapat menyesuaikan teks judul kegiatan (diisi admin), ukuran kertas (58mm/80mm), posisi nama peserta (otomatis menyesuaikan nama pendaftar), kolom kustom (misal: prodi), dan <strong>Barcode Kotak (QR Code 2D)</strong> yang dicetak untuk absensi di dalam venue.
        </div>
    </div>

    <!-- Designer Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

        <!-- Left Column: Form Controls (7 cols) -->
        <div class="lg:col-span-7">
            <div class="bg-white rounded-3xl border border-slate-200 shadow-xs p-6 sm:p-8">
                <h2 class="text-base font-bold text-slate-900 mb-1">Pengaturan Tata Letak Badge</h2>
                <p class="text-xs text-slate-500 mb-6">Ubah pengaturan di bawah, preview stiker di samping akan otomatis terupdate secara langsung.</p>

                <form id="badgeForm" action="{{ route('admin.events.badge.save', $event) }}" method="POST" class="space-y-5 text-xs">
                    @csrf

                    <!-- 1. Header / Judul Kegiatan (Input Admin) -->
                    <div>
                        <label class="block font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Judul / Nama Kegiatan Pada Badge <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" id="inputHeaderTitle" name="header_title" value="{{ old('header_title', $config['header_title'] ?? $event->title) }}" required
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-bold text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                        <p class="text-[10px] text-slate-400 mt-1">Teks judul diisi oleh admin (misal: SEMINAR NASIONAL 2026).</p>
                    </div>

                    <!-- 2. Sub-Header -->
                    <div>
                        <label class="block font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Sub-Judul / Label Tambahan
                        </label>
                        <input type="text" id="inputSubHeader" name="sub_header" value="{{ old('sub_header', $config['sub_header'] ?? 'BADGE RESMI PESERTA') }}"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <!-- 3. Ukuran Kertas & Font -->
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-2">
                        <div>
                            <label class="block font-bold uppercase tracking-wider text-slate-700 mb-1.5">Lebar Kertas Thermal</label>
                            <select id="selectWidth" name="label_width_mm" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-semibold">
                                <option value="58" {{ ($config['label_width_mm'] ?? 58) == 58 ? 'selected' : '' }}>58 mm (POS58 Blueprint)</option>
                                <option value="80" {{ ($config['label_width_mm'] ?? 58) == 80 ? 'selected' : '' }}>80 mm (POS80 Blueprint)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block font-bold uppercase tracking-wider text-slate-700 mb-1.5">Ukuran Huruf Nama</label>
                            <select id="selectFontSize" name="font_size" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-semibold">
                                <option value="small" {{ ($config['font_size'] ?? 'normal') === 'small' ? 'selected' : '' }}>Kecil (Compact)</option>
                                <option value="normal" {{ ($config['font_size'] ?? 'normal') === 'normal' ? 'selected' : '' }}>Normal (Standar)</option>
                                <option value="large" {{ ($config['font_size'] ?? 'normal') === 'large' ? 'selected' : '' }}>Besar (Menonjol)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block font-bold uppercase tracking-wider text-slate-700 mb-1.5">Posisi Perataan Teks</label>
                            <select id="selectAlignment" name="alignment" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-semibold">
                                <option value="center" {{ ($config['alignment'] ?? 'center') === 'center' ? 'selected' : '' }}>Rata Tengah (Center)</option>
                                <option value="left" {{ ($config['alignment'] ?? 'center') === 'left' ? 'selected' : '' }}>Rata Kiri (Left)</option>
                            </select>
                        </div>
                    </div>

                    <!-- 4. Element Toggles & Custom Field -->
                    <div class="pt-4 border-t border-slate-100 space-y-3">
                        <h3 class="font-bold uppercase tracking-wider text-slate-400 text-[10px]">Pilihan Elemen Tampilan</h3>

                        <label class="flex items-center cursor-pointer select-none">
                            <input type="checkbox" id="checkParticipantName" name="show_participant_name" value="1" {{ !empty($config['show_participant_name']) ? 'checked' : '' }}
                                class="w-4 h-4 rounded text-blue-600 focus:ring-blue-500 border-slate-300">
                            <span class="ml-2.5 font-bold text-slate-800">Tampilkan Nama Peserta (Otomatis menyesuaikan nama pendaftar)</span>
                        </label>

                        <!-- Dynamic Field Selector (e.g. Prodi / Alamat) -->
                        <div class="pl-6 pt-1">
                            <label class="block font-bold uppercase tracking-wider text-slate-600 mb-1">
                                Tampilkan Kolom Tambahan Dibawah Nama:
                            </label>
                            <select id="selectCustomKey" name="custom_field_key" class="w-full sm:w-72 px-3 py-1.5 rounded-xl border border-slate-300 bg-white">
                                <option value="">-- Jangan Tampilkan Kolom Tambahan --</option>
                                @foreach($fields as $f)
                                    <option value="{{ $f->field_name }}" {{ ($config['custom_field_key'] ?? 'prodi') == $f->field_name ? 'selected' : '' }}>
                                        {{ $f->label }} ({{ $f->field_name }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <label class="flex items-center cursor-pointer select-none pt-2">
                            <input type="checkbox" id="checkBarcode" name="show_barcode" value="1" {{ !empty($config['show_barcode']) ? 'checked' : '' }}
                                class="w-4 h-4 rounded text-blue-600 focus:ring-blue-500 border-slate-300">
                            <span class="ml-2.5 font-bold text-slate-800">Tampilkan Barcode Kotak / QR (Untuk scan absensi di dalam venue)</span>
                        </label>

                        <label class="flex items-center cursor-pointer select-none">
                            <input type="checkbox" id="checkTimestamp" name="show_timestamp" value="1" {{ !empty($config['show_timestamp']) ? 'checked' : '' }}
                                class="w-4 h-4 rounded text-blue-600 focus:ring-blue-500 border-slate-300">
                            <span class="ml-2.5 font-bold text-slate-800">Tampilkan Waktu Check-In Gate 1</span>
                        </label>
                    </div>

                    <!-- 5. Footer Note -->
                    <div class="pt-3">
                        <label class="block font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Catatan Kaki / Instruksi Tiket
                        </label>
                        <input type="text" id="inputFooterNote" name="footer_note" value="{{ old('footer_note', $config['footer_note'] ?? 'Tunjukkan barcode ini untuk absensi di dalam venue') }}"
                            class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <!-- Save Button -->
                    <div class="pt-6 border-t border-slate-100 flex items-center justify-between">
                        <button type="button" onclick="printSampleLabel()" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold transition flex items-center">
                            <i class="fa-solid fa-print mr-2 text-slate-600"></i> Tes Cetak ke Printer Blueprint
                        </button>

                        <button type="submit" class="px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold transition flex items-center shadow-xs">
                            <i class="fa-solid fa-floppy-disk mr-2"></i> Simpan Desain Badge
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Right Column: Live Interactive Badge Preview (5 cols) -->
        <div class="lg:col-span-5">
            <div class="sticky top-20">
                <div class="bg-white rounded-3xl border border-slate-200 shadow-xs p-6">
                    <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-100">
                        <h3 class="text-xs font-extrabold uppercase tracking-wider text-slate-700 flex items-center">
                            <i class="fa-solid fa-eye text-blue-600 mr-2"></i> Live Preview Stiker Thermal
                        </h3>
                        <span id="previewWidthLabel" class="text-[10px] font-mono px-2 py-0.5 rounded bg-amber-50 text-amber-800 border border-amber-200 font-bold">
                            58 mm
                        </span>
                    </div>

                    <!-- Actual Virtual Thermal Paper Card -->
                    <div class="flex justify-center p-4 bg-slate-100 rounded-2xl overflow-hidden">
                        <div id="virtualLabel" class="bg-white border border-dashed border-slate-400 p-4 shadow-md text-black transition-all duration-200 select-none" style="width: 240px; text-align: center;">
                            <!-- Header Title -->
                            <div id="prevHeader" class="font-extrabold text-xs uppercase leading-tight tracking-tight mb-0.5">
                                {{ $config['header_title'] ?? $event->title }}
                            </div>

                            <!-- Sub-Header -->
                            <div id="prevSubHeader" class="text-[8px] font-semibold uppercase tracking-wider border-b border-black pb-1 mb-2">
                                {{ $config['sub_header'] ?? 'BADGE RESMI PESERTA' }}
                            </div>

                            <!-- Participant Name -->
                            <div id="prevName" class="font-black text-sm uppercase leading-tight my-2">
                                DIMAS ARYA PRATAMA
                            </div>

                            <!-- Custom Field -->
                            <div id="prevCustom" class="font-bold text-[9px] uppercase mb-2">
                                TEKNIK INFORMATIKA
                            </div>

                            <!-- Barcode Kotak (QR Code) -->
                            <div id="prevBarcodeBox" class="my-2 flex flex-col items-center justify-center">
                                <div id="previewQrcode" class="inline-block p-1 bg-white"></div>
                                <div class="text-[8px] font-mono font-bold tracking-wider mt-1">2026891234</div>
                            </div>

                            <!-- Timestamp -->
                            <div id="prevTimestamp" class="text-[7px] text-slate-600 mt-1">
                                Gate 1 Check-In: {{ date('d/m/Y H:i:s') }}
                            </div>

                            <!-- Footer Note -->
                            <div id="prevFooter" class="text-[7px] italic border-t border-dashed border-black pt-1 mt-1.5 leading-tight">
                                {{ $config['footer_note'] ?? 'Tunjukkan barcode ini untuk absensi di dalam venue' }}
                            </div>
                        </div>
                    </div>

                    <p class="text-[11px] text-slate-400 text-center mt-3">
                        Tampilan di atas adalah simulasi hasil cetak stiker Blueprint dengan <strong>Barcode Kotak (QR Code)</strong>.
                    </p>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<!-- Include QRCode.js for Admin Preview -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
    let previewQrInstance = null;

    document.addEventListener('DOMContentLoaded', () => {
        initBarcodeKotak();
        bindLiveEvents();
        updatePreview();
    });

    function initBarcodeKotak() {
        const qrContainer = document.getElementById("previewQrcode");
        if (qrContainer && !previewQrInstance) {
            previewQrInstance = new QRCode(qrContainer, {
                text: "2026891234",
                width: 90,
                height: 90,
                colorDark : "#000000",
                colorLight : "#ffffff",
                correctLevel : QRCode.CorrectLevel.M
            });
        }
    }

    function bindLiveEvents() {
        const inputs = [
            'inputHeaderTitle', 'inputSubHeader', 'selectWidth', 'selectFontSize',
            'selectAlignment', 'checkParticipantName', 'selectCustomKey',
            'checkBarcode', 'checkTimestamp', 'inputFooterNote'
        ];

        inputs.forEach(id => {
            const el = document.getElementById(id);
            if (el) {
                el.addEventListener('input', updatePreview);
                el.addEventListener('change', updatePreview);
            }
        });
    }

    function updatePreview() {
        // 1. Header
        const header = document.getElementById('inputHeaderTitle').value;
        document.getElementById('prevHeader').textContent = header || 'JUDUL KEGIATAN';

        // 2. Sub-Header
        const subHeader = document.getElementById('inputSubHeader').value;
        const prevSub = document.getElementById('prevSubHeader');
        prevSub.textContent = subHeader;
        prevSub.style.display = subHeader ? 'block' : 'none';

        // 3. Name
        const showName = document.getElementById('checkParticipantName').checked;
        const prevName = document.getElementById('prevName');
        prevName.style.display = showName ? 'block' : 'none';

        // Font Size
        const fontSize = document.getElementById('selectFontSize').value;
        if (fontSize === 'large') {
            prevName.className = 'font-black text-base uppercase leading-tight my-2';
        } else if (fontSize === 'small') {
            prevName.className = 'font-black text-xs uppercase leading-tight my-1.5';
        } else {
            prevName.className = 'font-black text-sm uppercase leading-tight my-2';
        }

        // 4. Custom field
        const customKey = document.getElementById('selectCustomKey').value;
        const prevCustom = document.getElementById('prevCustom');
        if (customKey) {
            prevCustom.textContent = customKey.toUpperCase() + ' PESERTA';
            prevCustom.style.display = 'block';
        } else {
            prevCustom.style.display = 'none';
        }

        // 5. Barcode Kotak
        const showBarcode = document.getElementById('checkBarcode').checked;
        document.getElementById('prevBarcodeBox').style.display = showBarcode ? 'flex' : 'none';

        // 6. Timestamp
        const showTimestamp = document.getElementById('checkTimestamp').checked;
        document.getElementById('prevTimestamp').style.display = showTimestamp ? 'block' : 'none';

        // 7. Footer
        const footer = document.getElementById('inputFooterNote').value;
        const prevFooter = document.getElementById('prevFooter');
        prevFooter.textContent = footer;
        prevFooter.style.display = footer ? 'block' : 'none';

        // 8. Alignment
        const align = document.getElementById('selectAlignment').value;
        document.getElementById('virtualLabel').style.textAlign = align;

        // 9. Width
        const width = document.getElementById('selectWidth').value;
        document.getElementById('previewWidthLabel').textContent = width + ' mm';
        document.getElementById('virtualLabel').style.width = width == '80' ? '300px' : '230px';
    }

    function printSampleLabel() {
        // Open print window with sample test participant
        const printWindow = window.open('', '_blank', 'width=450,height=600');
        const header = document.getElementById('inputHeaderTitle').value;
        const subHeader = document.getElementById('inputSubHeader').value;
        const showName = document.getElementById('checkParticipantName').checked;
        const customKey = document.getElementById('selectCustomKey').value;
        const showBarcode = document.getElementById('checkBarcode').checked;
        const showTimestamp = document.getElementById('checkTimestamp').checked;
        const footer = document.getElementById('inputFooterNote').value;
        const width = document.getElementById('selectWidth').value;
        const align = document.getElementById('selectAlignment').value;

        printWindow.document.write(`
            <!DOCTYPE html>
            <html>
            <head>
                <title>Test Print Blueprint</title>
                <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"><\/script>
                <style>
                    * { box-sizing: border-box; margin: 0; padding: 0; }
                    body { font-family: sans-serif; display: flex; justify-content: center; padding: 10px; }
                    .thermal {
                        width: ${width == '80' ? '76mm' : '54mm'};
                        text-align: ${align};
                        padding: 3mm;
                    }
                    .barcode-box {
                        display: flex;
                        flex-direction: column;
                        align-items: center;
                        margin: 6px 0;
                    }
                    @media print {
                        body { padding: 0; }
                        .thermal { width: 100%; }
                        @page { size: auto; margin: 0; }
                    }
                </style>
            </head>
            <body>
                <div class="thermal">
                    <div style="font-weight: 800; font-size: 11pt; text-transform: uppercase;">${header}</div>
                    ${subHeader ? `<div style="font-size: 8pt; border-bottom: 1px solid #000; padding-bottom: 2px; margin-bottom: 4px;">${subHeader}</div>` : ''}
                    ${showName ? `<div style="font-weight: 900; font-size: 13pt; text-transform: uppercase; margin: 4px 0;">DIMAS ARYA PRATAMA</div>` : ''}
                    ${customKey ? `<div style="font-weight: 700; font-size: 9pt; text-transform: uppercase;">TEKNIK INFORMATIKA</div>` : ''}
                    ${showBarcode ? `
                        <div class="barcode-box">
                            <div id="testQr"></div>
                            <div style="font-family: monospace; font-size: 8pt; font-weight: bold; margin-top: 2px;">2026891234</div>
                        </div>
                    ` : ''}
                    ${showTimestamp ? `<div style="font-size: 7pt; color: #333;">Gate 1 Check-In: ${new Date().toLocaleString('id-ID')}</div>` : ''}
                    ${footer ? `<div style="font-size: 7pt; font-style: italic; border-top: 1px dashed #000; padding-top: 2px; margin-top: 4px;">${footer}</div>` : ''}
                </div>
                <script>
                    window.onload = function() {
                        if (${showBarcode ? 'true' : 'false'}) {
                            new QRCode(document.getElementById("testQr"), {
                                text: "2026891234",
                                width: ${width == '80' ? 115 : 92},
                                height: ${width == '80' ? 115 : 92},
                                colorDark: "#000000",
                                colorLight: "#ffffff",
                                correctLevel: QRCode.CorrectLevel.M
                            });
                        }
                        setTimeout(function() { window.print(); }, 400);
                    }
                <\/script>
            </body>
            </html>
        `);
        printWindow.document.close();
    }
</script>
@endpush
