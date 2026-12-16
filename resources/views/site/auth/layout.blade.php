{{-- Customer portal /login and /register (App\Portal\Auth\DealerLogin, DealerRegister) inside the website frame: Filament's base page
     (its styles, scripts, notifications) + the website header, a hero and the website footer. The website's
     font is added to <head> by a render hook scoped to DealerLogin (PortalPanelProvider); the stylesheet is the same one. --}}
@php($livewire ??= null)
@php($isRegister = $livewire instanceof \App\Portal\Auth\DealerRegister)
<x-filament-panels::layout.base :livewire="$livewire" class="site-auth w-full bg-white font-outfit leading-none text-body antialiased">
    <div class="w-full min-h-screen bg-white">
    @include('site.partials.header', ['active' => $isRegister ? 'register' : 'login'])

    <main>
        {{-- hero --}}
        <section class="relative isolate overflow-hidden bg-navy">
            <div aria-hidden="true" class="absolute inset-0 -z-30 bg-linear-to-br from-navy-deep via-navy to-navy-light"></div>
            <div aria-hidden="true" class="absolute inset-0 -z-20">
                <div class="absolute -right-24 inset-y-0 w-44 -skew-x-[18deg] bg-[#2a2a2a] bg-[linear-gradient(135deg,rgb(205_205_205/0.16)_25%,transparent_25%),linear-gradient(225deg,rgb(205_205_205/0.16)_25%,transparent_25%)] bg-size-[22px_22px] sm:-right-10"></div>
                <div class="absolute inset-y-0 right-[60px] w-3 -skew-x-[18deg] bg-orange sm:right-[130px]"></div>
                <div class="absolute inset-y-0 left-0 w-2/3 bg-[radial-gradient(rgb(205_205_205/0.12)_1.2px,transparent_1.6px)] bg-size-[10px_10px] [mask-image:radial-gradient(ellipse_at_30%_40%,black,transparent_70%)]"></div>
            </div>
            <div aria-hidden="true" class="absolute -right-24 top-10 -z-10 size-[420px] rounded-full bg-orange/30 blur-3xl"></div>

            <div class="mx-auto max-w-7xl px-4 pb-36 pt-14 sm:px-6 sm:pb-40 sm:pt-16 lg:px-8">
                <h1 class="font-heading text-5xl font-bold tracking-tight text-white sm:text-6xl">Dealer <span class="text-yellow">Portal</span></h1>
                <div class="mt-5 h-1 w-20 rounded-full bg-orange"></div>
                <p class="mt-5 text-lg text-white/85">{{ $isRegister ? 'Register for a dealer account. We check your details and email you once it is active.' : 'Log in to see stock and prices and to place orders.' }}</p>
            </div>

            <svg class="absolute inset-x-0 bottom-0 h-16 w-full sm:h-24 lg:h-28" viewBox="0 0 1440 120" preserveAspectRatio="none" aria-hidden="true">
                <path d="M0,26 C420,78 980,96 1440,30 L1440,120 L0,120 Z" fill="#DF0024"/>
                <path d="M0,54 C460,104 1000,106 1440,30 L1440,120 L0,120 Z" fill="#f6f6f7"/>
            </svg>
        </section>

        <section class="relative isolate flow-root bg-[#f6f6f7] pb-16">
            <div aria-hidden="true" class="absolute -left-40 top-40 -z-10 size-[460px] rounded-full bg-orange/10 blur-3xl"></div>
            <div class="relative z-10 mx-auto -mt-28 max-w-7xl px-4 sm:-mt-32 sm:px-6 lg:px-8">
                {{ $slot }}
            </div>
        </section>
    </main>

    @include('site.partials.footer')
    </div>
</x-filament-panels::layout.base>
