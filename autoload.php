<?php

declare(strict_types=1);

$boot = require __DIR__ . '/boot.php';
$prefixes = $boot['autoload'];

spl_autoload_register(static function (string $class) use ($prefixes): void {
    foreach ($prefixes as $prefix => $dir) {
        if (!str_starts_with($class, $prefix)) {
            continue;
        }

        $file = $dir . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';

        if (is_file($file)) {
            require_once $file;

            return;
        }
    }
});

// The kernel's helpers sit beside the classes it declares, wherever boot.php
// found the kernel: the workshop or vendor/wispr/core.
require $prefixes['Wispr\\'] . 'helpers.php';

// The app owns its dependencies. Copied as a standalone project, vendor/ is
// right here; inside the workshop, it is at the repository root.
$vendor = is_file(__DIR__ . '/vendor/autoload.php')
    ? __DIR__ . '/vendor/autoload.php'
    : dirname(__DIR__, 2) . '/vendor/autoload.php';

if (is_file($vendor)) {
    require_once $vendor;
}
