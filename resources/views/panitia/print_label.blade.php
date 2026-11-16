<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Badge - {{ $participant->name }}</title>
    <!-- QRCode.js CDN for Barcode Kotak / QR -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f1f5f9;
            color: #000000;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            padding: 20px;
        }

        /* Label Container Dimension (Thermal 58mm or 80mm) */
        .thermal-label {
            width: {{ $config['label_width_mm'] == 80 ? '76mm' : '54mm' }};
            background: #ffffff;
            border: 1px dashed #cbd5e1;
            padding: 4mm 3mm;
            text-align: {{ $config['alignment'] ?? 'center' }};
            page-break-inside: avoid;
            margin: 0 auto;
        }

        .header-title {
            font-size: {{ $config['font_size'] === 'large' ? '12pt' : ($config['font_size'] === 'small' ? '9pt' : '10.5pt') }};
            font-weight: 800;
            text-transform: uppercase;
            line-height: 1.2;
            margin-bottom: 2px;
        }

        .sub-header {
            font-size: 7.5pt;
            font-weight: 600;
            color: #333333;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            border-bottom: 1px solid #000000;
            padding-bottom: 2mm;
            margin-bottom: 2mm;
        }

        .participant-name {
            font-size: {{ $config['font_size'] === 'large' ? '15pt' : ($config['font_size'] === 'small' ? '11pt' : '13pt') }};
            font-weight: 900;
            line-height: 1.2;
            margin: 2mm 0 1mm 0;
            text-transform: uppercase;
            word-wrap: break-word;
        }

        .custom-info {
            font-size: 9pt;
            font-weight: 700;
            color: #111111;
            margin-bottom: 2mm;
            text-transform: uppercase;
        }

        .barcode-wrapper {
            margin: 2.5mm 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .barcode-wrapper img, .barcode-wrapper canvas {
            display: block;
            margin: 0 auto;
        }

        .barcode-text {
            font-family: monospace;
            font-weight: 800;
            font-size: 8pt;
            margin-top: 1.5mm;
            letter-spacing: 1px;
            color: #000;
        }

        .timestamp-info {
            font-size: 6.5pt;
            color: #444444;
            margin-top: 1.5mm;
        }

        .footer-note {
            font-size: 6.5pt;
            font-style: italic;
            border-top: 1px dashed #000000;
            padding-top: 1.5mm;
            margin-top: 2mm;
            line-height: 1.2;
        }

        .no-print-toolbar {
            position: fixed;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            background: #1e293b;
            padding: 10px 18px;
            border-radius: 9999px;
            display: flex;
            gap: 12px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.3);
            z-index: 1000;
        }

        .toolbar-btn {
            background: #2563eb;
            color: #ffffff;
            border: none;
            padding: 8px 16px;
            border-radius: 9999px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
        }
        .toolbar-btn.close-btn {
            background: #475569;
        }

        /* Pure Print Styles for Blueprint Thermal Printers */
        @media print {
            body {
                background: #ffffff !important;
                padding: 0 !important;
                margin: 0 !important;
            }

            .thermal-label {
                width: 100% !important;
                border: none !important;
                padding: 2mm 1mm !important;
                margin: 0 !important;
            }

            .no-print-toolbar {
                display: none !important;
            }

            @page {
                size: auto;
                margin: 0;
            }
        }
    </style>
</head>
<body>

    <!-- Printable Thermal Badge Body -->
    <div class="thermal-label" id="labelCard">
        <!-- Header / Event Name -->
        <div class="header-title">
            {{ $config['header_title'] ?? $event->title }}
        </div>

        @if(!empty($config['sub_header']))
            <div class="sub-header">
                {{ $config['sub_header'] }}
            </div>
        @endif

        <!-- Participant Name -->
        @if(!empty($config['show_participant_name']))
            <div class="participant-name">
                {{ $participant->name }}
            </div>
        @endif

        <!-- Dynamic Custom Field (e.g., Prodi / Affiliation) -->
        @if(!empty($customFieldValue) && $customFieldValue !== '-')
            <div class="custom-info">
                {{ $customFieldValue }}
            </div>
        @endif

        <!-- Barcode Kotak (QR Code 2D untuk Scan Absensi Ruangan) -->
        @if(!empty($config['show_barcode']))
            <div class="barcode-wrapper">
                <div id="qrcodeBox" style="display: inline-block; padding: 2px; background: #fff;"></div>
                <div class="barcode-text">
                    {{ $participant->barcode_number }}
                </div>
            </div>
        @endif

        <!-- Timestamp & Ticket Code -->
        @if(!empty($config['show_timestamp']))
            <div class="timestamp-info">
                Gate 1 Check-In: {{ $participant->venue_checked_in_at ? $participant->venue_checked_in_at->format('d/m/Y H:i:s') : date('d/m/Y H:i:s') }}
            </div>
        @endif

        <!-- Footer Instruction -->
        @if(!empty($config['footer_note']))
            <div class="footer-note">
                {{ $config['footer_note'] }}
            </div>
        @endif
    </div>

    <!-- Screen Toolbar (Hidden when printing) -->
    <div class="no-print-toolbar">
        <button class="toolbar-btn" onclick="window.print()">
            &#128424; Cetak ke Printer Blueprint
        </button>
        <button class="toolbar-btn close-btn" onclick="window.close()">
            Tutup
        </button>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Render Barcode Kotak (QR Code 2D)
            const qrBox = document.getElementById("qrcodeBox");
            if (qrBox) {
                const qrSize = {{ $config['label_width_mm'] == 80 ? 115 : 92 }};
                new QRCode(qrBox, {
                    text: "{{ $participant->barcode_number }}",
                    width: qrSize,
                    height: qrSize,
                    colorDark : "#000000",
                    colorLight : "#ffffff",
                    correctLevel : QRCode.CorrectLevel.M
                });
            }

            // Auto-trigger print if requested
            @if($autoPrint)
                setTimeout(function() {
                    window.print();
                }, 400);
            @endif
        });
    </script>
</body>
</html>
