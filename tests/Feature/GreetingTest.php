<?php

namespace Tests\Feature;

use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class GreetingTest extends TestCase
{
    public function test_it_shows_the_form_without_a_greeting(): void
    {
        $this->get('/')->assertInertia(fn (Assert $page) => $page
            ->component('Greeting')
            ->where('greeting', null));
    }

    public function test_it_greets_the_submitted_name(): void
    {
        $this->followingRedirects()
            ->post('/greeting', ['name' => 'Taro'])
            ->assertInertia(fn (Assert $page) => $page
                ->component('Greeting')
                ->where('greeting', 'hello Taro'));
    }

    public function test_the_name_is_required(): void
    {
        $this->post('/greeting', ['name' => ''])->assertSessionHasErrors('name');
    }
}
