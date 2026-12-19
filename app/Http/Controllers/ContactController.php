<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function create(): View
    {
        return view('contact.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'subject' => ['required', 'string', 'max:160'],
            'message' => ['required', 'string', 'max:5000'],
        ], [
            'name.required' => 'Palun täida nimi.',
            'email.required' => 'Palun täida e-posti aadress.',
            'email.email' => 'Palun sisesta kehtiv e-posti aadress.',
            'subject.required' => 'Palun täida teema.',
            'message.required' => 'Palun kirjuta sõnum.',
        ]);

        ContactMessage::create([
            ...$validated,
            'user_id' => $request->user()?->id,
        ]);

        return redirect()->route('contact.create')->with('status', 'Aitäh! Sinu sõnum on saadetud.');
    }
}
