<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;

class ResetPasswordId extends ResetPassword
{
    protected function buildMailMessage($url)
    {
        $menit = config('auth.passwords.'.config('auth.defaults.passwords').'.expire');

        return (new MailMessage)
            ->subject('Atur Ulang Password - SIM Mahasiswa')
            ->greeting('Halo!')
            ->line('Kami menerima permintaan untuk mengatur ulang password akun Anda.')
            ->action('Atur Ulang Password', $url)
            ->line("Tautan ini berlaku selama {$menit} menit.")
            ->line('Jika Anda tidak merasa memintanya, abaikan email ini — password Anda tetap aman.')
            ->salutation('Salam, Tim SIM Mahasiswa');
    }
}
