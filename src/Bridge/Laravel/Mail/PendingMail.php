<?php

declare(strict_types=1);

namespace Walu\Bridge\Laravel\Mail;

use Walu\Core\Mail\MailManager;

final class PendingMail
{
    /** @var array<int, string> */
    private array $to = [];

    /** @var array<int, string> */
    private array $bcc = [];

    public function __construct(private MailManager $mailer, array $to = [], array $bcc = [])
    {
        $this->to = $this->normalize($to);
        $this->bcc = $this->normalize($bcc);
    }

    public function to(array|string $users): self
    {
        $this->to = array_merge($this->to, $this->normalize($users));
        return $this;
    }

    public function bcc(array|string $users): self
    {
        $this->bcc = array_merge($this->bcc, $this->normalize($users));
        return $this;
    }

    public function send(mixed $view, array $data = [], mixed $callback = null): ?SentMessage
    {
        $message = $this->mailer->send($view, $data, $callback);
        if ($message) {
            $this->mailer->logMessage([
                'to' => $this->to,
                'bcc' => $this->bcc,
                'body' => $message->payload['body'] ?? '',
            ]);
        }
        return $message;
    }

    private function normalize(array|string $users): array
    {
        $users = is_array($users) ? $users : [$users];
        return array_map('strval', $users);
    }
}
