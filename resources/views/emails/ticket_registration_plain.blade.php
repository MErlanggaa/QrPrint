E-TIKET & BARCODE RESMI - {{ $event->title }}

Yth. {{ $participant->name }},

Terima kasih telah melakukan registrasi pada {{ $event->title }}.

DETAIL TIKET ANDA:
- Nama: {{ $participant->name }}
- Instansi / Kampus: {{ $participant->campus ?? '-' }}
- Status / Role: {{ $participant->formatted_role }}
- Mode Kehadiran: {{ strtoupper($participant->attendance_mode ?? 'OFFLINE') }}
- Kode Tiket: {{ $participant->ticket_code }}
- Nomor Barcode: {{ $participant->barcode_number }}

Buka E-Tiket & QR Code Anda di browser:
{{ $ticketUrl }}

{{ $template['footer_text'] ?? 'Politeknik APP Jakarta • MNC University' }}
