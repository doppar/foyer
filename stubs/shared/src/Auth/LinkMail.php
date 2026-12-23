<?php

namespace App\Auth;

use App\Models\User;
use Phaseolies\Support\Facades\Log;
use Phaseolies\Support\Facades\Mail;
use Phaseolies\Support\Mail\Mailable;
use Throwable;

class LinkMail extends Mailable
{
    /**
     * Create a new LinkMail instance
     *
     * @param string $name
     * @param string $subject
     * @param string $intro
     * @param string $button
     * @param string $url
     * @param string $note
     */
    public function __construct(string $name, string $subject, string $intro, string $button, string $url, string $note)
    {
        $this->subject = $subject;

        $this->text("Hello {$name},\n\n{$intro}\n\n{$button}: {$url}\n\n{$note}\n");
        $this->html(sprintf(
            '<div style="font-family:Arial,sans-serif;font-size:16px;line-height:1.5;color:#171717">'
                . '<p>Hello %s,</p><p>%s</p>'
                . '<p><a href="%s" style="display:inline-block;padding:10px 18px;border-radius:8px;background:#0b65f0;color:#ffffff;text-decoration:none">%s</a></p>'
                . '<p style="color:#737373">%s</p></div>',
            ...array_map(static fn (string $text): string => htmlspecialchars($text, ENT_QUOTES), [$name, $intro, $url, $button, $note]),
        ));
    }

    /**
     * Email a link of this site to a user, and get whether that worked
     *
     * @param User $user
     * @param string $subject
     * @param string $intro
     * @param string $button
     * @param string $path
     * @param string $note
     * @return bool
     */
    public static function deliver(User $user, string $subject, string $intro, string $button, string $path, string $note): bool
    {
        $url = rtrim((string) config('app.url'), '/') . $path;

        try {
            Mail::to($user->email, $user->name)->send(new self($user->name, $subject, $intro, $button, $url, $note));

            return true;
        } catch (Throwable $exception) {
            Log::error('Email not sent: ' . $exception->getMessage());

            if (config('app.env') === 'local') {
                Log::info("{$button}: {$url}");
            }

            return false;
        }
    }
}
