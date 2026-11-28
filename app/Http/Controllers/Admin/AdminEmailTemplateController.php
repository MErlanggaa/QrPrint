<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\RegistrationTicketMail;
use App\Models\Event;
use App\Models\Participant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class AdminEmailTemplateController extends Controller
{
    /**
     * Show email template customization form and live preview.
     */
    public function edit(Event $event)
    {
        $template = $event->resolved_email_template;

        // Current SMTP Configuration Status (Masked for security)
        $smtpConfig = [
            'mailer' => config('mail.default'),
            'host' => config('mail.mailers.smtp.host'),
            'port' => config('mail.mailers.smtp.port'),
            'username' => config('mail.mailers.smtp.username'),
            'has_password' => !empty(config('mail.mailers.smtp.password')),
            'encryption' => config('mail.mailers.smtp.encryption'),
            'from_address' => config('mail.from.address'),
            'from_name' => config('mail.from.name'),
        ];

        // Sample dummy participant for live preview
        $sampleParticipant = new Participant([
            'name' => 'MUHAMMAD REZKI',
            'email' => 'rezki@example.com',
            'campus' => 'MNC UNIVERSITY',
            'role' => 'Peserta',
            'ticket_code' => 'TKT-SNMIP-TEST01',
            'barcode_number' => '20261203',
            'merchandise_eligible' => true,
        ]);

        return view('admin.email.template', compact(
            'event', 'template', 'smtpConfig', 'sampleParticipant'
        ));
    }

    /**
     * Save customized email template settings.
     */
    public function update(Request $request, Event $event)
    {
        $validated = $request->validate([
            'subject' => 'required|string|max:255',
            'header_title' => 'required|string|max:150',
            'header_subtitle' => 'nullable|string|max:255',
            'venue_info' => 'nullable|string|max:255',
            'greeting_text' => 'required|string|max:1000',
            'instructions' => 'required|string|max:2000',
            'footer_text' => 'nullable|string|max:500',
            'primary_color' => 'required|string|max:20',
            'accent_color' => 'required|string|max:20',
        ]);

        $event->update([
            'email_template' => $validated,
        ]);

        return back()->with('success', 'Desain dan isi template email berhasil disimpan!');
    }

    /**
     * Send test email to verify SMTP connection.
     */
    public function sendTestMail(Request $request, Event $event)
    {
        $request->validate([
            'test_email' => 'required|email',
        ]);

        $targetEmail = trim($request->input('test_email'));

        // Create sample participant object
        $sampleParticipant = new Participant([
            'name' => 'UJI COBA SMTP PANITIA',
            'email' => $targetEmail,
            'campus' => 'MNC UNIVERSITY',
            'role' => 'Peserta Uji Coba',
            'ticket_code' => 'TKT-TEST-' . strtoupper(Str::random(5)),
            'barcode_number' => date('ymd') . rand(1000, 9999),
            'merchandise_eligible' => true,
        ]);

        try {
            Mail::to($targetEmail)->send(new RegistrationTicketMail($sampleParticipant, $event));
            return back()->with('success', "Sukses! Email uji coba dengan barcode berhasil dikirim ke '{$targetEmail}'. SMTP Anda berfungsi dengan baik.");
        } catch (\Throwable $e) {
            return back()->with('error', "Gagal mengirim email via SMTP: " . $e->getMessage() . ". Periksa pengaturan MAIL_USERNAME dan MAIL_PASSWORD di file .env Anda.");
        }
    }
}
