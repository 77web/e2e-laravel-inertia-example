<?php

declare(strict_types=1);

namespace App\Services\Greeter;

readonly class GreeterResolver
{
    /**
     * @param iterable<GreeterInterface> $greeters
     */
    public function __construct(
        private iterable $greeters,
    ) {
    }

    public function resolve(\DateTimeInterface $date): GreeterInterface
    {
        foreach ($this->greeters as $greeter) {
            if ($greeter->supports($date)) {
                return $greeter;
            }
        }

        throw new \LogicException('No greeter found');
    }
}
