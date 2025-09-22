<?php

namespace App\Services;

use Google\Client;
use Google\Service\Gmail;

class GmailService
{
    private $client;
    private $gmail;

    public function __construct()
    {
        $this->client = new Client();
        $this->client->setClientId(env('GOOGLE_CLIENT_ID'));
        $this->client->setClientSecret(env('GOOGLE_CLIENT_SECRET'));
        $this->client->setRedirectUri(env('GOOGLE_REDIRECT_URI'));
        $this->client->addScope("https://www.googleapis.com/auth/gmail.send");

        // refresh token biar auto ambil access_token baru
        $this->client->refreshToken(env('GOOGLE_REFRESH_TOKEN'));

        $this->gmail = new Gmail($this->client);
    }

    public function sendMail($to, $subject, $bodyHtml)
    {
        $mail = new \Google\Service\Gmail\Message();

        $rawMessage = "From: ".env('GOOGLE_EMAIL')."\r\n";
        $rawMessage .= "To: {$to}\r\n";
        $rawMessage .= "Subject: {$subject}\r\n";
        $rawMessage .= "MIME-Version: 1.0\r\n";
        $rawMessage .= "Content-Type: text/html; charset=utf-8\r\n\r\n";
        $rawMessage .= $bodyHtml;

        // encode ke base64url
        $encoded = rtrim(strtr(base64_encode($rawMessage), '+/', '-_'), '=');
        $mail->setRaw($encoded);

        return $this->gmail->users_messages->send("me", $mail);
    }
}
