{{-- Customer portal /login content: one Login card, with a link to the separate /register page. --}}
<div class="mx-auto max-w-xl">
    <div class="rounded-3xl border border-white/80 bg-white/90 p-6 shadow-[0_30px_60px_-20px_rgb(0_0_0/0.25),inset_0_1px_0_rgb(255_255_255/0.9)] ring-1 ring-black/5 backdrop-blur-xl sm:p-8">
        <div class="flex items-center gap-4">
            <span class="flex gap-1.5" aria-hidden="true">
                <span class="h-9 w-3 -skew-x-[24deg] rounded-sm bg-orange"></span>
                <span class="h-9 w-3 -skew-x-[24deg] rounded-sm bg-orange"></span>
            </span>
            <h2 class="font-heading text-3xl font-bold text-ink">Login</h2>
        </div>
        <div class="mt-6">
            {{ $this->content }}
        </div>

        <p class="mt-6 border-t border-black/5 pt-5 text-center text-[15px] text-body">
            New dealer?
            <a href="{{ filament()->getRegistrationUrl() }}" class="font-semibold text-orange underline-offset-4 hover:underline">Register for an account</a>
        </p>
    </div>
</div>
