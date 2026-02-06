<?php

declare(strict_types=1);

namespace Walu\Core;

abstract class Controller
{
    public function __construct(
        protected Request $request,
        protected View $view
    ) {
    }

    public function setView(View $view): void
    {
        $this->view = $view;
    }

    protected function render(string $template, array $data = [], int $status = 200): Response
    {
        $body = $this->view->render($template, $data);
        return Response::html($body, $status);
    }

    protected function json(array $data, int $status = 200): Response
    {
        return Response::json($data, $status);
    }

    protected function redirect(string $url, int $status = 302): Response
    {
        return Response::redirect($url, $status);
    }
}
