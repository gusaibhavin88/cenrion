<?php

namespace App\Services;

use Illuminate\Mail\Mailable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class MailService
{
    /**
     * Send a Mailable to the configured Cenrion careers inbox (defaulting to careers@cenrion.com).
     *
     * @return bool True if delivered via active mailer, false if logged/fallback was used.
     */
    public function sendToCareer(Mailable $mailable): bool
    {
        $recipient = config('mail.contact_to', 'careers@cenrion.com') ?: 'careers@cenrion.com';

        return $this->sendTo($mailable, $recipient);
    }

    /**
     * Send a Mailable to a specific recipient address.
     * Falls back to the log mailer when SMTP host is unconfigured so form submissions never 500.
     *
     * @return bool True if delivered via active mailer, false if logged/fallback was used.
     */
    public function sendTo(Mailable $mailable, string $recipient): bool
    {
        $defaultMailer = config('mail.default', 'log');
        $smtpHost = trim((string) config('mail.mailers.smtp.host', ''));

        if ($defaultMailer === 'smtp' && $smtpHost === '') {
            Log::warning('SMTP host is not configured; logging email instead of sending over SMTP.', [
                'to' => $recipient,
                'mailable' => $mailable::class,
            ]);
            Mail::mailer('log')->to($recipient)->send($mailable);
            return false;
        }

        try {
            Mail::to($recipient)->send($mailable);
            return true;
        } catch (\Throwable $e) {
            Log::error('Failed to send email via configured mailer; falling back to log mailer.', [
                'to' => $recipient,
                'mailable' => $mailable::class,
                'error' => $e->getMessage(),
            ]);

            try {
                Mail::mailer('log')->to($recipient)->send($mailable);
            } catch (\Throwable $logError) {
                Log::error('Fallback log mailer also failed.', ['error' => $logError->getMessage()]);
            }

            return false;
        }
    }

    /**
     * Append a submission record to storage/app/data/{filename}.
     *
     * @param array<string, mixed> $record
     */
    public function storeSubmission(string $filename, array $record): void
    {
        $dir = storage_path('app/data');
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        $filepath = $dir . DIRECTORY_SEPARATOR . $filename;
        $existing = [];

        if (file_exists($filepath)) {
            $raw = file_get_contents($filepath);
            $decoded = $raw !== false ? json_decode($raw, true) : null;
            if (is_array($decoded)) {
                $existing = $decoded;
            }
        }

        array_unshift($existing, $record);
        $json = json_encode($existing, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        file_put_contents($filepath, $json, LOCK_EX);
    }
}
