<?php

namespace App\Services;

use Throwable;
use App\Mail\GenericMail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\Mailer\Exception\TransportException;

class EmailService
{

    public function sendMessage($recipients, $data = [])
    {
        $recipients = is_array($recipients) ? $recipients : [$recipients];
        return $this->sendViaSmtp($recipients, $data);
    }


    protected function sendViaSmtp($recipients, $data)
    {
        try {

            foreach ($recipients as $email) {
                if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    Log::warning("EmailService: Invalid email address skipped - {$email}");
                    continue;
                }

                try {
                   Mail::to($email)
                        ->send(new GenericMail($data, gs('email_from')));
                } catch (TransportException $e) {
                    Log::error("EmailService: Transport error while sending email to $email: " . $e->getMessage());
                } catch (\Throwable $e) {
                    Log::error("Failed to send email to $email: " . $e->getMessage());
                }
            }

            return true;
        } catch (Throwable $e) {
            Log::error("EmailService: Failed to send email - " . $e->getMessage());
            return false;
        }
    }
}
