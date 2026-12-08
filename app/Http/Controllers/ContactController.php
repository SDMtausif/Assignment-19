<?php

namespace App\\Http\\Controllers;

use App\\Models\\ContactMessage;
use Illuminate\\Http\\RedirectResponse;
use Illuminate\\Http\\Request;

class ContactController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
            'subject' => ['nullable', 'string', 'max:180'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
        ]);

        ContactMessage::create($validated);

        return back()->with('success', 'Thank you! Your message has been received.');
    }
}
