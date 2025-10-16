<?php
// This file is intentionally simple: copy config.sample.php -> config.php and edit values.
if (!file_exists(__DIR__ . '/config.local.php')) {
    // Allow either config.local.php or config.sample.php
    if (file_exists(__DIR__ . '/config.sample.php')) {
        $cfg = require __DIR__ . '/config.sample.php';
    } else {
        die('Missing config.php. Please create config.local.php from config.sample.php');
    }
} else {
    $cfg = require __DIR__ . '/config.local.php';
}
return $cfg;
