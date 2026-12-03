<?php

declare(strict_types=1);

namespace App\Services\Greeter;

interface GreeterInterface
{
    public function supports(\DateTimeInterface $now): bool;
    public function greet(string $name): string;
}
