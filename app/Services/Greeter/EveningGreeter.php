<?php

declare(strict_types=1);

namespace App\Services\Greeter;

class EveningGreeter implements GreeterInterface
{
    /**
     * Evening: 18:00 to 22:59.
     */
    public function supports(\DateTimeInterface $now): bool
    {
        $hour = (int) $now->format('G');

        return $hour >= 18 && $hour < 23;
    }

    /**
     * Greet the given name.
     */
    public function greet(string $name): string
    {
        return "Good evening, $name";
    }
}
