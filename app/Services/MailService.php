<?php
declare(strict_types=1);

namespace App\Services;

use PHPMailer\PHPMailer\Exception as PHPMailerException;
use PHPMailer\PHPMailer\PHPMailer;

/**
 * Handles SMTP email delivery via PHPMailer (Gmail SMTP + STARTTLS).
 * No database or persistent booking storage is used.
 */
class MailService
{
    private array $mailConfig;
    private array $appConfig;

    public function __construct(array $mailConfig, array $appConfig)
    {
        $this->mailConfig = $mailConfig;
        $this->appConfig = $appConfig;
    }

    public function isConfigured(): bool
    {
        return trim((string) ($this->mailConfig['username'] ?? '')) !== ''
            && trim((string) ($this->mailConfig['password'] ?? '')) !== ''
            && trim((string) ($this->mailConfig['to_address'] ?? '')) !== '';
    }

    /**
     * @param array<string, string> $data
     * @param list<array{path: string, name: string, mime: string}> $attachments
     * @return array{ok: bool, error: string}
     */
    public function sendBookingRequest(array $data, array $attachments = []): array
    {
        if (!$this->isConfigured()) {
            error_log('[Dimension Tattoo] SMTP credentials are not configured in .env');
            return [
                'ok' => false,
                'error' => 'Email delivery is not configured yet on the server. Please send your enquiry directly on WhatsApp.',
            ];
        }

        try {
            $studioMail = $this->createMailer();
            $fromAddress = (string) ($this->mailConfig['from_address'] ?: $this->mailConfig['username']);
            $fromName = (string) ($this->mailConfig['from_name'] ?: 'Dimension Tattoo');

            $studioMail->setFrom($fromAddress, $fromName);
            $studioMail->addAddress(
                (string) $this->mailConfig['to_address'],
                (string) ($this->mailConfig['to_name'] ?? 'Dimension Tattoo')
            );
            $studioMail->addReplyTo($data['email'], $data['full_name']);

            $studioMail->Subject = (string) ($this->mailConfig['subject'] ?? 'New Tattoo Booking Request – Dimension Tattoo');
            $studioMail->isHTML(true);
            $studioMail->Body = $this->buildStudioHtml($data, count($attachments));
            $studioMail->AltBody = $this->buildStudioText($data, count($attachments));

            foreach ($attachments as $file) {
                if (is_file($file['path'])) {
                    $studioMail->addAttachment($file['path'], $file['name'], PHPMailer::ENCODING_BASE64, $file['mime']);
                }
            }

            $studioMail->send();
        } catch (PHPMailerException $e) {
            error_log('[Dimension Tattoo] Studio email failed: ' . $e->getMessage());
            return [
                'ok' => false,
                'error' => 'We could not deliver your request by email right now. Please reach us directly on WhatsApp or by phone.',
            ];
        }

        // Send customer acknowledgement (clearly marked as a REQUEST, not a confirmed booking).
        // If acknowledgement fails, the studio email already succeeded — log quietly.
        try {
            $ackMail = $this->createMailer();
            $fromAddress = (string) ($this->mailConfig['from_address'] ?: $this->mailConfig['username']);
            $fromName = (string) ($this->mailConfig['from_name'] ?: 'Dimension Tattoo');

            $ackMail->setFrom($fromAddress, $fromName);
            $ackMail->addAddress($data['email'], $data['full_name']);
            $ackMail->addReplyTo((string) $this->mailConfig['to_address'], $fromName);

            $ackMail->Subject = (string) ($this->mailConfig['ack_subject'] ?? 'We Received Your Tattoo Request – Dimension Tattoo');
            $ackMail->isHTML(true);
            $ackMail->Body = $this->buildAcknowledgementHtml($data);
            $ackMail->AltBody = $this->buildAcknowledgementText($data);

            $ackMail->send();
        } catch (PHPMailerException $e) {
            error_log('[Dimension Tattoo] Customer acknowledgement failed: ' . $e->getMessage());
        }

        return ['ok' => true, 'error' => ''];
    }

    private function createMailer(): PHPMailer
    {
        $mail = new PHPMailer(true);
        $mail->CharSet = PHPMailer::CHARSET_UTF8;
        $mail->isSMTP();
        $mail->Host = (string) ($this->mailConfig['host'] ?? 'smtp.gmail.com');
        $mail->SMTPAuth = true;
        $mail->Username = (string) $this->mailConfig['username'];
        $mail->Password = (string) $this->mailConfig['password'];
        $mail->Port = (int) ($this->mailConfig['port'] ?? 587);
        $enc = strtolower((string) ($this->mailConfig['encryption'] ?? 'tls'));
        $mail->SMTPSecure = $enc === 'ssl' ? PHPMailer::ENCRYPTION_SMTPS : PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Timeout = 20;
        return $mail;
    }

    /**
     * @param array<string, string> $d
     */
    private function buildStudioHtml(array $d, int $attachmentCount): string
    {
        $rows = [
            'Full Name' => $d['full_name'],
            'Phone Number' => $d['phone'],
            'Email Address' => $d['email'],
            'Tattoo Category' => $d['category'],
            'Preferred Artist' => $d['preferred_artist'] !== '' ? $d['preferred_artist'] : 'No preference',
            'Body Placement' => $d['placement'],
            'Approximate Size' => $d['size'],
            'Preferred Date' => $d['preferred_date'],
            'Preferred Time' => $d['preferred_time'],
            'Reference Images' => $attachmentCount > 0 ? "{$attachmentCount} attached" : 'None attached',
            'Additional Notes' => $d['notes'] !== '' ? $d['notes'] : 'None',
            'Submitted At' => date('d M Y, h:i A T'),
        ];

        $rowsHtml = '';
        foreach ($rows as $label => $value) {
            $safeLabel = htmlspecialchars($label, ENT_QUOTES, 'UTF-8');
            $safeValue = nl2br(htmlspecialchars($value, ENT_QUOTES, 'UTF-8'));
            $rowsHtml .= "<tr>
                <td style=\"padding:10px 14px;border-bottom:1px solid #222;color:#9a9a9a;font-family:monospace;font-size:11px;text-transform:uppercase;letter-spacing:1px;width:36%;vertical-align:top;\">{$safeLabel}</td>
                <td style=\"padding:10px 14px;border-bottom:1px solid #222;color:#ffffff;font-family:Arial,sans-serif;font-size:14px;\">{$safeValue}</td>
            </tr>";
        }

        $desc = nl2br(htmlspecialchars($d['description'], ENT_QUOTES, 'UTF-8'));

        return "<!DOCTYPE html><html><body style=\"margin:0;padding:24px;background:#080808;color:#ffffff;font-family:Arial,sans-serif;\">
            <div style=\"max-width:640px;margin:0 auto;border:1px solid #262626;background:#0e0e0e;\">
                <div style=\"padding:24px 28px;border-bottom:2px solid #FF3503;\">
                    <div style=\"font-family:monospace;font-size:11px;letter-spacing:2px;color:#FF3503;text-transform:uppercase;\">New Booking Request</div>
                    <h1 style=\"margin:8px 0 0;font-size:26px;letter-spacing:1px;text-transform:uppercase;color:#ffffff;\">Dimension Tattoo</h1>
                </div>
                <div style=\"padding:24px 28px;\">
                    <table style=\"width:100%;border-collapse:collapse;\">{$rowsHtml}</table>
                    <div style=\"margin-top:24px;padding:18px;border:1px solid #262626;background:#080808;\">
                        <div style=\"font-family:monospace;font-size:11px;letter-spacing:1.5px;color:#FF3503;text-transform:uppercase;margin-bottom:8px;\">Tattoo Concept / Description</div>
                        <div style=\"font-size:14px;line-height:1.6;color:#f0f0f0;\">{$desc}</div>
                    </div>
                </div>
                <div style=\"padding:16px 28px;border-top:1px solid #222;font-family:monospace;font-size:11px;color:#777;\">
                    Sent directly from the Dimension Tattoo website. Reply to this email to respond directly to the client.
                </div>
            </div>
        </body></html>";
    }

    /**
     * @param array<string, string> $d
     */
    private function buildStudioText(array $d, int $attachmentCount): string
    {
        return implode("\n", [
            'NEW TATTOO BOOKING REQUEST — DIMENSION TATTOO',
            str_repeat('=', 48),
            'Full Name: ' . $d['full_name'],
            'Phone: ' . $d['phone'],
            'Email: ' . $d['email'],
            'Category: ' . $d['category'],
            'Preferred Artist: ' . ($d['preferred_artist'] !== '' ? $d['preferred_artist'] : 'No preference'),
            'Body Placement: ' . $d['placement'],
            'Approximate Size: ' . $d['size'],
            'Preferred Date: ' . $d['preferred_date'],
            'Preferred Time: ' . $d['preferred_time'],
            'Reference Images: ' . $attachmentCount . ' attached',
            '',
            'TATTOO DESCRIPTION:',
            $d['description'],
            '',
            'ADDITIONAL NOTES:',
            ($d['notes'] !== '' ? $d['notes'] : 'None'),
            '',
            'Submitted At: ' . date('d M Y, h:i A T'),
        ]);
    }

    /**
     * @param array<string, string> $d
     */
    private function buildAcknowledgementHtml(array $d): string
    {
        $name = htmlspecialchars($d['full_name'], ENT_QUOTES, 'UTF-8');
        $cat = htmlspecialchars($d['category'], ENT_QUOTES, 'UTF-8');
        $date = htmlspecialchars($d['preferred_date'], ENT_QUOTES, 'UTF-8');
        $time = htmlspecialchars($d['preferred_time'], ENT_QUOTES, 'UTF-8');
        $email = htmlspecialchars((string) ($this->appConfig['email'] ?? 'dimensiontattoo2019@gmail.com'), ENT_QUOTES, 'UTF-8');

        return "<!DOCTYPE html><html><body style=\"margin:0;padding:24px;background:#080808;color:#ffffff;font-family:Arial,sans-serif;\">
            <div style=\"max-width:600px;margin:0 auto;border:1px solid #262626;background:#0e0e0e;\">
                <div style=\"padding:24px 28px;border-bottom:2px solid #ffffff;\">
                    <div style=\"font-family:monospace;font-size:11px;letter-spacing:2px;color:#FF3503;text-transform:uppercase;\">Request Received</div>
                    <h1 style=\"margin:8px 0 0;font-size:24px;letter-spacing:1px;text-transform:uppercase;\">Dimension Tattoo</h1>
                </div>
                <div style=\"padding:28px;font-size:14px;line-height:1.7;color:#e5e5e5;\">
                    <p style=\"margin-top:0;\">Hi {$name},</p>
                    <p>Thank you for reaching out to <strong>Dimension Tattoo</strong>. We have received your tattoo booking <strong>request</strong> for <strong>{$cat}</strong> (preferred slot: {$date} at {$time}).</p>
                    <p style=\"padding:14px 16px;border-left:3px solid #FF3503;background:#080808;color:#ffffff;\">
                        <strong>Important:</strong> This email confirms that we received your <strong>REQUEST</strong> only — it is <strong>not</strong> a confirmed appointment yet. Our studio will review your idea and get back to you to confirm availability and next steps.
                    </p>
                    <p style=\"margin-bottom:0;\">Need to share anything quickly? Reach us at:<br>
                    Phone / WhatsApp: +91 96505 52019 &nbsp;|&nbsp; +91 83091 87196<br>
                    Email: {$email}</p>
                </div>
                <div style=\"padding:14px 28px;border-top:1px solid #222;font-family:monospace;font-size:11px;color:#777;text-transform:uppercase;\">
                    Dimension Tattoo — Your Body. Your Canvas. Your Rules.
                </div>
            </div>
        </body></html>";
    }

    /**
     * @param array<string, string> $d
     */
    private function buildAcknowledgementText(array $d): string
    {
        return implode("\n", [
            'Hi ' . $d['full_name'] . ',',
            '',
            'Thank you for reaching out to Dimension Tattoo. We have received your tattoo booking REQUEST for ' . $d['category'] . ' (preferred: ' . $d['preferred_date'] . ' at ' . $d['preferred_time'] . ').',
            '',
            'IMPORTANT: This email confirms we received your REQUEST only. It is NOT a confirmed appointment. We will review your concept and follow up to confirm availability.',
            '',
            'Phone / WhatsApp: +91 96505 52019 | +91 83091 87196',
            'Email: ' . ($this->appConfig['email'] ?? 'dimensiontattoo2019@gmail.com'),
            '',
            'Dimension Tattoo',
        ]);
    }
}
