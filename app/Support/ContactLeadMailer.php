<?php

namespace App\Support;

use App\Mail\ContactLeadNotificationMail;
use App\Models\Setting;
use App\Modules\ContactLeads\Models\ContactLead;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use RuntimeException;
use Throwable;

class ContactLeadMailer
{
    public function send(ContactLead $lead): bool
    {
        try {
            $recipients = json_decode((string) Setting::get('mail_receive_address', '[]'), true);
            $recipients = is_array($recipients) ? $recipients : [];
            if ($recipients === []) {
                $recipients = [Setting::get('site_email', '')];
            }
            $recipients = array_values(array_filter($recipients, fn ($email) => is_string($email) && filter_var($email, FILTER_VALIDATE_EMAIL)));
            $host = trim((string) Setting::get('mail_host', ''));
            $from = trim((string) Setting::get('mail_from_address', ''));
            if ($host === '' || ! filter_var($from, FILTER_VALIDATE_EMAIL) || $recipients === []) {
                throw new RuntimeException('SMTP settings or recipients are missing.');
            }

            self::configure($host, $from);
            Mail::mailer('smtp')->to($recipients)->sendNow(new ContactLeadNotificationMail($lead));

            return true;
        } catch (Throwable $exception) {
            // SMTP exception messages can contain server details or credentials.
            Log::error('Contact lead email delivery failed.', [
                'lead_id' => $lead->id,
                'exception_class' => $exception::class,
            ]);

            return false;
        }
    }

    public static function configure(string $host, string $from): void
    {
        $encryption = Setting::get('mail_encryption', 'tls') ?: 'tls';
        config([
            'mail.default' => 'smtp',
            'mail.mailers.smtp.host' => $host,
            'mail.mailers.smtp.port' => (int) (Setting::get('mail_port', 587) ?: 587),
            'mail.mailers.smtp.username' => Setting::get('mail_username'),
            'mail.mailers.smtp.password' => Setting::get('mail_password'),
            'mail.mailers.smtp.scheme' => $encryption === 'ssl' ? 'smtps' : 'smtp',
            'mail.mailers.smtp.auto_tls' => $encryption !== 'none',
            'mail.mailers.smtp.require_tls' => $encryption === 'tls',
            'mail.mailers.smtp.timeout' => 15,
            'mail.mailers.smtp.url' => null,
            'mail.from.address' => $from,
            'mail.from.name' => Setting::get('mail_from_name', '') ?: config('app.name'),
        ]);
    }
}
