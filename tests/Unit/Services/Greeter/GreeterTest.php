<?php

namespace Tests\Unit\Services\Greeter;

use App\Services\Greeter\AfternoonGreeter;
use App\Services\Greeter\EveningGreeter;
use App\Services\Greeter\GreeterInterface;
use App\Services\Greeter\GreeterResolver;
use App\Services\Greeter\MorningGreeter;
use App\Services\Greeter\ZzzGreeter;
use DateTimeImmutable;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class GreeterTest extends TestCase
{
    /**
     * @return list<GreeterInterface>
     */
    private static function greeters(): array
    {
        return [new MorningGreeter, new AfternoonGreeter, new EveningGreeter, new ZzzGreeter];
    }

    /**
     * @return array<string, array{string, class-string<GreeterInterface>}>
     */
    public static function boundaries(): array
    {
        return [
            'morning starts' => ['05:00', MorningGreeter::class],
            'morning ends' => ['11:59', MorningGreeter::class],
            'afternoon starts' => ['12:00', AfternoonGreeter::class],
            'afternoon ends' => ['17:59', AfternoonGreeter::class],
            'evening starts' => ['18:00', EveningGreeter::class],
            'evening ends' => ['22:59', EveningGreeter::class],
            'late night starts' => ['23:00', ZzzGreeter::class],
            'midnight' => ['00:00', ZzzGreeter::class],
            'late night ends' => ['04:59', ZzzGreeter::class],
        ];
    }

    /**
     * @param  class-string<GreeterInterface>  $expected
     */
    #[DataProvider('boundaries')]
    public function test_the_resolver_picks_the_expected_greeter(string $time, string $expected): void
    {
        $resolver = $this->app->make(GreeterResolver::class);

        $greeter = $resolver->resolve(new DateTimeImmutable("2026-12-03 {$time}"));

        $this->assertInstanceOf($expected, $greeter);
    }

    public function test_exactly_one_greeter_supports_every_minute_of_the_day(): void
    {
        $now = new DateTimeImmutable('2026-12-03 00:00');

        for ($minute = 0; $minute < 24 * 60; $minute++) {
            $at = $now->modify("+{$minute} minutes");
            $count = count(array_filter(self::greeters(), fn (GreeterInterface $g) => $g->supports($at)));

            $this->assertSame(1, $count, "at {$at->format('H:i')}");
        }
    }

    /**
     * @return array<string, array{GreeterInterface, string}>
     */
    public static function greetings(): array
    {
        return [
            'morning' => [new MorningGreeter, 'Good morning, Taro'],
            'afternoon' => [new AfternoonGreeter, 'Good afternoon, Taro'],
            'evening' => [new EveningGreeter, 'Good evening, Taro'],
            'late night' => [new ZzzGreeter, 'Zzz... Taro'],
        ];
    }

    #[DataProvider('greetings')]
    public function test_it_greets_the_name(GreeterInterface $greeter, string $expected): void
    {
        $this->assertSame($expected, $greeter->greet('Taro'));
    }
}
