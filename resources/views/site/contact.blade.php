@extends('site.layout', ['active' => 'contact'])

@section('title', 'Contact Us — Look In Tyres')
@section('description', 'Get in touch with Look in Tyres Trading LLC, Al Nahda, Sharjah: tyre availability, brands, pricing and delivery support.')

@php
    // Content: lookintyre.com/contact-us (same form and details, new design). Details from config/site.php.
    $phoneHref = 'tel:'.preg_replace('/[^0-9+]/', '', $contact['phone']);
    $whatsappHref = 'https://api.whatsapp.com/send?phone='.preg_replace('/\D/', '', $contact['whatsapp'] ?? '')
        .'&text='.rawurlencode('I am contacting via www.lookintyre.com for our tyre business. I would like to connect regarding tyre availability, brands, pricing, and delivery support.');

    $glass = 'rounded-3xl border border-white/80 bg-white/70 shadow-[0_30px_60px_-20px_rgb(0_0_0/0.25),inset_0_1px_0_rgb(255_255_255/0.9)] ring-1 ring-black/5 backdrop-blur-xl';
    $input = 'block w-full rounded-xl border-0 bg-white px-4 py-3 text-[15px] text-ink shadow-sm ring-1 ring-black/10 transition placeholder:text-body/40 focus:outline-none focus:ring-2 focus:ring-orange';
    $label = 'mb-1.5 block text-sm font-semibold text-ink';
    $fields = [
        // [name, label, type, extra attributes, full width?]
        ['first_name', 'First Name', 'text', 'autocomplete="given-name" required maxlength="60"', false],
        ['last_name', 'Last Name', 'text', 'autocomplete="family-name" maxlength="60"', false],
        ['email', 'Email', 'email', 'autocomplete="email" required maxlength="120"', false],
        ['phone', 'Phone', 'tel', 'autocomplete="tel" inputmode="tel" maxlength="20" pattern="\+?[0-9][0-9 \-]{5,18}[0-9]" title="Digits only, with an optional + at the start (e.g. +971 50 123 4567)"', false],
    ];
@endphp

@section('content')
{{-- ============================== HERO ============================== --}}
<section class="relative isolate overflow-hidden bg-navy">
    <div aria-hidden="true" class="absolute inset-0 -z-30 bg-linear-to-br from-navy-deep via-navy to-navy-light"></div>
    <div data-hero-bg aria-hidden="true" class="absolute inset-0 -z-20">
        <div class="absolute -right-24 inset-y-0 w-44 -skew-x-[18deg] bg-[#2a2a2a] bg-[linear-gradient(135deg,rgb(205_205_205/0.16)_25%,transparent_25%),linear-gradient(225deg,rgb(205_205_205/0.16)_25%,transparent_25%)] bg-size-[22px_22px] sm:-right-10"></div>
        <div class="absolute inset-y-0 right-[60px] w-3 -skew-x-[18deg] bg-orange sm:right-[130px]"></div>
        <div class="absolute inset-y-0 left-0 w-2/3 bg-[radial-gradient(rgb(205_205_205/0.12)_1.2px,transparent_1.6px)] bg-size-[10px_10px] [mask-image:radial-gradient(ellipse_at_30%_40%,black,transparent_70%)]"></div>
    </div>
    <div data-depth="-60" aria-hidden="true" class="absolute -right-24 top-10 -z-10 size-[420px] rounded-full bg-orange/30 blur-3xl"></div>

    <div class="mx-auto max-w-7xl px-4 pb-36 pt-16 sm:px-6 sm:pb-44 sm:pt-20 lg:px-8 lg:pb-48 lg:pt-24">
        <h1 data-hero-line class="font-heading text-5xl font-bold tracking-tight text-white sm:text-6xl lg:text-7xl">Contact <span class="text-yellow">us</span></h1>
        <div data-hero-bar class="mt-5 h-1 w-20 origin-left rounded-full bg-orange"></div>
    </div>

    <svg class="absolute inset-x-0 bottom-0 h-16 w-full sm:h-24 lg:h-28" viewBox="0 0 1440 120" preserveAspectRatio="none" aria-hidden="true">
        <path d="M0,26 C420,78 980,96 1440,30 L1440,120 L0,120 Z" fill="#DF0024"/>
        <path d="M0,54 C460,104 1000,106 1440,30 L1440,120 L0,120 Z" fill="#f6f6f7"/>
    </svg>
</section>

{{-- ============================== FORM + DETAILS ============================== --}}
<section class="relative isolate flow-root overflow-x-clip bg-[#f6f6f7] pb-16">
    <div data-depth="-50" aria-hidden="true" class="absolute -left-40 top-40 -z-10 size-[460px] rounded-full bg-orange/15 blur-3xl"></div>
    <div data-depth="-30" aria-hidden="true" class="absolute -right-32 top-2/3 -z-10 size-[420px] rounded-full bg-mist/70 blur-3xl"></div>

    <div class="relative z-10 mx-auto -mt-28 grid max-w-7xl gap-6 px-4 sm:-mt-32 sm:px-6 lg:grid-cols-[1.45fr_1fr] lg:px-8">
        {{-- Get In Touch --}}
        <div data-reveal="tilt" id="get-in-touch" class="scroll-mt-24">
            <div class="h-full p-6 sm:p-9 {{ $glass }}">
                <div class="flex items-center gap-4">
                    <span class="flex gap-1.5" aria-hidden="true">
                        <span class="h-9 w-3 -skew-x-[24deg] rounded-sm bg-orange"></span>
                        <span class="h-9 w-3 -skew-x-[24deg] rounded-sm bg-orange"></span>
                    </span>
                    <h2 class="font-heading text-3xl font-bold text-ink sm:text-4xl">Get In <span class="text-orange">Touch</span></h2>
                </div>

                @if (session('contact_sent'))
                    <div role="status" class="mt-6 flex items-start gap-3 rounded-2xl bg-emerald-50 p-4 text-[15px] text-emerald-800 ring-1 ring-emerald-200">
                        <i class="fi fi-rr-check-circle mt-0.5 text-lg" aria-hidden="true"></i><span>{{ session('contact_sent') }}</span>
                    </div>
                @endif
                @if (session('contact_error'))
                    <div role="alert" class="mt-6 rounded-2xl bg-orange/10 p-4 text-[15px] text-orange-dark ring-1 ring-orange/30">{{ session('contact_error') }}</div>
                @endif

                <form method="POST" action="{{ route('contact.send') }}" class="mt-7 grid gap-5 sm:grid-cols-2" novalidate>
                    @csrf
                    @foreach ($fields as [$name, $text, $type, $attrs, $full])
                        <div @class(['sm:col-span-2' => $full])>
                            <label for="{{ $name }}" class="{{ $label }}">{{ $text }}</label>
                            <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($name) }}" {!! $attrs !!}
                                @error($name) aria-invalid="true" aria-describedby="{{ $name }}-error" @enderror
                                class="{{ $input }} @error($name) ring-2 ring-orange @enderror">
                            @error($name)<p id="{{ $name }}-error" class="mt-1.5 text-sm text-orange-dark">{{ $message }}</p>@enderror
                        </div>
                    @endforeach

                    <div class="sm:col-span-2">
                        <label for="message" class="{{ $label }}">Comment</label>
                        <textarea id="message" name="message" rows="5" required maxlength="3000"
                            @error('message') aria-invalid="true" aria-describedby="message-error" @enderror
                            class="{{ $input }} resize-y @error('message') ring-2 ring-orange @enderror">{{ old('message') }}</textarea>
                        @error('message')<p id="message-error" class="mt-1.5 text-sm text-orange-dark">{{ $message }}</p>@enderror
                    </div>

                    {{-- honeypot: hidden from people, bots fill it in --}}
                    <div aria-hidden="true" class="absolute -left-[9999px] size-px overflow-hidden">
                        <label for="website">Website</label>
                        <input id="website" name="website" type="text" tabindex="-1" autocomplete="off">
                    </div>

                    <div class="sm:col-span-2">
                        <button type="submit" class="inline-flex items-center gap-3 rounded-full bg-orange px-8 py-3.5 font-heading text-lg font-semibold text-white shadow-lg shadow-orange/30 transition hover:-translate-y-0.5 hover:bg-orange-dark focus:outline-none focus-visible:ring-4 focus-visible:ring-orange/30">
                            Send Message
                            <i class="fi fi-rr-paper-plane text-base" aria-hidden="true"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Contact details --}}
        <div data-reveal="tilt">
            <aside class="relative isolate flex h-full flex-col overflow-hidden rounded-3xl bg-linear-to-br from-navy-light via-navy to-navy-deep p-7 text-white shadow-[0_30px_60px_-20px_rgb(0_0_0/0.5)] sm:p-9">
                <div aria-hidden="true" class="absolute -right-16 -top-16 -z-10 size-64 rounded-full bg-orange/30 blur-3xl"></div>
                <div aria-hidden="true" class="absolute inset-y-0 right-0 -z-10 w-2/3 bg-[radial-gradient(rgb(205_205_205/0.14)_1.2px,transparent_1.6px)] bg-size-[9px_9px] [mask-image:radial-gradient(ellipse_at_70%_40%,black,transparent_70%)]"></div>

                <h2 class="font-heading text-2xl font-bold sm:text-3xl">Contact details</h2>
                <div class="mt-3 h-1 w-14 rounded-full bg-orange"></div>

                <dl class="mt-7 space-y-6">
                    @foreach ([
                        ['fi-rr-marker', 'Address', $contact['address'], null],
                        ['fi-rr-envelope', 'Email', $contact['email'], 'mailto:'.$contact['email']],
                        ['fi-rr-phone-call', 'Phone (SHJ)', $contact['phone'], $phoneHref],
                    ] as [$iconClass, $term, $value, $href])
                        <div class="flex gap-4">
                            <dt class="shrink-0"><span class="grid size-12 place-items-center rounded-2xl bg-white/10 text-xl text-yellow ring-1 ring-white/15"><i class="fi {{ $iconClass }}" aria-hidden="true"></i></span><span class="sr-only">{{ $term }}</span></dt>
                            <dd>
                                <p aria-hidden="true" class="text-xs font-semibold uppercase tracking-[0.16em] text-white/60">{{ $term }}</p>
                                @if ($href)
                                    <a href="{{ $href }}" class="mt-1 inline-block text-[15px] font-medium transition hover:text-yellow">{{ $value }}</a>
                                @else
                                    <p class="mt-1 text-[15px] font-medium leading-relaxed">{{ $value }}</p>
                                @endif
                            </dd>
                        </div>
                    @endforeach
                </dl>

                @if (! empty($contact['whatsapp']))
                    <a href="{{ $whatsappHref }}" target="_blank" rel="noopener" class="mt-8 inline-flex items-center justify-center gap-3 self-start rounded-full bg-[#25D366] px-6 py-3 font-heading text-lg font-semibold text-white shadow-lg shadow-black/30 transition hover:-translate-y-0.5 hover:brightness-95">
                        <i class="fi fi-brands-whatsapp text-xl" aria-hidden="true"></i> WhatsApp us
                    </a>
                @endif

                <div class="mt-auto pt-9">
                    <p class="font-heading text-lg font-semibold">Follow us</p>
                    <ul class="mt-3 flex gap-3">
                        @foreach (['fi-brands-facebook' => 'Facebook', 'fi-brands-twitter' => 'Twitter', 'fi-brands-instagram' => 'Instagram', 'fi-brands-linkedin' => 'LinkedIn'] as $iconClass => $network)
                            <li><a href="#" aria-label="{{ $network }}" class="grid size-11 place-items-center rounded-full bg-white/10 text-lg ring-1 ring-white/15 transition hover:-translate-y-0.5 hover:bg-orange"><i class="fi {{ $iconClass }}" aria-hidden="true"></i></a></li>
                        @endforeach
                    </ul>
                </div>
            </aside>
        </div>
    </div>

</section>
@endsection
