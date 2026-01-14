<?php

/**
 * Laravel - Proxy to public/index.php
 */

// Set the public path
$publicPath = __DIR__.'/public';

// Change to public directory
chdir($publicPath);

// Include the front controller
require_once $publicPath.'/index.php';
