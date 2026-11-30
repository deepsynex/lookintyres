{{-- Customer portal /login content: Login (left) and Register (right). Forms are Filament schemas. --}}
@php
    $card = 'h-full rounded-3xl border border-white/80 bg-white/90 p-6 shadow-[0_30px_60px_-20px_rgb(0_0_0/0.25),inset_0_1px_0_rgb(255_255_255/0.9)] ring-1 ring-black/5 backdrop-blur-xl sm:p-8';
    $heading = 'flex items-center gap-4';
@endphp
<div class="grid items-start gap-6 lg:grid-cols-[1fr_1.35fr]">
    {{-- LOGIN --}}
    <div class="{{ $card }}">
        <div class="{{ $heading }}">
            <span class="flex gap-1.5" aria-hidden="true">
                <span class="h-9 w-3 -skew-x-[24deg] rounded-sm bg-orange"></span>
                <span class="h-9 w-3 -skew-x-[24deg] rounded-sm bg-orange"></span>
            </span>
            <h2 class="font-heading text-3xl font-bold text-ink">Login</h2>
        </div>
        <div class="mt-6">
            {{ $this->content }}
        </div>
    </div>

    {{-- REGISTER --}}
    <div class="{{ $card }}" id="register">
        <div class="{{ $heading }}">
            <span class="flex gap-1.5" aria-hidden="true">
                <span class="h-9 w-3 -skew-x-[24deg] rounded-sm bg-orange"></span>
                <span class="h-9 w-3 -skew-x-[24deg] rounded-sm bg-orange"></span>
            </span>
            <h2 class="font-heading text-3xl font-bold text-ink">Register</h2>
        </div>

        @if ($registered)
            <div role="status" class="mt-6 rounded-2xl bg-emerald-50 p-4 text-[15px] text-emerald-800 ring-1 ring-emerald-200">
                Thank you for registering! We will review your details and email you as soon as your account is active.
            </div>
        @endif

        <form wire:submit="register" class="mt-6">
            {{ $this->registerForm }}

            <x-filament::button type="submit" size="xl" class="mt-6 w-full" icon="heroicon-m-arrow-up-right" icon-position="after" wire:target="register">
                Register
            </x-filament::button>
        </form>
    </div>
</div>
