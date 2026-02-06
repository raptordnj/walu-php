<?php

declare(strict_types=1);

namespace Walu\Core\Mail;

use Illuminate\Contracts\Mail\Mailer as MailerContract;
use Walu\Bridge\Laravel\Mail\PendingMail;
use Walu\Bridge\Laravel\Mail\SentMessage;
use Walu\Core\Logger;
use Walu\Core\View;

final class MailManager implements MailerContract
{
    public function __construct(private Logger $logger, private View $view)
    {
    }

    public function to($users): PendingMail
    {
        return new PendingMail($this, (array) $users);
    }

    public function bcc($users): PendingMail
    {
        return new PendingMail($this, [], (array) $users);
    }

    public function raw($text, $callback): ?SentMessage
    {
        return $this->sendText((string) $text, $callback);
    }

    public function send($view, array $data = [], $callback = null): ?SentMessage
    {
        $body = $this->renderView($view, $data);
        return $this->sendText($body, $callback);
    }

    public function sendNow($mailable, array $data = [], $callback = null): ?SentMessage
    {
        return $this->send($mailable, $data, $callback);
    }

    public function logMessage(array $payload): void
    {
        $this->logger->info('Mail sent', $payload);
    }

    private function renderView(mixed $view, array $data): string
    {
        if (is_string($view)) {
            return $this->view->render($view, $data);
        }

        if (is_array($view)) {
            $template = $view[0] ?? '';
            if (is_string($template) && $template !== '') {
                return $this->view->render($template, $data);
            }
        }

        return '';
    }

    private function sendText(string $body, mixed $callback): ?SentMessage
    {
        $payload = [
            'body' => $body,
        ];

        if (is_callable($callback)) {
            $callback($payload);
        }

        $this->logMessage($payload);

        return new SentMessage($payload);
    }
}
