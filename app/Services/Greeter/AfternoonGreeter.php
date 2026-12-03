<?php

declare(strict_types=1);

namespace App\Services\Greeter;

class AfternoonGreeter implements GreeterInterface
{
    /**
     * Afternoon: 12:00 to 17:59.
     */
    public function supports(\DateTimeInterface $now): bool
    {
        $hour = (int) $now->format('G');

        return $hour >= 12 && $hour < 18;
    }

    /**
     * Greet the given name.
     */
    public function greet(string $name): string
    {
        return "Good afternoon, $name";
    }
}
