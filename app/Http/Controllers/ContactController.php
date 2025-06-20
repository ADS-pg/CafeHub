<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactFormNotification;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function showForm(): View
    {
        return view('contact');
    }

    public function submitForm(Request $request): RedirectResponse
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'contact_info' => 'required|string|max:255',
            'message' => 'required|string|max:5000',                
        ]);

        $message = ContactMessage::create($validatedData);

        try {
            Mail::to('agafonovvdmitriy@yandex.ru')->send(new ContactFormNotification($message->toArray()));
        } catch (\Exception $e) {
            Log::error('Mail sending failed: ' . $e->getMessage());
        }

        return redirect()->back()->with('success', 'Спасибо за обращение! Мы скоро с вами свяжемся.');
    }
}