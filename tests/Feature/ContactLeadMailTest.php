<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use App\Modules\ContactLeads\Models\ContactLead;
use App\Mail\ContactLeadNotificationMail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactLeadMailTest extends TestCase
{
    use RefreshDatabase;

    protected User $adminUser;

    protected function setUp(): void
    {
        parent::setUp();

        // Create an admin user for testing authenticated endpoints
        $this->adminUser = User::factory()->create([
            'email' => 'admin@example.com',
        ]);
        
        Setting::flushCache();
    }

    public function test_contact_lead_creation_dispatches_email_to_configured_receivers()
    {
        Mail::fake();

        // 1. Configure receiver email addresses in database settings
        Setting::set('mail_receive_address', json_encode(['receiver1@example.com', 'receiver2@example.com']));
        Setting::set('mail_host', 'smtp.example.com');
        Setting::set('mail_from_address', 'website@example.com');

        $leadData = [
            'name' => 'John Doe',
            'email' => 'johndoe@example.com',
            'phone' => '+1234567890',
            'subject' => 'Website Quotation Request',
            'message' => 'Hello, I would like to get a quote for a new web application project.',
            'source' => 'Homepage Contact Form',
            'privacy_consent' => '1',
        ];

        // 2. Submit lead via public API endpoint
        $response = $this->postJson('/api/contact-leads', $leadData);

        $response->assertStatus(201)
            ->assertJson([
                'success' => true,
            ]);

        // 3. Assert lead is saved in database
        $this->assertDatabaseHas('contact_leads', [
            'email' => 'johndoe@example.com',
            'status' => 'new',
        ]);
        $this->assertNotNull(ContactLead::where('email', 'johndoe@example.com')->value('privacy_consent_at'));

        // 4. Assert mail was sent to both configured receivers
        Mail::assertSent(ContactLeadNotificationMail::class, function ($mail) {
            return $mail->hasTo('receiver1@example.com') && 
                   $mail->hasTo('receiver2@example.com') &&
                   $mail->lead->name === 'John Doe';
        });
    }

    public function test_contact_lead_falls_back_to_site_email()
    {
        Mail::fake();

        // 1. Configure site_email but leave mail_receive_address empty
        Setting::set('site_email', 'sitefallback@example.com');
        Setting::set('mail_receive_address', '[]');
        Setting::set('mail_host', 'smtp.example.com');
        Setting::set('mail_from_address', 'website@example.com');

        $leadData = [
            'name' => 'Jane Smith',
            'email' => 'janesmith@example.com',
            'message' => 'Simple contact message.',
            'privacy_consent' => '1',
        ];

        // 2. Submit lead
        $response = $this->postJson('/api/contact-leads', $leadData);

        $response->assertStatus(201);

        // 3. Assert mail fell back to site_email
        Mail::assertSent(ContactLeadNotificationMail::class, function ($mail) {
            return $mail->hasTo('sitefallback@example.com') && 
                   $mail->lead->name === 'Jane Smith';
        });
    }

    public function test_enquiry_is_saved_and_reports_notification_failure_without_smtp_settings()
    {
        Mail::fake();
        Setting::set('mail_host', '');
        Setting::set('mail_receive_address', json_encode(['receiver@example.com']));

        $this->postJson('/api/contact-leads', [
            'name' => 'Jane Smith',
            'email' => 'jane@example.com',
            'message' => 'Please contact me.',
            'privacy_consent' => '1',
        ])->assertCreated()->assertJsonPath('notification_sent', false);

        $this->assertDatabaseHas('contact_leads', ['email' => 'jane@example.com']);
        Mail::assertNothingSent();
    }

    public function test_notification_email_links_to_the_enquirys_phone_number()
    {
        $lead = new ContactLead([
            'name' => 'Jane Smith',
            'email' => 'jane@example.com',
            'phone' => '+91 98765 43210',
            'message' => 'Please contact me.',
        ]);

        $html = view('emails.contact-lead-notification', compact('lead'))->render();

        $this->assertStringContainsString('href="https://wa.me/919876543210"', $html);
        $this->assertStringContainsString('href="tel:+919876543210"', $html);

        $lead->phone = '9876543210';
        $html = view('emails.contact-lead-notification', compact('lead'))->render();
        $this->assertStringContainsString('href="https://wa.me/919876543210"', $html);

        $lead->phone = null;
        $html = view('emails.contact-lead-notification', compact('lead'))->render();
        $this->assertStringNotContainsString('https://wa.me/', $html);
        $this->assertStringNotContainsString('href="tel:', $html);
    }

    public function test_authenticated_user_can_list_and_view_leads()
    {
        // 1. Create a lead
        $lead = ContactLead::create([
            'name' => 'Lead to View',
            'email' => 'view@example.com',
            'message' => 'View message detail.',
            'status' => 'new',
        ]);

        // 2. List leads (authenticated)
        $response = $this->actingAs($this->adminUser, 'sanctum')
            ->getJson('/api/contact-leads');

        $response->assertStatus(200)
            ->assertJsonFragment([
                'name' => 'Lead to View',
            ]);

        // 3. Show lead detail (authenticated)
        $response = $this->actingAs($this->adminUser, 'sanctum')
            ->getJson('/api/contact-leads/' . $lead->id);

        $response->assertStatus(200)
            ->assertJsonPath('name', 'Lead to View')
            ->assertJsonPath('status', 'read');
    }
}
