<?php

declare(strict_types=1);

namespace App\Services\Greeter;

class ZzzGreeter implements GreeterInterface
{
    /**
     * Late night: 23:00 to 04:59.
     */
    public function supports(\DateTimeInterface $now): bool
    {
        $hour = (int) $now->format('G');

        return $hour >= 23 || $hour < 5;
    }

    /**
     * Greet the given name.
     */
    public function greet(string $name): string
    {
        return "Zzz... $name";
    }
}
