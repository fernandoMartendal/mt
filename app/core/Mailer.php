<?php

class Mailer
{
    public static function send(string $to, string $subject, string $body): bool
    {
        $to = trim($to);
        if ($to === '' || !filter_var($to, FILTER_VALIDATE_EMAIL)) {
            return false;
        }

        $from = getenv('MAIL_FROM') ?: 'no-reply@localhost';
        $fromName = getenv('MAIL_FROM_NAME') ?: 'Agenda de Eventos';

        $headers = [];
        $headers[] = 'MIME-Version: 1.0';
        $headers[] = 'Content-Type: text/plain; charset=UTF-8';
        $headers[] = 'From: ' . self::formatFrom($fromName, $from);

        $encodedSubject = '=?UTF-8?B?' . base64_encode($subject) . '?=';

        return @mail($to, $encodedSubject, $body, implode("\r\n", $headers));
    }

    private static function formatFrom(string $name, string $email): string
    {
        $safeName = str_replace(['"', "\r", "\n"], '', $name);
        return '"' . $safeName . '" <' . $email . '>';
    }
}

