<?php

namespace App\Http\Controllers;

use App\Filament\Support\PhoneField;
use App\Mail\ContactMessageMail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Throwable;

/** Look In Tyres public website: home "/", "/about", "/services", "/products" and "/contact-us". Dealers sign in at /login. */
class SiteController extends Controller
{
    public function home(): View
    {
        return view('site.home', ['contact' => config('site.contact')]);
    }

    public function about(): View
    {
        return view('site.about', ['contact' => config('site.contact')]);
    }

    public function services(): View
    {
        return view('site.services', ['contact' => config('site.contact')]);
    }

    public function products(): View
    {
        return view('site.products', ['contact' => config('site.contact')]);
    }

    public function contact(): View
    {
        return view('site.contact', ['contact' => config('site.contact')]);
    }

    /**
     * Contact Us form: emails the message to the company inbox (config site.contact.email), with
     * the visitor as reply-to. Max 5 a minute per visitor (route throttle); bots that fill the
     * hidden "website" field get the normal thank-you but nothing is sent.
     */
    public function sendContact(Request $request): RedirectResponse
    {
        if (filled($request->input('website'))) {
            return redirect()->to(route('contact').'#get-in-touch')->with('contact_sent', 'Thank you! Your message has been sent.');
        }

        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:60'],
            'last_name' => ['nullable', 'string', 'max:60'],
            'email' => ['required', 'email', 'max:120'],
            'phone' => ['nullable', 'string', 'max:20', 'regex:'.PhoneField::REGEX],
            'message' => ['required', 'string', 'min:5', 'max:3000'],
        ], [
            'phone.regex' => 'Enter a valid phone number: digits only, with an optional + at the start (e.g. +971 50 123 4567).',
        ], [
            'first_name' => 'first name', 'last_name' => 'last name', 'message' => 'comment',
        ]);
        try {
            Mail::to(config('site.contact.email'))->queue(new ContactMessageMail($data, $request->ip()));
        } catch (Throwable $e) {
            report($e);
            Log::warning('[contact] message not queued', ['email' => $data['email']]);

            return back()->withInput()->with('contact_error', 'Your message could not be sent right now. Please call or email us instead.');
        }

        return redirect()->to(route('contact').'#get-in-touch')
            ->with('contact_sent', 'Thank you, '.$data['first_name'].'! Your message has been sent. We will get back to you soon.');
    }
}
