<?php

namespace App\Notifications\Auth;

use Illuminate\Auth\Notifications\VerifyEmail as BaseVerifyEmail;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\URL;

class VerifyEmailNotification extends BaseVerifyEmail
{
    use Queueable;

    public function toMail($notifiable): MailMessage
    {
        $verificationUrl = $this->verificationUrl($notifiable);

        return (new MailMessage)
            ->subject('Verifikasi Email Sajira')
            ->view('vendor.notifications.email', [
                'subject' => 'Verifikasi Email Sajira',
                'greeting' => 'Halo, '.$notifiable->name.'!',
                'introLines' => [
                    'Terima kasih sudah mendaftar di Sajira.',
                    'Klik tombol di bawah ini untuk memverifikasi alamat email Anda dan mengaktifkan akun.',
                ],
                'actionText' => 'Verifikasi Email',
                'actionUrl' => $verificationUrl,
                'outroLines' => [
                    'Setelah email terverifikasi, Anda akan langsung diarahkan kembali ke aplikasi.',
                    'Jika Anda tidak merasa membuat akun ini, Anda bisa mengabaikan email ini.',
                ],
            ]);
    }

    protected function verificationUrl($notifiable): string
    {
        return URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(60),
            [
                'id' => $notifiable->getKey(),
                'hash' => sha1($notifiable->getEmailForVerification()),
            ]
        );
    }
}
