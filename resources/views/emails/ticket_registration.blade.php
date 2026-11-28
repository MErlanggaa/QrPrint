@php
    $primaryColor = $template['primary_color'] ?? '#0f2b5c';
    $accentColor = $template['accent_color'] ?? '#f59e0b';
    $headerTitle = $template['header_title'] ?? 'SNMIP 2026';
    $headerSubtitle = $template['header_subtitle'] ?? 'Seminar Nasional Manajemen Industri dan Rantai Pasok';
    $venueInfo = $template['venue_info'] ?? '3 DESEMBER 2026 • AUDITORIUM MNC UNIVERSITY';
    
    $greeting = str_replace('{name}', $participant->name, $template['greeting_text'] ?? "Yth. {name},\n\nTerima kasih telah melakukan registrasi pada SNMIP 2026. Simpan email ini dan perlihatkan Barcode / QR Code di bawah ini saat tiba di meja registrasi.");
    $instructions = $template['instructions'] ?? "1. Tunjukkan barcode ini di Meja Registrasi (Auditorium MNC University).\n2. Panitia akan men-scan barcode untuk mencetak Stiker ID Card (80x40 mm) Anda.\n3. Status kehadiran Anda otomatis berubah menjadi Selesai.";
    $footerText = $template['footer_text'] ?? "Politeknik APP Jakarta • MNC University\nDidukung oleh Multimedia Nusantara Polytechnic & UNIBI";

    // Embed inline image data directly into email so Gmail displays it without needing localhost/external URLs
    $headerImgSrc = isset($message) && file_exists(public_path('images/badge_header.png'))
        ? $message->embedData(file_get_contents(public_path('images/badge_header.png')), 'badge_header.png', 'image/png')
        : asset('images/badge_header.png');

    $footerImgSrc = isset($message) && file_exists(public_path('images/badge_footer.png'))
        ? $message->embedData(file_get_contents(public_path('images/badge_footer.png')), 'badge_footer.png', 'image/png')
        : asset('images/badge_footer.png');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Tiket {{ $headerTitle }} - {{ $participant->name }}</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background-color: #f1f5f9;
            margin: 0;
            padding: 20px 10px;
            color: #1e293b;
        }
        .container {
            max-width: 580px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid #cbd5e1;
            box-shadow: 0 4px 15px rgba(0,0,0,0.06);
        }
        .banner-header {
            background-color: #f9b233;
            text-align: center;
            line-height: 0;
            border-bottom: 2px solid #e2e8f0;
        }
        .banner-header img {
            width: 100%;
            max-width: 580px;
            height: auto;
            display: block;
            margin: 0 auto;
            border: 0;
        }
        .sub-header-bar {
            background-color: {{ $primaryColor }};
            padding: 14px 20px;
            text-align: center;
            color: #ffffff;
        }
        .badge-pill {
            display: inline-block;
            background-color: {{ $accentColor }};
            color: #0f172a;
            font-size: 11px;
            font-weight: 800;
            padding: 3px 12px;
            border-radius: 4px;
            text-transform: uppercase;
            letter-spacing: 0.6px;
        }
        .sub-header-title {
            font-size: 13px;
            font-weight: 700;
            color: #ffffff;
            margin-top: 5px;
            letter-spacing: 0.3px;
        }
        .sub-header-venue {
            font-size: 11px;
            color: #cbd5e1;
            margin-top: 2px;
        }
        .body {
            padding: 24px;
        }
        .greeting {
            font-size: 13.5px;
            line-height: 1.6;
            color: #334155;
            margin-bottom: 20px;
        }
        .qr-card {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            margin: 20px 0;
        }
        .qr-image {
            width: 165px;
            height: 165px;
            margin: 0 auto;
            display: block;
            background: #ffffff;
            padding: 8px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
        }
        .ticket-code {
            font-family: 'Consolas', 'Courier New', monospace;
            font-size: 17px;
            font-weight: 800;
            color: {{ $primaryColor }};
            margin-top: 12px;
            letter-spacing: 1px;
        }
        .barcode-number {
            font-family: 'Consolas', 'Courier New', monospace;
            font-size: 12px;
            font-weight: 600;
            color: #64748b;
            margin-top: 3px;
        }
        .details-table {
            width: 100%;
            border-collapse: collapse;
            margin: 18px 0;
            font-size: 13px;
        }
        .details-table td {
            padding: 9px 0;
            border-bottom: 1px solid #f1f5f9;
        }
        .details-table td.label {
            color: #64748b;
            width: 38%;
            font-weight: 500;
        }
        .details-table td.value {
            color: #0f172a;
            font-weight: 800;
            text-align: right;
            text-transform: uppercase;
        }
        .instructions {
            background: #f0fdf4;
            border-left: 3px solid #16a34a;
            padding: 14px 16px;
            border-radius: 6px;
            font-size: 12px;
            line-height: 1.6;
            color: #14532d;
            margin-top: 20px;
        }
        .btn-action {
            display: block;
            text-align: center;
            background: {{ $primaryColor }};
            color: #ffffff !important;
            padding: 13px 20px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 13px;
            text-decoration: none;
            margin-top: 22px;
            letter-spacing: 0.3px;
        }
        .banner-footer {
            background-color: #f7a81b;
            text-align: center;
            line-height: 0;
            border-top: 2px solid #e2e8f0;
        }
        .banner-footer img {
            width: 100%;
            max-width: 580px;
            height: auto;
            display: block;
            margin: 0 auto;
            border: 0;
        }
        .footer-note {
            background: #f8fafc;
            padding: 14px 20px;
            text-align: center;
            font-size: 11px;
            color: #64748b;
            border-top: 1px solid #e2e8f0;
            line-height: 1.5;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- 1. Official Header Banner (Same Artwork as Registration Page) -->
        <div class="banner-header">
            <img src="{{ asset('images/badge_header.png') }}"
                 alt="SNMIP 2026 Header Banner">
        </div>

        <!-- 2. Sub-Header Bar (Title & Venue) -->
        <div class="sub-header-bar">
            <span class="badge-pill">E-Tiket & Barcode Resmi Kehadiran</span>
            <div class="sub-header-title">
                {{ $headerSubtitle ?: 'Seminar Nasional Manajemen Industri dan Rantai Pasok' }}
            </div>
            <div class="sub-header-venue">
                {{ $venueInfo ?: '3 DESEMBER 2026 • AUDITORIUM MNC UNIVERSITY' }}
            </div>
        </div>

        <!-- 3. Email Body -->
        <div class="body">
            <div class="greeting">
                {!! nl2br(e($greeting)) !!}
            </div>

            <!-- QR & Barcode Card -->
            <div class="qr-card">
                <img src="{{ $qrUrl }}" alt="QR Code E-Tiket" class="qr-image">
                <div class="ticket-code">{{ $participant->ticket_code }}</div>
                <div class="barcode-number">Nomor Barcode: {{ $participant->barcode_number }}</div>
            </div>

            <!-- Participant Info Table -->
            <table class="details-table">
                <tr>
                    <td class="label">Nama Lengkap</td>
                    <td class="value">{{ $participant->name }}</td>
                </tr>
                <tr>
                    <td class="label">Asal Kampus / Instansi</td>
                    <td class="value">{{ $participant->campus ?? $participant->getCustomValue('campus', 'MNC UNIVERSITY') }}</td>
                </tr>
                <tr>
                    <td class="label">Status / Role</td>
                    <td class="value">
                        <span style="display: inline-block; background-color: #f1f5f9; padding: 2px 8px; border-radius: 4px; border: 1px solid #e2e8f0;">
                            {{ $participant->formatted_role }}
                        </span>
                    </td>
                </tr>
                @if($participant->merchandise_eligible)
                <tr>
                    <td class="label">Fasilitas</td>
                    <td class="value" style="color: #16a34a;">🎁 Berhak Mendapatkan Merchandise</td>
                </tr>
                @endif
            </table>

            <!-- Instructions -->
            <div class="instructions">
                <strong><i style="font-style: normal;">📌</i> Petunjuk di Lokasi Acara:</strong><br>
                {!! nl2br(e($instructions)) !!}
                @if($participant->merchandise_eligible)
                <br><em>&bull; Silakan ambil paket merchandise di meja penyerahan souvenir.</em>
                @endif
            </div>

            <a href="{{ $ticketUrl }}" class="btn-action">
                Buka E-Tiket di Browser / Simpan PDF
            </a>
        </div>

        <!-- 4. Official Co-Host & Sponsor Footer (Same Artwork as ID Card) -->
        <div class="banner-footer">
            <img src="{{ asset('images/badge_footer.png') }}"
                 alt="Host & Co-Host Logos">
        </div>

        <div class="footer-note">
            {!! nl2br(e($footerText)) !!}
        </div>
    </div>
</body>
</html>
