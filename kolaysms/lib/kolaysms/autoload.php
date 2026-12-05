<?php

/**
 * PSR-4 autoloader for the bundled KolaySms client (no Composer required at runtime).
 */
spl_autoload_register(static function ($class) {
    $prefix = 'KolaySms\\';
    if (0 !== strpos($class, $prefix)) {
        return;
    }
    $relative = str_replace('\\', '/', substr($class, strlen($prefix)));
    $file = __DIR__ . '/src/' . $relative . '.php';
    if (is_file($file)) {
        require $file;
    }
});
