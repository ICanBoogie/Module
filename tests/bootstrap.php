<?php

namespace Test\ICanBoogie;

use function ICanBoogie\boot;
use function ob_start;

use const DIRECTORY_SEPARATOR;

const SANDBOX = __DIR__ . DIRECTORY_SEPARATOR . 'sandbox' . DIRECTORY_SEPARATOR;

chdir(__DIR__);

require __DIR__ . '/../vendor/autoload.php';

ob_start(); // Prevents PHPUnit from sending headers

boot();
