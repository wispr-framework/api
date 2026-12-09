<?php

declare(strict_types=1);

namespace App\Health;

use Wispr\Map\Get;
use Wispr\Response;

/**
 * The smallest useful route: a probe a load balancer or a test can call
 * without touching storage.
 */
final class HealthController
{
    #[Get('/health')]
    public function show(): Response
    {
        return Response::json([
            'status' => 'ok',
            'time' => date(DATE_ATOM),
        ]);
    }
}
