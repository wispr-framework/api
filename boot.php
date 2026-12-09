<?php

declare(strict_types=1);

if (PHP_VERSION_ID < 80600) {
    $message = 'Wispr requires PHP 8.6 or newer, this is ' . PHP_VERSION . '.';

    // STDERR is defined in the CLI SAPI only. A web server that meets this
    // guard must answer a 500, not die of an undefined constant.
    if (PHP_SAPI === 'cli') {
        fwrite(STDERR, $message . PHP_EOL);
        exit(1);
    }

    http_response_code(500);
    header('Content-Type: text/plain; charset=utf-8');
    echo $message;
    exit;
}

/**
 * A JSON API application: no pages, no forms, no session. The kernel is the
 * only dependency, and the map is the whole surface.
 *
 * `autoload` is what the code may reference; `scan` is what the map reads.
 */
// Two homes for the kernel, and the app should not care which: beside this
// repository while it is the workshop, under vendor/ once Composer installed
// `wispr/core`. Copying this folder to start a project must not need an edit.
$kernel = dirname(__DIR__, 2) . '/src/';

if (!is_dir($kernel)) {
    $kernel = __DIR__ . '/vendor/wispr/core/src/';
}

return [
    'autoload' => [
        'App\\' => __DIR__ . '/app/',
        'Wispr\\' => $kernel,
    ],
    'scan' => [
        'App\\' => __DIR__ . '/app/',
    ],
];
