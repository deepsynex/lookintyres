<?php

/* Public website: /contact-us (content of lookintyre.com/contact-us, new design) and its form. */

use App\Mail\ContactMessageMail;
use Illuminate\Support\Facades\Mail;

beforeEach(fn () => Mail::fake());

$valid = fn (array $override = []) => array_merge([
    'first_name' => 'Ahmed', 'last_name' => 'Khan', 'email' => 'ahmed@garage.test',
    'phone' => '+971 50 123 4567', 'message' => 'Do you have 205/45R17 in stock?',
], $override);

it('shows the form and the contact details (no map)', function () {
    $this->get('/contact-us')->assertOk()
        ->assertSee('Get In')->assertSee('First Name')->assertSee('Last Name')->assertSee('Email')->assertSee('Phone')
        ->assertSee('Comment')->assertSee('Send Message')->assertSee('Contact details')->assertSee('Phone (SHJ)')
        ->assertSee(config('site.contact.address'))->assertSee(config('site.contact.email'))
        ->assertSee('api.whatsapp.com/send?phone=97165505045', false)
        ->assertDontSee('<iframe', false)
        ->assertSee('name="_token"', false);
});

it('emails the message to the company inbox with the visitor as reply-to', function () use ($valid) {
    $this->post('/contact-us', $valid())->assertRedirect(route('contact').'#get-in-touch')
        ->assertSessionHas('contact_sent');

    Mail::assertQueued(ContactMessageMail::class, function (ContactMessageMail $mail) {
        return $mail->hasTo(config('site.contact.email'))
            && $mail->hasReplyTo('ahmed@garage.test')
            && $mail->data['message'] === 'Do you have 205/45R17 in stock?';
    });
    $this->followingRedirects()->get(route('contact'))->assertOk();
});

it('rejects a missing name, a bad email, a bad phone and an empty comment', function () use ($valid) {
    $this->post('/contact-us', $valid(['first_name' => '', 'email' => 'not-an-email', 'phone' => 'abc', 'message' => '']))
        ->assertSessionHasErrors(['first_name', 'email', 'phone', 'message']);
    Mail::assertNothingQueued();
});

it('ignores bots that fill the hidden field', function () use ($valid) {
    $this->post('/contact-us', $valid(['website' => 'http://spam.test']))->assertSessionHas('contact_sent');
    Mail::assertNothingQueued();
});

it('allows at most 5 messages a minute from one visitor', function () use ($valid) {
    foreach (range(1, 5) as $i) {
        $this->post('/contact-us', $valid())->assertRedirect();
    }
    $this->post('/contact-us', $valid())->assertTooManyRequests();
    Mail::assertQueuedCount(5);
});

it('links Contact Us in the menu, footer and "Find A Dealer" to the new page', function () {
    $this->get('/')->assertSee('href="'.route('contact').'"', false)->assertDontSee('href="#contact"', false);
    $this->get('/contact-us')->assertSee('aria-current="page" class="relative py-6 text-orange', false);
});

it('renders the email with the visitor\'s details', function () use ($valid) {
    $html = (new ContactMessageMail($valid(), '203.0.113.9'))->render();
    expect($html)->toContain('Ahmed Khan')->toContain('ahmed@garage.test')->toContain('+971 50 123 4567')
        ->toContain('Do you have 205/45R17 in stock?')->toContain('203.0.113.9');
});
