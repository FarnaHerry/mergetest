<?php

declare(strict_types=1);

final class Greeting
{
    public function say(string $name): string
    {
        return "Hello, {$name}!";
    }
}
