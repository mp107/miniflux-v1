<?php

require_once __DIR__.'/bootstrap.php';

// The locked PicoFeed release uses curly-brace string offsets, which PHP 8
// removed. Load the patched PHP 8 copy before Composer autoload can load the
// original class.
if (!class_exists('PicoFeed\\Client\\Url', false)) {
    require_once __DIR__.'/php8/PicoFeed/Client/Url.php';
}
