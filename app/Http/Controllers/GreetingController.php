<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class GreetingController extends Controller
{
    /**
     * Show the greeting form, with the last greeting if one was flashed.
     */
    public function show(Request $request): Response
    {
        return Inertia::render('Greeting', [
            'greeting' => $request->session()->get('greeting'),
        ]);
    }

    /**
     * Validate the name and redirect back with "hello {name}".
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
        ]);

        return redirect()->route('greeting.show')
            ->with('greeting', "hello {$validated['name']}");
    }
}
