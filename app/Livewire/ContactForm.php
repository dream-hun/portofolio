<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Mail;
use Livewire\Component;

class ContactForm extends Component
{
    public string $name = '';

    public string $email = '';

    public string $message = '';

    public bool $sent = false;

    public function submit(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'message' => ['required', 'string', 'min:10'],
        ]);

        Mail::raw(
            "New contact message from {$validated['name']} <{$validated['email']}>:\n\n{$validated['message']}",
            function ($mail) use ($validated): void {
                $mail->to(config('mail.from.address'))
                    ->subject('New portfolio contact from '.$validated['name']);
            }
        );

        $this->reset(['name', 'email', 'message']);
        $this->sent = true;
    }

    public function render()
    {
        return view('livewire.contact-form');
    }
}
