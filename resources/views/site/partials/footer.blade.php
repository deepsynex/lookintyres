{{-- Look In Tyres website footer (site layout + customer login page). --}}
@php($contact ??= config('site.contact'))
<footer id="contact" class="relative scroll-mt-20 bg-white">
    <svg class="block h-12 w-full sm:h-16 lg:h-20" viewBox="0 0 1440 100" preserveAspectRatio="none" aria-hidden="true">
        <path d="M0,40 C420,14 900,2 1440,8 L1440,100 L0,100 Z" fill="#DF0024"/>
        <path d="M0,74 C460,34 960,10 1440,8 L1440,100 L0,100 Z" fill="#1A1A1A"/>
    </svg>
    <div class="relative isolate overflow-hidden bg-footer text-white">
        <div class="absolute -bottom-10 right-0 -z-10 h-48 w-[480px] -skew-x-[24deg] bg-[linear-gradient(135deg,rgb(205_205_205/0.1)_25%,transparent_25%),linear-gradient(225deg,rgb(205_205_205/0.1)_25%,transparent_25%)] bg-size-[22px_22px] [mask-image:linear-gradient(to_left,black,transparent)]"></div>

        <div class="mx-auto grid max-w-7xl gap-10 px-4 pb-12 pt-6 sm:grid-cols-2 sm:px-6 lg:grid-cols-[1fr_1.2fr_2fr_auto] lg:px-8">
            <div data-reveal>
                <h4 class="font-heading text-xl font-semibold">Connect</h4>
                <div class="mt-5 flex items-center gap-5">
                    <a href="{{ config('site.social.facebook') }}" target="_blank" rel="noopener" aria-label="Facebook" class="transition hover:text-orange"><svg class="size-7" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M14 8V6.2c0-.9.2-1.4 1.6-1.4H18V1.2C17.6 1.1 16.2 1 14.6 1 11.2 1 9.6 3 9.6 6v2H6.5v3.8h3.1V23H14V11.8h3.3l.5-3.8H14Z"/></svg></a>
                    <a href="{{ config('site.social.instagram') }}" target="_blank" rel="noopener" aria-label="Instagram" class="transition hover:text-orange"><svg class="size-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="2.5" y="2.5" width="19" height="19" rx="5.5"/><circle cx="12" cy="12" r="4.3"/><circle cx="17.6" cy="6.4" r="1.1" fill="currentColor" stroke="none"/></svg></a>
                    <a href="{{ config('site.social.linkedin') }}" target="_blank" rel="noopener" aria-label="LinkedIn" class="transition hover:text-orange"><svg class="size-7" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M20.45 20.45h-3.56v-5.57c0-1.33-.03-3.04-1.85-3.04-1.85 0-2.14 1.45-2.14 2.94v5.67H9.35V9h3.41v1.56h.05c.48-.9 1.64-1.85 3.37-1.85 3.6 0 4.27 2.37 4.27 5.46v6.28ZM5.34 7.43a2.06 2.06 0 1 1 0-4.13 2.06 2.06 0 0 1 0 4.13ZM7.12 20.45H3.56V9h3.56v11.45ZM22.22 0H1.77C.79 0 0 .77 0 1.73v20.54C0 23.23.79 24 1.77 24h20.45c.98 0 1.78-.77 1.78-1.73V1.73C24 .77 23.2 0 22.22 0Z"/></svg></a>
                </div>
            </div>

            <div data-reveal>
                <h4 class="font-heading text-xl font-semibold">Quick Links</h4>
                <ul class="mt-5 space-y-2.5 text-[15px]">
                    @foreach (['About Us' => route('about'), 'Services' => route('services'), 'Products' => route('products'), 'Contact Us' => route('contact')] as $label => $href)
                        <li><a href="{{ $href }}" class="group inline-flex items-center gap-3 transition hover:text-orange">
                            <svg class="size-4 text-orange transition group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m9 5 7 7-7 7"/></svg>{{ $label }}</a></li>
                    @endforeach
                </ul>
            </div>

            <div data-reveal>
                <h4 class="font-heading text-xl font-semibold">Contact Us</h4>
                <ul class="mt-5 space-y-4 text-[15px]">
                    <li class="flex items-center gap-4">
                        <svg class="size-6 shrink-0 text-orange" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M12 1.5a7.5 7.5 0 0 0-7.5 7.5c0 5.6 6.4 12.3 6.7 12.6a1.1 1.1 0 0 0 1.6 0c.3-.3 6.7-7 6.7-12.6A7.5 7.5 0 0 0 12 1.5Zm0 10.2A2.7 2.7 0 1 1 12 6.3a2.7 2.7 0 0 1 0 5.4Z" clip-rule="evenodd"/></svg>
                        <span>{{ $contact['address'] }}</span>
                    </li>
                    <li class="flex items-center gap-4">
                        <svg class="size-6 shrink-0 text-orange" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M2.3 3.6A2 2 0 0 1 4.2 2h3a1.5 1.5 0 0 1 1.5 1.2l.8 3.6a1.5 1.5 0 0 1-.6 1.5L7.2 9.4a14.7 14.7 0 0 0 7.4 7.4l1.1-1.7a1.5 1.5 0 0 1 1.5-.6l3.6.8a1.5 1.5 0 0 1 1.2 1.5v3a2 2 0 0 1-1.6 1.9C10.6 22.7 1.3 13.4 2.3 3.6Z"/></svg>
                        <a href="tel:{{ preg_replace('/\s+/', '', $contact['phone']) }}" class="transition hover:text-orange">{{ $contact['phone'] }}</a>
                    </li>
                    <li class="flex items-center gap-4">
                        <svg class="size-6 shrink-0 text-orange" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="2.5" y="4.5" width="19" height="15" rx="2.5"/><path stroke-linecap="round" stroke-linejoin="round" d="m3 6.5 9 6.5 9-6.5"/></svg>
                        <a href="mailto:{{ $contact['email'] }}" class="transition hover:text-orange">{{ $contact['email'] }}</a>
                    </li>
                </ul>
            </div>

            <div data-reveal class="lg:justify-self-end">
                <a href="/product-browser" class="group inline-flex items-center gap-3 rounded-xl bg-black px-6 py-3 font-heading text-lg font-medium text-white ring-1 ring-white/25 transition hover:bg-navy-light">
                    Dealer Portal
                    <svg class="size-4 text-yellow" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17 17 7M8 7h9v9"/></svg>
                </a>
            </div>
        </div>

        <div class="border-t border-white/10 bg-abyss py-5 text-center text-[15px] text-white/90">© {{ now()->year }} Look in Tyre. All rights reserved.</div>
    </div>
    <div class="flex h-10 items-center justify-center bg-orange px-4 text-center text-sm font-medium text-white">Developed by <a href="https://www.klever.ae/" target="_blank" rel="noopener" class="underline-offset-4 pl-2 hover:underline">Klever Tech Solutions</a></div>
</footer>

{{-- floating WhatsApp button (every website page + the customer login page) --}}
<a href="https://api.whatsapp.com/send?phone=97165505045&text=I%20am%20contacting%20via%20www.lookintyre.com%20for%20our%20tyre%20business.%20I%20would%20like%20to%20connect%20regarding%20tyre%20availability,%20brands,%20pricing,%20and%20delivery%20support."
   target="_blank" rel="noopener" aria-label="Chat with us on WhatsApp" title="Chat with us on WhatsApp"
   class="fixed bottom-5 right-5 z-50 grid size-14 place-items-center rounded-full bg-[#25D366] text-white shadow-[0_10px_30px_-6px_rgb(37_211_102/0.6)] ring-4 ring-white/70 transition hover:-translate-y-0.5 hover:scale-105 hover:bg-[#1ebe5b] focus:outline-none focus-visible:ring-[#25D366]/40 sm:bottom-6 sm:right-6 sm:size-16">
    <i class="fi fi-brands-whatsapp text-[28px] sm:text-[32px]" aria-hidden="true"></i>
</a>
