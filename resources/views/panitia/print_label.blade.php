<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stiker Badge (80x40mm) - {{ $participant->name }}</title>
    <!-- QRCode.js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background-color: #334155;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        /* 80mm x 40mm Thermal Sticker (Clean, No Event Title) */
        .thermal-sticker {
            width: 80mm;
            height: 40mm;
            background: #ffffff;
            padding: 3.5mm 4mm;
            display: flex;
            flex-direction: row;
            align-items: center;
            justify-content: space-between;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.25);
            border: 1px dashed #94a3b8;
            border-radius: 1mm;
        }

        /* Sisi Kiri: Nama, Asal Kampus, Status / Role */
        .left-content {
            flex: 1;
            min-width: 0;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding-right: 2.5mm;
            overflow: hidden;
        }

        .participant-name {
            font-weight: 900;
            color: #000000;
            text-transform: uppercase;
            line-height: 1.15;
            letter-spacing: -0.2px;
            word-break: break-word;
            overflow-wrap: break-word;
        }

        .participant-campus {
            font-weight: 800;
            color: #1e293b;
            text-transform: uppercase;
            line-height: 1.15;
            margin-top: 1mm;
            word-break: break-word;
            overflow-wrap: break-word;
        }

        .role-badge-row {
            display: flex;
            align-items: center;
            gap: 1.5mm;
            margin-top: 1.5mm;
        }

        .participant-role {
            font-size: 3.8mm;
            font-weight: 900;
            color: #000000;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Pojok Kanan: Barcode / QR Code Kecil */
        .right-corner-barcode {
            width: 17mm;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .small-qr-box {
            width: 15mm;
            height: 15mm;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .small-qr-box img, .small-qr-box canvas {
            width: 15mm !important;
            height: 15mm !important;
            display: block;
        }

        .barcode-number-text {
            font-family: 'Consolas', 'Courier New', monospace;
            font-size: 1.8mm;
            font-weight: 900;
            color: #000000;
            margin-top: 0.5mm;
            letter-spacing: 0.3px;
            text-align: center;
        }

        /* Screen Preview Controls */
        .screen-toolbar {
            margin-top: 20px;
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .btn-print {
            background: #2563eb;
            color: #ffffff;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
        }
        .btn-print:hover {
            background: #1d4ed8;
        }
        .btn-close {
            background: #64748b;
            color: #ffffff;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        .dimension-info {
            color: #cbd5e1;
            font-size: 11px;
            margin-top: 8px;
        }

        /* Print Media Styles (80mm x 40mm) */
        @media print {
            @page {
                size: 80mm 40mm;
                margin: 0;
            }

            html, body {
                background: #ffffff !important;
                padding: 0 !important;
                margin: 0 !important;
                width: 80mm !important;
                height: 40mm !important;
                min-height: 40mm !important;
                overflow: hidden !important;
            }

            .thermal-sticker {
                width: 80mm !important;
                height: 40mm !important;
                border: none !important;
                border-radius: 0 !important;
                box-shadow: none !important;
                padding: 3.5mm 4mm !important;
                page-break-inside: avoid;
            }

            .screen-toolbar, .dimension-info {
                display: none !important;
            }
        }
    </style>
</head>
<body>

@php
    $showBarcode = (bool) ($config['show_barcode'] ?? true);
    $alignment   = ($config['alignment'] ?? 'left') === 'center' ? 'center' : 'left';

    $baseNameMm = match($config['font_size'] ?? 'normal') {
        'small'  => 3.6,
        'large'  => 5.5,
        'xlarge' => 6.5,
        default  => 4.6,
    };
    $nameLen = mb_strlen($participant->name);
    if ($nameLen > 40) {
        $nameSize = min($baseNameMm, 2.7) . 'mm';
    } elseif ($nameLen > 28) {
        $nameSize = min($baseNameMm, 3.3) . 'mm';
    } elseif ($nameLen > 20) {
        $nameSize = min($baseNameMm, 3.9) . 'mm';
    } else {
        $nameSize = $baseNameMm . 'mm';
    }

    $baseCampusMm = match($config['campus_font_size'] ?? 'normal') {
        'small'  => 2.5,
        'large'  => 3.8,
        'xlarge' => 4.5,
        default  => 3.1,
    };
    $campusLen = mb_strlen($campus);
    if ($campusLen > 40) {
        $campusSize = min($baseCampusMm, 2.2) . 'mm';
    } elseif ($campusLen > 28) {
        $campusSize = min($baseCampusMm, 2.6) . 'mm';
    } elseif ($campusLen > 20) {
        $campusSize = min($baseCampusMm, 2.8) . 'mm';
    } else {
        $campusSize = $baseCampusMm . 'mm';
    }

    // Resolve role label from config
    $roleLower = strtolower($role);
    if (str_contains($roleLower, 'panitia')) {
        $printedRole = $config['role_label_panitia'] ?? 'PANITIA';
    } elseif (str_contains($roleLower, 'undangan')) {
        $printedRole = $config['role_label_undangan'] ?? 'UNDANGAN';
    } elseif (str_contains($roleLower, 'peserta')) {
        $printedRole = $config['role_label_peserta'] ?? 'PESERTA';
    } else {
        $printedRole = !empty($config['role_label_default']) ? $config['role_label_default'] : $role;
    }

    // Role font size from config
    $roleFontSize = match($config['role_font_size'] ?? 'normal') {
        'small'  => '3.2mm',
        'large'  => '5mm',
        'xlarge' => '6.5mm',
        default  => '3.8mm',
    };
@endphp

    <!-- 80mm x 40mm Thermal Label Sticker -->
    <div class="thermal-sticker" id="stickerPrintArea">
        <!-- Teks: Nama, Asal Kampus, Status / Role (Auto-Fit Tanpa Titik-Titik) -->
        <div class="left-content" id="leftContentBox" style="text-align: {{ $alignment }}; align-items: {{ $alignment === 'center' ? 'center' : 'flex-start' }}; padding-right: {{ ($showBarcode && $alignment === 'left') ? '2.5mm' : '0' }};">
            <div class="participant-name" id="nameBox" style="font-size: {{ $nameSize }}; width: 100%;" title="{{ $participant->name }}">
                {{ $participant->name }}
            </div>
            <div class="participant-campus" id="campusBox" style="font-size: {{ $campusSize }}; width: 100%;" title="{{ $campus }}">
                {{ $campus }}
            </div>
            <div class="role-badge-row" style="justify-content: {{ $alignment === 'center' ? 'center' : 'flex-start' }}; width: 100%;">
                <span class="participant-role" style="font-size: {{ $roleFontSize }};">{{ $printedRole }}</span>
            </div>
        </div>

        @if($showBarcode)
        <!-- Pojok Kanan: Barcode / QR Code Kecil -->
        <div class="right-corner-barcode">
            <div id="smallQrBox" class="small-qr-box"></div>
            <div class="barcode-number-text">{{ $participant->barcode_number }}</div>
        </div>
        @endif
    </div>

    <!-- Screen Preview Controls -->
    <div class="screen-toolbar">
        <button type="button" onclick="window.print()" class="btn-print">
            Cetak Stiker Sekarang (80x40mm)
        </button>
        <button type="button" onclick="window.close()" class="btn-close">
            Tutup
        </button>
    </div>

    <div class="dimension-info">
        Ukuran Stiker: <strong>80 mm &times; 40 mm</strong> &bull; Nama, Asal Kampus, Role & Barcode Kecil (Auto-Fit)
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Render small crisp QR code in the right corner
            const qrBox = document.getElementById('smallQrBox');
            if (qrBox) {
                new QRCode(qrBox, {
                    text: "{{ $participant->ticket_code }}",
                    width: 58,
                    height: 58,
                    colorDark: "#000000",
                    colorLight: "#ffffff",
                    correctLevel: QRCode.CorrectLevel.M
                });
            }

            // Dynamic text autofit: shrink font sizes progressively if text causes overflow
            function autoFit() {
                const container = document.getElementById('leftContentBox');
                const nameEl = document.getElementById('nameBox');
                const campusEl = document.getElementById('campusBox');
                if (!container || !nameEl) return;

                const maxH = container.clientHeight;
                let nameFs = parseFloat(window.getComputedStyle(nameEl).fontSize);
                while (container.scrollHeight > maxH && nameFs > 8) {
                    nameFs -= 0.5;
                    nameEl.style.fontSize = nameFs + 'px';
                }

                if (campusEl) {
                    let campusFs = parseFloat(window.getComputedStyle(campusEl).fontSize);
                    while (container.scrollHeight > maxH && campusFs > 7) {
                        campusFs -= 0.5;
                        campusEl.style.fontSize = campusFs + 'px';
                    }
                }
            }
            autoFit();

            @if($autoPrint)
                setTimeout(function() {
                    window.print();
                }, 400);
            @endif
        });
    </script>
</body>
</html>
