<?php

namespace App\Http\Controllers;

use App\Filament\Support\PhoneField;
use App\Mail\EnquiryMail;
use App\Models\Enquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Throwable;

/** Look In Tyres public website: home "/", "/about-us", "/services", "/all-brands" (products) and "/contact-us". Dealers sign in at /login. */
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
     * Contact Us form: saves the enquiry in hdweb_enquiry (form_type "contact_us", status 0 = new)
     * and emails it to the admin (config site.enquiry_email = ENQUIRY_ADMIN_EMAIL) with the customer
     * as reply-to. Max 5 a minute per visitor (route throttle); bots that fill the hidden "website"
     * field get the normal thank-you but nothing is saved or sent.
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
        // 1. save the enquiry (hdweb_enquiry) — kept even if the email below fails
        $enquiry = Enquiry::query()->create([
            'name' => trim($data['first_name'].' '.($data['last_name'] ?? '')),
            'email' => $data['email'],
            'number' => $data['phone'] ?? null,
            'enquiry_for' => 'Contact Us',
            'message' => $data['message'],
            'status' => Enquiry::STATUS_NEW,
            'form_type' => Enquiry::FORM_CONTACT_US,
        ]);

        // 2. email the admin (ENQUIRY_ADMIN_EMAIL in .env; several = comma-separated) + CC
        $list = fn (?string $value) => array_values(array_unique(array_filter(array_map('trim', explode(',', (string) $value)))));
        $to = $list(config('site.enquiry_email'));
        $cc = array_values(array_diff($list(config('site.enquiry_cc')), $to)); // CC (ENQUIRY_ADMIN_CC_EMAIL), not repeating To
        try {
            Mail::to($to)->cc($cc)->queue(new EnquiryMail($enquiry, $request->ip()));
        } catch (Throwable $e) {
            report($e);
            Log::warning('[contact] enquiry saved but the email was not queued', ['enquiry_id' => $enquiry->enquiry_id]);
        }

        return redirect()->to(route('contact').'#get-in-touch')
            ->with('contact_sent', 'Thank you, '.$data['first_name'].'! Your message has been sent. We will get back to you soon.');
    }
}
