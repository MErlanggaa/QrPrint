@extends('layouts.admin')

@section('title', 'Desain Stiker Badge 80x40mm')
@section('page_title', 'Desain Stiker Badge (80x40mm): ' . $event->title)

@section('top_actions')
    <button type="button" onclick="printSampleLabel()" class="px-3.5 py-2 rounded-lg bg-slate-900 hover:bg-slate-800 text-white font-semibold text-xs transition flex items-center shadow-xs cursor-pointer">
        <i class="fa-solid fa-print mr-1.5 text-amber-400"></i> Tes Cetak Stiker (80x40mm)
    </button>
@endsection

@section('content')
<div class="space-y-6">

    @if($errors->any())
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-900 text-xs space-y-1">
            <div class="font-bold flex items-center">
                <i class="fa-solid fa-triangle-exclamation text-rose-600 mr-2"></i> Gagal menyimpan pengaturan:
            </div>
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Guide Banner -->
    <div class="bg-white border border-slate-200 rounded-xl p-4 text-xs text-slate-700 flex items-start space-x-3 shadow-2xs">
        <i class="fa-solid fa-circle-info text-[#0f2b5c] text-base mt-0.5 shrink-0"></i>
        <div class="leading-relaxed">
            <strong>Format Resmi Stiker Thermal (80 mm &times; 40 mm):</strong>
            Atur posisi teks (Rata Kiri / Rata Tengah), ukuran huruf untuk <strong>Nama</strong>, <strong>Asal Kampus</strong>, dan <strong>Role</strong>, serta opsi tampilkan atau hapus <strong>Barcode</strong>.
        </div>
    </div>

    <!-- Designer Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        <!-- Left Column: Controls (6 cols) -->
        <div class="lg:col-span-6 space-y-5">
            <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-2xs">
                <h3 class="text-sm font-bold text-slate-900 mb-1">Pengaturan Tata Letak & Tipografi Stiker</h3>
                <p class="text-xs text-slate-500 mb-5">Semua perubahan langsung terlihat di pratinjau sebelah kanan.</p>

                <form id="badgeForm" action="{{ route('admin.events.badge.save', $event) }}" method="POST" class="space-y-4 text-xs">
                    @csrf

                    <input type="hidden" name="label_width_mm" value="80">
                    <input type="hidden" name="header_title" value="{{ $config['header_title'] ?? $event->title }}">

                    <!-- Toggle Barcode & Posisi Tulisan -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 p-3.5 bg-slate-50 border border-slate-200 rounded-xl">
                        <div>
                            <label class="block font-bold text-slate-700 mb-1.5">Posisi Tulisan (Alignment)</label>
                            <select id="selectAlignment" name="alignment" class="w-full px-3 py-2 rounded-lg border border-slate-300 bg-white font-semibold focus:outline-none focus:border-[#0f2b5c]">
                                <option value="left" {{ ($config['alignment'] ?? 'left') === 'left' ? 'selected' : '' }}>Rata Kiri (Left)</option>
                                <option value="center" {{ ($config['alignment'] ?? 'left') === 'center' ? 'selected' : '' }}>Rata Tengah (Center)</option>
                            </select>
                        </div>

                        <div class="flex flex-col justify-center">
                            <label class="block font-bold text-slate-700 mb-1.5">Barcode / QR Code</label>
                            <label class="inline-flex items-center space-x-2.5 px-3 py-2 rounded-lg border border-slate-300 bg-white cursor-pointer hover:bg-slate-50">
                                <input type="checkbox" id="toggleShowBarcode" name="show_barcode" value="1"
                                    {{ ($config['show_barcode'] ?? true) ? 'checked' : '' }}
                                    class="w-4 h-4 accent-[#0f2b5c] rounded">
                                <span class="font-semibold text-slate-800">Tampilkan Barcode</span>
                            </label>
                        </div>
                    </div>

                    <!-- Ukuran Huruf Nama, Asal Kampus, Role -->
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label class="block font-bold text-slate-700 mb-1.5">Size Nama</label>
                            <select id="selectFontSize" name="font_size" class="w-full px-3 py-2 rounded-lg border border-slate-300 bg-white font-semibold">
                                <option value="small"  {{ ($config['font_size'] ?? 'normal') === 'small'  ? 'selected' : '' }}>Kecil (3.6mm)</option>
                                <option value="normal" {{ ($config['font_size'] ?? 'normal') === 'normal' ? 'selected' : '' }}>Normal (4.6mm)</option>
                                <option value="large"  {{ ($config['font_size'] ?? 'normal') === 'large'  ? 'selected' : '' }}>Besar (5.5mm)</option>
                                <option value="xlarge" {{ ($config['font_size'] ?? 'normal') === 'xlarge' ? 'selected' : '' }}>Sangat Besar (6.5mm)</option>
                            </select>
                        </div>

                        <div>
                            <label class="block font-bold text-slate-700 mb-1.5">Size Asal Kampus</label>
                            <select id="selectCampusSize" name="campus_font_size" class="w-full px-3 py-2 rounded-lg border border-slate-300 bg-white font-semibold">
                                <option value="small"  {{ ($config['campus_font_size'] ?? 'normal') === 'small'  ? 'selected' : '' }}>Kecil (2.5mm)</option>
                                <option value="normal" {{ ($config['campus_font_size'] ?? 'normal') === 'normal' ? 'selected' : '' }}>Normal (3.1mm)</option>
                                <option value="large"  {{ ($config['campus_font_size'] ?? 'normal') === 'large'  ? 'selected' : '' }}>Besar (3.8mm)</option>
                                <option value="xlarge" {{ ($config['campus_font_size'] ?? 'normal') === 'xlarge' ? 'selected' : '' }}>Sangat Besar (4.5mm)</option>
                            </select>
                        </div>

                        <div>
                            <label class="block font-bold text-slate-700 mb-1.5">Size Role / Status</label>
                            <select id="selectRoleSize" name="role_font_size" class="w-full px-3 py-2 rounded-lg border border-slate-300 bg-white font-semibold">
                                <option value="small"  {{ ($config['role_font_size'] ?? 'normal') === 'small'  ? 'selected' : '' }}>Kecil (3.2mm)</option>
                                <option value="normal" {{ ($config['role_font_size'] ?? 'normal') === 'normal' ? 'selected' : '' }}>Normal (3.8mm)</option>
                                <option value="large"  {{ ($config['role_font_size'] ?? 'normal') === 'large'  ? 'selected' : '' }}>Besar (5.0mm)</option>
                                <option value="xlarge" {{ ($config['role_font_size'] ?? 'normal') === 'xlarge' ? 'selected' : '' }}>Sangat Besar (6.5mm)</option>
                            </select>
                        </div>
                    </div>

                    <!-- Teks Label Per-Role -->
                    <div class="p-4 bg-slate-50 border border-slate-200 rounded-xl space-y-3">
                        <div class="font-bold text-slate-700 text-xs flex items-center">
                            <i class="fa-solid fa-tag mr-1.5 text-[#0f2b5c]"></i>
                            Kustomisasi Teks Status / Role di Stiker
                        </div>
                        <p class="text-[11px] text-slate-400">Teks ini yang tercetak di bawah asal kampus. Isi sesuai kebutuhan acara.</p>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block font-semibold text-slate-600 mb-1">Label untuk PESERTA</label>
                                <input type="text" name="role_label_peserta" value="{{ $config['role_label_peserta'] ?? 'PESERTA' }}"
                                    class="w-full px-3 py-2 rounded-lg border border-slate-300 bg-white font-bold uppercase focus:outline-none focus:border-[#0f2b5c]">
                            </div>
                            <div>
                                <label class="block font-semibold text-slate-600 mb-1">Label untuk PANITIA</label>
                                <input type="text" name="role_label_panitia" value="{{ $config['role_label_panitia'] ?? 'PANITIA' }}"
                                    class="w-full px-3 py-2 rounded-lg border border-slate-300 bg-white font-bold uppercase focus:outline-none focus:border-[#0f2b5c]">
                            </div>
                            <div>
                                <label class="block font-semibold text-slate-600 mb-1">Label untuk UNDANGAN</label>
                                <input type="text" name="role_label_undangan" value="{{ $config['role_label_undangan'] ?? 'UNDANGAN' }}"
                                    class="w-full px-3 py-2 rounded-lg border border-slate-300 bg-white font-bold uppercase focus:outline-none focus:border-[#0f2b5c]">
                                <p class="text-[10px] text-slate-400 mt-0.5">* Termasuk Narasumber & VIP</p>
                            </div>
                            <div>
                                <label class="block font-semibold text-slate-600 mb-1">Label Role Lainnya (default)</label>
                                <input type="text" name="role_label_default" value="{{ $config['role_label_default'] ?? '' }}"
                                    placeholder="Kosong = gunakan teks role asli"
                                    class="w-full px-3 py-2 rounded-lg border border-slate-300 bg-white font-semibold focus:outline-none focus:border-[#0f2b5c]">
                            </div>
                        </div>
                    </div>

                    <div class="pt-3 border-t border-slate-100 flex items-center justify-between">
                        <button type="button" onclick="printSampleLabel()" class="px-3.5 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold transition cursor-pointer">
                            <i class="fa-solid fa-print mr-1"></i> Tes Cetak ke Printer
                        </button>

                        <button type="submit" class="px-5 py-2.5 rounded-lg bg-[#0f2b5c] hover:bg-[#1b4d89] text-white font-bold transition cursor-pointer shadow-xs">
                            <i class="fa-solid fa-floppy-disk mr-1.5"></i> Simpan Pengaturan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Right Column: Exact 80x40mm Sticker Preview (6 cols) -->
        <div class="lg:col-span-6">
            <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-2xs sticky top-6">
                <div class="flex justify-between items-center mb-3 pb-2 border-b border-slate-100">
                    <span class="text-xs font-bold text-slate-700 uppercase tracking-wide">
                        <i class="fa-solid fa-eye text-[#0f2b5c] mr-1"></i> Pratinjau Desain Stiker (80 x 40 mm)
                    </span>
                    <span class="text-[10px] font-mono px-2 py-0.5 rounded bg-slate-100 font-bold border border-slate-200">
                        80 mm &times; 40 mm
                    </span>
                </div>

                <!-- Simulation Wrapper -->
                <div class="flex justify-center p-3 sm:p-6 bg-slate-800 rounded-xl overflow-x-auto">
                    <div id="virtualSticker" class="bg-white text-black p-3.5 flex flex-row items-center justify-between select-none shadow-lg border border-dashed border-slate-300 shrink-0" style="width: 302px; height: 151px;">
                        <!-- Teks: Nama, Kampus, Role -->
                        <div id="prevTextContainer" class="flex-1 flex flex-col justify-center min-w-0 overflow-hidden {{ ($config['alignment'] ?? 'left') === 'center' ? 'text-center items-center' : 'text-left items-start pr-2' }}">
                            <div id="prevName" class="font-black uppercase leading-tight text-black tracking-tight break-words w-full">
                                MUHAMMAD REZKI
                            </div>
                            <div id="prevCampus" class="font-bold uppercase text-slate-800 mt-1 break-words leading-tight w-full">
                                MNC UNIVERSITY
                            </div>
                            <div id="prevRole" class="font-black uppercase text-black tracking-wide mt-1.5 w-full">
                                {{ $config['role_label_peserta'] ?? 'PESERTA' }}
                            </div>
                        </div>

                        <!-- Kanan: Barcode Kecil di Pojok Kanan -->
                        <div id="prevBarcodeCol" class="flex flex-col items-center justify-center shrink-0 w-16 {{ ($config['show_barcode'] ?? true) ? '' : 'hidden' }}">
                            <div id="previewQrcode" class="w-14 h-14 flex items-center justify-center"></div>
                            <div class="text-[9px] font-mono font-bold mt-1 text-black">20260001</div>
                        </div>
                    </div>
                </div>

                <div class="text-[11px] text-slate-500 text-center mt-3">
                    Desain ini persis 100% sama dengan stiker yang tercetak saat panitia men-scan barcode tamu di meja registrasi.
                </div>
            </div>
        </div>

    </div>

</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
    let previewQrInstance = null;

    const nameSizePx   = { small: '12px', normal: '15px', large: '18px', xlarge: '21px' };
    const campusSizePx = { small: '9px',  normal: '11px', large: '13px', xlarge: '16px' };
    const roleSizePx   = { small: '10px', normal: '12px', large: '16px', xlarge: '20px' };

    const nameSizeMm   = { small: '3.6mm', normal: '4.6mm', large: '5.5mm', xlarge: '6.5mm' };
    const campusSizeMm = { small: '2.5mm', normal: '3.1mm', large: '3.8mm', xlarge: '4.5mm' };
    const roleSizeMm   = { small: '3.2mm', normal: '3.8mm', large: '5.0mm', xlarge: '6.5mm' };

    document.addEventListener('DOMContentLoaded', () => {
        initQr();
        syncPreview();

        document.getElementById('selectFontSize').addEventListener('change', syncPreview);
        document.getElementById('selectCampusSize').addEventListener('change', syncPreview);
        document.getElementById('selectRoleSize').addEventListener('change', syncPreview);
        document.getElementById('selectAlignment').addEventListener('change', syncPreview);
        document.getElementById('toggleShowBarcode').addEventListener('change', syncPreview);

        const roleInput = document.querySelector('input[name="role_label_peserta"]');
        if (roleInput) {
            roleInput.addEventListener('input', function() {
                document.getElementById('prevRole').textContent = (this.value || 'PESERTA').toUpperCase();
            });
        }
    });

    function initQr() {
        const qrContainer = document.getElementById("previewQrcode");
        if (qrContainer && !previewQrInstance) {
            previewQrInstance = new QRCode(qrContainer, {
                text: "TKT-SNMIP-1001",
                width: 54,
                height: 54,
                colorDark: "#000000",
                colorLight: "#ffffff",
                correctLevel: QRCode.CorrectLevel.M
            });
        }
    }

    function syncPreview() {
        const nameVal   = document.getElementById('selectFontSize').value;
        const campusVal = document.getElementById('selectCampusSize').value;
        const roleVal   = document.getElementById('selectRoleSize').value;
        const alignVal  = document.getElementById('selectAlignment').value;
        const showQr    = document.getElementById('toggleShowBarcode').checked;

        document.getElementById('prevName').style.fontSize   = nameSizePx[nameVal] || '15px';
        document.getElementById('prevCampus').style.fontSize = campusSizePx[campusVal] || '11px';
        document.getElementById('prevRole').style.fontSize   = roleSizePx[roleVal] || '12px';

        const textBox = document.getElementById('prevTextContainer');
        const qrCol   = document.getElementById('prevBarcodeCol');

        if (alignVal === 'center') {
            textBox.classList.remove('text-left', 'items-start', 'pr-2');
            textBox.classList.add('text-center', 'items-center');
        } else {
            textBox.classList.remove('text-center', 'items-center');
            textBox.classList.add('text-left', 'items-start');
            if (showQr) textBox.classList.add('pr-2');
        }

        if (showQr) {
            qrCol.classList.remove('hidden');
        } else {
            qrCol.classList.add('hidden');
            textBox.classList.remove('pr-2');
        }
    }

    function printSampleLabel() {
        const nameVal   = document.getElementById('selectFontSize').value;
        const campusVal = document.getElementById('selectCampusSize').value;
        const roleVal   = document.getElementById('selectRoleSize').value;
        const alignVal  = document.getElementById('selectAlignment').value;
        const showQr    = document.getElementById('toggleShowBarcode').checked;
        const roleText  = (document.querySelector('input[name="role_label_peserta"]')?.value || 'PESERTA').toUpperCase();

        const printWindow = window.open('', '_blank', 'width=450,height=300');
        printWindow.document.write(`
            <!DOCTYPE html>
            <html>
            <head>
                <title>Cetak Sampel 80x40mm</title>
                <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"><\/script>
                <style>
                    * { box-sizing: border-box; margin: 0; padding: 0; }
                    body {
                        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
                        display: flex;
                        justify-content: center;
                        align-items: center;
                        padding: 10px;
                        background: #fff;
                    }
                    .thermal {
                        width: 80mm;
                        height: 40mm;
                        padding: 3.5mm 4mm;
                        display: flex;
                        flex-direction: row;
                        align-items: center;
                        justify-content: space-between;
                        overflow: hidden;
                    }
                    .left {
                        flex: 1;
                        display: flex;
                        flex-direction: column;
                        justify-content: center;
                        text-align: ${alignVal};
                        align-items: ${alignVal === 'center' ? 'center' : 'flex-start'};
                        padding-right: ${showQr && alignVal === 'left' ? '2.5mm' : '0'};
                    }
                    .name {
                        font-size: ${nameSizeMm[nameVal] || '4.6mm'};
                        font-weight: 900;
                        text-transform: uppercase;
                        line-height: 1.15;
                    }
                    .campus {
                        font-size: ${campusSizeMm[campusVal] || '3.1mm'};
                        font-weight: 800;
                        text-transform: uppercase;
                        margin-top: 1mm;
                        color: #1e293b;
                    }
                    .role {
                        font-size: ${roleSizeMm[roleVal] || '3.8mm'};
                        font-weight: 900;
                        text-transform: uppercase;
                        margin-top: 1.5mm;
                    }
                    .right {
                        width: 17mm;
                        display: ${showQr ? 'flex' : 'none'};
                        flex-direction: column;
                        align-items: center;
                        justify-content: center;
                        flex-shrink: 0;
                    }
                    .barcode-num {
                        font-family: monospace;
                        font-size: 1.8mm;
                        font-weight: 900;
                        margin-top: 0.5mm;
                    }
                    @media print {
                        @page { size: 80mm 40mm; margin: 0; }
                        body { padding: 0; }
                        .thermal { width: 80mm; height: 40mm; }
                    }
                </style>
            </head>
            <body>
                <div class="thermal">
                    <div class="left">
                        <div class="name">MUHAMMAD REZKI</div>
                        <div class="campus">MNC UNIVERSITY</div>
                        <div class="role">${roleText}</div>
                    </div>
                    <div class="right">
                        <div id="testQr"></div>
                        <div class="barcode-num">20260001</div>
                    </div>
                </div>
                <script>
                    window.onload = function() {
                        ${showQr ? `new QRCode(document.getElementById("testQr"), {
                            text: "TKT-SNMIP-1001",
                            width: 58,
                            height: 58,
                            colorDark: "#000000",
                            colorLight: "#ffffff",
                            correctLevel: QRCode.CorrectLevel.M
                        });` : ''}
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
