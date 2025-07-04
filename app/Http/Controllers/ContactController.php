<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactFormNotification;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function submitForm(Request $request): RedirectResponse
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'contact_info' => [
                'required',
                'string',
                'max:255',
                function ($attribute, $value, $fail) {
                    if (!filter_var($value, FILTER_VALIDATE_EMAIL) && !preg_match('/^\+79\d{9}$/', $value)) {
                        $fail('Поле :attribute должно быть валидным email или номером телефона в формате +79991234567.');
                    }
                },
            ],
            'message' => 'required|string|max:5000',
        ]);

        $message = ContactMessage::create($validatedData);

        $recipientEmail = Setting::where('key', 'contact_form_email')->value('value');

        if (empty($recipientEmail)) {
            $recipientEmail = config('mail.from.address');
        }

        try {
            Mail::to($recipientEmail)->send(new ContactFormNotification($message->toArray()));
        } catch (\Exception $e) {
            Log::error('Mail sending failed: ' . $e->getMessage());
        }

        return redirect()->back()->with('success', 'Спасибо за обращение! Мы скоро с вами свяжемся.');
    }
}