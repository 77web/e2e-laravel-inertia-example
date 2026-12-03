<?php

namespace Tests\Feature;

use Illuminate\Support\Carbon;
use Inertia\Testing\AssertableInertia as Assert;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class GreetingTest extends TestCase
{
    public function test_it_shows_the_form_without_a_greeting(): void
    {
        $this->get('/')->assertInertia(fn (Assert $page) => $page
            ->component('Greeting')
            ->where('greeting', null));
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function greetings(): array
    {
        return [
            'morning' => ['09:00', 'Good morning, Taro'],
            'afternoon' => ['15:00', 'Good afternoon, Taro'],
            'evening' => ['20:00', 'Good evening, Taro'],
            'late night' => ['02:00', 'Zzz... Taro'],
        ];
    }

    #[DataProvider('greetings')]
    public function test_it_greets_the_submitted_name_for_the_time_in_tokyo(string $time, string $expected): void
    {
        Carbon::setTestNow(Carbon::parse("2026-12-03 {$time}", 'Asia/Tokyo'));

        $this->followingRedirects()
            ->post('/greeting', ['name' => 'Taro'])
            ->assertInertia(fn (Assert $page) => $page
                ->component('Greeting')
                ->where('greeting', $expected));
    }

    public function test_it_uses_tokyo_time_rather_than_utc(): void
    {
        // 23:30 UTC is 08:30 the next morning in Tokyo; UTC alone would pick ZzzGreeter.
        Carbon::setTestNow(Carbon::parse('2026-12-03 23:30', 'UTC'));

        $this->followingRedirects()
            ->post('/greeting', ['name' => 'Taro'])
            ->assertInertia(fn (Assert $page) => $page
                ->where('greeting', 'Good morning, Taro'));
    }

    public function test_the_name_is_required(): void
    {
        $this->post('/greeting', ['name' => ''])->assertSessionHasErrors('name');
    }
}
