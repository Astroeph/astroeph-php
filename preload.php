<?php

/**
 * For web servers: lets this package use FFI while it stays off for all other
 * code. In php.ini: opcache.preload=/path/to/astroeph/preload.php
 */

declare(strict_types=1);

foreach (glob(__DIR__ . '/src/*.php') ?: [] as $file) {
    require_once $file;
}
