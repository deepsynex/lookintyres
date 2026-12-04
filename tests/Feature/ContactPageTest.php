<?php

/*
| Public website: /contact-us (content of lookintyre.com/contact-us, new design). The form saves
| the enquiry in hdweb_enquiry and emails it to ENQUIRY_ADMIN_EMAIL (config site.enquiry_email).
*/

use App\Mail\EnquiryMail;
use App\Models\Enquiry;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;

beforeEach(function () {
    Mail::fake();
    config(['site.enquiry_email' => 'admin@lookintyre.test']);
});

$valid = fn (array $override = []) => array_merge([
    'first_name' => 'Ahmed', 'last_name' => 'Khan', 'email' => 'ahmed@garage.test',
    'phone' => '+971 50 123 4567', 'message' => 'Do you have 205/45R17 in stock?',
], $override);

it('shows the form and the contact details (no map, no WhatsApp button)', function () {
    $this->get('/contact-us')->assertOk()
        ->assertSee('Get In')->assertSee('First Name')->assertSee('Last Name')->assertSee('Email')->assertSee('Phone')
        ->assertSee('Comment')->assertSee('Send Message')->assertSee('Contact details')->assertSee('Phone (SHJ)')
        ->assertSee('info@lookintyre.com')->assertSee('+971 6 539 5929')->assertSee(config('site.contact.address'))
        ->assertDontSee('<iframe', false)->assertDontSee('WhatsApp us')
        ->assertSee('name="_token"', false);
});

it('creates the hdweb_enquiry table exactly as specified', function () {
    expect(Schema::getColumnListing('hdweb_enquiry'))->toEqualCanonicalizing([
        'enquiry_id', 'name', 'email', 'number', 'enquiry_for', 'message', 'status', 'created_at', 'updated_at',
        'form_type', 'model', 'make', 'year', 'spec', 'current_insurance', 'vehicle', 'tyre_size', 'city',
        'created_by', 'updated_by', // added later (null = website visitor, else the admin who changed it)
    ])->and(collect(Schema::getIndexes('hdweb_enquiry'))->pluck('name')->all())
        ->toContain('idx_hdweb_email', 'idx_hdweb_status', 'idx_hdweb_created_at', 'idx_hdweb_form_type');
});

it('saves the enquiry and emails it to the admin address from .env', function () use ($valid) {
    $this->post('/contact-us', $valid())->assertRedirect(route('contact').'#get-in-touch')
        ->assertSessionHas('contact_sent');

    $enquiry = Enquiry::query()->sole();
    expect($enquiry->only(['name', 'email', 'number', 'enquiry_for', 'message', 'status', 'form_type']))->toBe([
        'name' => 'Ahmed Khan', 'email' => 'ahmed@garage.test', 'number' => '+971 50 123 4567',
        'enquiry_for' => 'Contact Us', 'message' => 'Do you have 205/45R17 in stock?', 'status' => 0, 'form_type' => 'contact_us',
    ])->and($enquiry->created_at)->not->toBeNull();

    Mail::assertQueued(EnquiryMail::class, fn (EnquiryMail $mail) => $mail->hasTo('admin@lookintyre.test')
        && $mail->hasReplyTo('ahmed@garage.test')
        && $mail->enquiry->is($enquiry));
});

it('sends to several admin addresses when ENQUIRY_ADMIN_EMAIL lists them', function () use ($valid) {
    config(['site.enquiry_email' => 'one@lookintyre.test, two@lookintyre.test']);
    $this->post('/contact-us', $valid())->assertRedirect();

    Mail::assertQueued(EnquiryMail::class, fn (EnquiryMail $mail) => $mail->hasTo('one@lookintyre.test') && $mail->hasTo('two@lookintyre.test'));
});

it('keeps the enquiry when the email cannot be queued', function () use ($valid) {
    Mail::shouldReceive('to')->andThrow(new RuntimeException('mail server down'));
    $this->post('/contact-us', $valid())->assertSessionHas('contact_sent');
    expect(Enquiry::query()->count())->toBe(1);
});

it('rejects a missing name, a bad email, a bad phone and an empty comment', function () use ($valid) {
    $this->post('/contact-us', $valid(['first_name' => '', 'email' => 'not-an-email', 'phone' => 'abc', 'message' => '']))
        ->assertSessionHasErrors(['first_name', 'email', 'phone', 'message']);
    expect(Enquiry::query()->count())->toBe(0);
    Mail::assertNothingQueued();
});

it('ignores bots that fill the hidden field', function () use ($valid) {
    $this->post('/contact-us', $valid(['website' => 'http://spam.test']))->assertSessionHas('contact_sent');
    expect(Enquiry::query()->count())->toBe(0);
    Mail::assertNothingQueued();
});

it('allows at most 5 messages a minute from one visitor', function () use ($valid) {
    foreach (range(1, 5) as $i) {
        $this->post('/contact-us', $valid())->assertRedirect();
    }
    $this->post('/contact-us', $valid())->assertTooManyRequests();
    expect(Enquiry::query()->count())->toBe(5);
});

it('renders the branded email (HTML and plain text) with the customer\'s details', function () use ($valid) {
    $this->post('/contact-us', $valid());
    $mail = new EnquiryMail(Enquiry::query()->sole(), '203.0.113.9');

    expect($mail->render())->toContain('New enquiry from Ahmed Khan')->toContain('ahmed@garage.test')
        ->toContain('+971 50 123 4567')->toContain('Do you have 205/45R17 in stock?')->toContain('Reply to Ahmed Khan')
        ->toContain('src="data:image/png;base64,')->toContain('203.0.113.9'); // preview: logo inline; sent mail: cid (see below)
    expect($mail->envelope()->subject)->toStartWith('New enquiry #')->toEndWith('from Ahmed Khan');

    $text = view('mail.enquiry-text', ['e' => $mail->enquiry, 'rows' => ['Name' => 'Ahmed Khan'], 'received' => 'now', 'ip' => null])->render();
    expect($text)->toContain('Name: Ahmed Khan')->toContain('Do you have 205/45R17 in stock?');
});

it('links Contact Us in the menu, footer and "Find A Dealer" to the new page', function () {
    $this->get('/')->assertSee('href="'.route('contact').'"', false)->assertDontSee('href="#contact"', false);
    $this->get('/contact-us')->assertSee('aria-current="page" class="relative py-6 text-orange', false);
});

it('copies the enquiry to ENQUIRY_ADMIN_CC_EMAIL without repeating the To address', function () use ($valid) {
    config(['site.enquiry_email' => 'admin@lookintyre.test', 'site.enquiry_cc' => 'admin@lookintyre.test, sales@lookintyre.test , boss@lookintyre.test']);
    $this->post('/contact-us', $valid())->assertRedirect();

    Mail::assertQueued(EnquiryMail::class, fn (EnquiryMail $mail) => $mail->hasTo('admin@lookintyre.test')
        && $mail->hasCc('sales@lookintyre.test') && $mail->hasCc('boss@lookintyre.test')
        && ! $mail->hasCc('admin@lookintyre.test'));
});

it('embeds the logo in the sent email so it shows without loading images from the site', function () use ($valid) {
    $this->post('/contact-us', $valid());
    $mailer = (new Illuminate\Mail\MailManager(app()))->mailer('array'); // a real mailer (Mail::fake is on)
    $mailer->to('admin@lookintyre.test')->sendNow(new EnquiryMail(Enquiry::query()->sole()));

    $sent = $mailer->getSymfonyTransport()->messages()->last()->getOriginalMessage();
    $inline = collect($sent->getAttachments())->filter(fn ($part) => $part->getDisposition() === 'inline');

    expect($sent->getHtmlBody())->toContain('src="cid:')->not->toContain('/images/logo.png"')
        ->and($inline)->toHaveCount(1)
        ->and($inline->first()->getMediaType().'/'.$inline->first()->getMediaSubtype())->toBe('image/png');
});
