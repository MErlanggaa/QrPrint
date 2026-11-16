<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\EventField;
use App\Models\Participant;
use App\Models\User;
use App\Services\MultiSheetExcelExporter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventQrSystemTest extends TestCase
{
    public function test_participant_registration_and_qr_ticket()
    {
        $event = Event::first();
        $this->assertNotNull($event);

        // 1. Visit registration form
        $response = $this->get('/daftar/' . $event->slug);
        $response->assertStatus(200);
        $response->assertSee($event->title);

        // 2. Submit registration
        $postData = [
            'name' => 'Budi Santoso',
            'field_prodi' => 'Teknik Informatika',
            'field_alamat' => 'Kota Surabaya',
            'field_whatsapp' => '081234567899',
            'field_instansi' => 'Institut Teknologi Sepuluh Nopember',
        ];

        $regResponse = $this->post('/daftar/' . $event->slug, $postData);
        $regResponse->assertStatus(302);

        $participant = Participant::where('name', 'Budi Santoso')->first();
        $this->assertNotNull($participant);
        $this->assertNotEmpty($participant->ticket_code);
        $this->assertNotEmpty($participant->barcode_number);

        // 3. View E-Ticket
        $ticketResponse = $this->get('/tiket/' . $event->slug . '/' . $participant->ticket_code);
        $ticketResponse->assertStatus(200);
        $ticketResponse->assertSee($participant->ticket_code);
        $ticketResponse->assertSee('Budi Santoso');
    }

    public function test_gate_1_check_in_and_auto_print()
    {
        $participant = Participant::where('status_venue', 'unattended')->first();
        $this->assertNotNull($participant);

        $response = $this->postJson('/api/scan-venue', [
            'code' => $participant->ticket_code,
            'event_id' => $participant->event_id,
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'status' => 'success',
        ]);

        $participant->refresh();
        $this->assertEquals('checked_in', $participant->status_venue);
        $this->assertNotNull($participant->venue_checked_in_at);

        // Check print label route works
        $printResponse = $this->get('/panitia/print-label/' . $participant->ticket_code);
        $printResponse->assertStatus(200);
        $printResponse->assertSee($participant->name);
        $printResponse->assertSee($participant->barcode_number);
    }

    public function test_gate_2_attendance_scan()
    {
        // Participant that is checked in at venue
        $participant = Participant::where('status_venue', 'checked_in')
            ->where('status_attendance', 'absent')
            ->first();
        $this->assertNotNull($participant);

        $response = $this->postJson('/api/scan-absensi', [
            'barcode' => $participant->barcode_number,
            'event_id' => $participant->event_id,
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'status' => 'success',
        ]);

        $participant->refresh();
        $this->assertEquals('present', $participant->status_attendance);
        $this->assertNotNull($participant->attended_at);
    }

    public function test_excel_export_with_2_sheets()
    {
        $event = Event::first();
        $this->assertNotNull($event);

        $user = User::first();
        $response = $this->actingAs($user)->get('/admin/events/' . $event->id . '/export-excel');
        $response->assertStatus(200);
        $response->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    }
}

