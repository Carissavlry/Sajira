<?php

namespace App\Notifications\Auth;

use Illuminate\Auth\Notifications\ResetPassword as BaseResetPassword;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;

class ResetPasswordNotification extends BaseResetPassword
{
    use Queueable;

    public function toMail($notifiable): MailMessage
    {
        $resetUrl = route('password.reset', [
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ]);

        return (new MailMessage)
            ->subject('Reset Password Sajira')
            ->view('vendor.notifications.email', [
                'subject' => 'Reset Password Sajira',
                'greeting' => 'Halo, '.$notifiable->name.'!',
                'introLines' => [
                    'Kami menerima permintaan untuk mengatur ulang password akun Sajira Anda.',
                    'Klik tombol di bawah ini untuk membuat password baru yang aman.',
                ],
                'actionText' => 'Reset Password',
                'actionUrl' => $resetUrl,
                'outroLines' => [
                    'Link reset password ini berlaku terbatas dan hanya bisa digunakan untuk akun Anda.',
                    'Jika Anda tidak meminta reset password, abaikan email ini dan password Anda tidak akan berubah.',
                ],
            ]);
    }
}
