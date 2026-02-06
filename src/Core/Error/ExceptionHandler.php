<?php

declare(strict_types=1);

namespace Walu\Core\Error;

use Throwable;
use Walu\Core\Config;
use Walu\Core\Exceptions\HttpException;
use Walu\Bridge\Laravel\Validation\ValidationException;
use Walu\Core\Logger;
use Walu\Core\Response;
use Walu\Core\View;
use Walu\Core\Error\DebugExceptionRenderer;

final class ExceptionHandler
{
    public function __construct(
        private Config $config,
        private Logger $logger,
        private View $view
    ) {
    }

    public function handle(Throwable $e): Response
    {
        $debug = (bool) $this->config->get('app.debug', false);
        $status = $e instanceof HttpException ? $e->getCode() : ($e instanceof ValidationException ? $e->status : 500);
        $status = $status >= 400 ? $status : 500;
        $traceId = bin2hex(random_bytes(8));

        $this->logger->error($e->getMessage(), [
            'status' => $status,
            'trace_id' => $traceId,
            'file' => $e->getFile(),
            'line' => $e->getLine(),
            'trace' => $e->getTraceAsString(),
        ]);

        if ($debug) {
            $renderer = new DebugExceptionRenderer(BASE_PATH);
            $body = $renderer->render($e, $traceId);
            return Response::html($body, $status);
        }

        $view = match ($status) {
            401, 403 => 'errors/403',
            404 => 'errors/404',
            default => 'errors/500',
        };
        $body = $this->view->render($view, [
            'message' => $e->getMessage(),
            'status' => $status,
            'trace_id' => $traceId,
        ]);

        return Response::html($body, $status);
    }
}
