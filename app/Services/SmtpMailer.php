<?php
namespace App\Services;

use Symfony\Component\Mime\Email;
use Symfony\Component\Mime\Address;
use Symfony\Component\Mailer\Transport;
use Symfony\Component\Mailer\Mailer as SymfonyMailer;
use Symfony\Component\Mailer\Transport\Smtp\EsmtpTransport;
use Illuminate\Mail\Mailable;

class SmtpMailer
{
    public static function sendAsUser($user, string $toEmail, string $subject, string $bodyHtml)
    {
        static::sendRawAsUser($user, $toEmail, $subject, $bodyHtml);
    }

    public static function sendMailableAsUser($user, Mailable $mailable, string $toEmail)
    {
        $bodyHtml = $mailable->render();
        
        $subject = null;
        if (property_exists($mailable, 'subjectText')) {
            $subject = $mailable->subjectText;
        }
        if (!$subject && isset($mailable->subject)) {
            $subject = $mailable->subject;
        }
        $subject = $subject ?: 'Message from ' . ($user->email ?? $user->mail_username);
        
        static::sendRawAsUser($user, $toEmail, $subject, $bodyHtml);
    }

    protected static function sendRawAsUser($user, string $toEmail, string $subject, string $bodyHtml)
    {
        $host = config('mail.mailers.smtp.host');
        $port = config('mail.mailers.smtp.port');
        $encryption = config('mail.mailers.smtp.encryption');
        
        // Create SMTP transport manually to control SSL options
        $transport = new EsmtpTransport($host, $port);
        
        // Set authentication
        $transport->setUsername($user->mail_username);
        $transport->setPassword($user->mail_password);
        
        // Configure encryption and SSL options
        if ($encryption === 'ssl' || $encryption === 'tls') {
            // For cPanel/local development, disable SSL verification
            $streamOptions = [
                'ssl' => [
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                    'allow_self_signed' => true,
                ],
            ];
            
            $transport->setStreamOptions($streamOptions);
        }
        
        $mailer = new SymfonyMailer($transport);
        
        $fromName = $user->name ?? null;
        $fromAddress = $user->mail_username;
        
        $email = (new Email())
            ->from($fromName ? new Address($fromAddress, $fromName) : $fromAddress)
            ->to($toEmail)
            ->subject($subject)
            ->html($bodyHtml);
        
        $mailer->send($email);
    }
}