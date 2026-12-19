<?php

declare(strict_types=1);

require_once __DIR__ . '/src/Greeting.php';

$greeting = new Greeting();

echo $greeting->say('GitHub') . PHP_EOL;
