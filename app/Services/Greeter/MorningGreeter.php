<?php

declare(strict_types=1);

namespace App\Services\Greeter;

class MorningGreeter implements GreeterInterface
{
    /**
     * Morning: 05:00 to 11:59.
     */
    public function supports(\DateTimeInterface $now): bool
    {
        $hour = (int) $now->format('G');

        return $hour >= 5 && $hour < 12;
    }

    /**
     * Greet the given name.
     */
    public function greet(string $name): string
    {
        return "Good morning, $name";
    }
}
