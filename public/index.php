<?php

declare(strict_types=1);

use Wispr\Container;
use Wispr\ErrorCatalogue;
use Wispr\HttpError;
use Wispr\Kernel;
use Wispr\Request;

/**
 * The API front controller.
 *
 * Unlike the reference app, this one creates no Session and installs no CSRF
 * guard: a JSON API is stateless. There is no cookie to load, no token to
 * verify, and nothing to save at the end of the request. Adding a session
 * would be a decision about this application, not part of the skeleton.
 *
 * Clients should send `Accept: application/json` so framework failures (an
 * unknown route, a wrong verb) are rendered as JSON too.
 */
$path = (string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$file = realpath(__DIR__ . $path);

if ($file !== false && str_starts_with($file, __DIR__ . '/') && is_file($file)) {
    return false;
}

require dirname(__DIR__) . '/autoload.php';

$root = dirname(__DIR__);
$request = Request::fromGlobals();

$container = new Container();

try {
    if (getenv('APP_ENV') === 'dev') {
        $kernel = Kernel::discover((require $root . '/boot.php')['scan'], $container);
    } elseif (is_file($root . '/app.map.php')) {
        $kernel = Kernel::fromMap(require $root . '/app.map.php', $root, $container);
    } else {
        throw ErrorCatalogue::error('E_MAP_MISSING');
    }
} catch (HttpError $e) {
    // This application answers JSON, so its boot failures do too. A client
    // that sends no Accept header still gets a JSON body instead of HTML.
    $json = Request::create($request->method, $request->path, [], ['accept' => 'application/json']);
    Kernel::renderError($json, $e, getenv('APP_ENV') === 'dev')->send();

    return;
}

$kernel->handle($request)->send();
