{{-- Banner carousel at the top of the customer Shop (ProductBrowser::headerViews).
     Slides come from the shop_slides table (Admin → Customers → Shop slider): a picture per screen size
     (mobile below 640 px, tablet 640–1023 px, desktop from 1024 px), the text over it (HTML from the admin's
     editor, cleaned before it is shown) and where the text sits. Slides on its own every 5 s (stops while the
     mouse or a finger is on it); drag with the mouse or swipe on touch screens; no arrows or dots. Full width:
     the negative margins cancel the page padding (.fi-main: px-4 md:px-6 lg:px-8); -mt-8 cancels the gap under
     the top bar. wire:ignore keeps the current slide when the table below re-renders. Styled with Tailwind
     classes only (built into the panel theme: run npm run build after changing them). --}}
@php
    $slides = \App\Models\ShopSlide::active();

    // the banner is taller on tablets / phones only when a slide has a picture made for that size
    $shape = 'aspect-[1960/427] min-h-28'
        .($slides->contains(fn ($s) => filled($s->image_tablet)) ? ' sm:max-lg:aspect-[16/5]' : '')
        .($slides->contains(fn ($s) => filled($s->image_mobile)) ? ' max-sm:aspect-[2/1]' : '');

    // text position (Admin: 3 × 3 picker) => where the text box sits and how its lines are aligned
    $vertical = ['top' => 'justify-start', 'middle' => 'justify-center', 'bottom' => 'justify-end'];
    $horizontal = ['left' => 'items-start text-left', 'center' => 'items-center text-center', 'right' => 'items-end text-right'];
    // the picture keeps its other side in view (text on the left: the logo on the right stays visible)
    $focus = ['left' => 'object-right', 'center' => 'object-center', 'right' => 'object-left'];
    $box = ['left' => 'w-[52%] sm:w-[56%]', 'center' => 'w-[80%]', 'right' => 'w-[52%] sm:w-[56%]'];
    $colors = ['light' => 'text-white', 'dark' => 'text-gray-950'];
    $fits = ['cover' => 'object-cover', 'contain' => 'object-contain'];

    // look of the editor's HTML: heading = the big line, text = the small line, highlight = the black label
    $typography = implode(' ', [
        'flex flex-col gap-1 sm:gap-1.5',
        '[&_h2]:text-sm [&_h2]:font-extrabold [&_h2]:leading-tight sm:[&_h2]:text-lg lg:[&_h2]:text-2xl xl:[&_h2]:text-3xl',
        '[&_h3]:text-xs [&_h3]:font-bold [&_h3]:leading-tight sm:[&_h3]:text-base lg:[&_h3]:text-xl xl:[&_h3]:text-2xl',
        '[&_p]:text-[0.625rem] [&_p]:font-semibold [&_p]:leading-tight [&_p]:tracking-wide sm:[&_p]:text-xs lg:[&_p]:text-sm xl:[&_p]:text-base',
        '[&_li]:text-[0.625rem] [&_li]:font-semibold [&_li]:leading-tight sm:[&_li]:text-xs lg:[&_li]:text-sm',
        '[&_ul]:list-inside [&_ul]:list-disc [&_small]:text-[0.85em] [&_small]:font-medium [&_a]:underline',
        '[&_mark]:inline-block [&_mark]:bg-black [&_mark]:px-2.5 [&_mark]:py-1 [&_mark]:text-[0.6875rem] [&_mark]:font-medium [&_mark]:tracking-normal [&_mark]:text-white [&_mark]:ring-1 [&_mark]:ring-white/40',
        'lg:[&_mark]:px-3 lg:[&_mark]:py-1.5 lg:[&_mark]:text-sm',
        'max-sm:[&_p:has(mark)]:hidden sm:[&_p:has(mark)]:mt-1', // the label line: not on phones (no room)
    ]);
@endphp

@if ($slides->isNotEmpty())
    <div wire:ignore role="region" aria-roledescription="carousel" aria-label="Brands"
         class="relative -mx-4 -mt-8 {{ $shape }} cursor-grab select-none overflow-hidden bg-gray-950 active:cursor-grabbing md:-mx-6 lg:-mx-8"
         x-data="{
            i: 0, n: {{ $slides->count() }}, timer: null, startX: null,
            go(k) { this.i = (k + this.n) % this.n },
            next() { this.go(this.i + 1) },
            prev() { this.go(this.i - 1) },
            play() {
                this.stop();
                if (this.n < 2 || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
                this.timer = setInterval(() => this.next(), 5000);
            },
            stop() { clearInterval(this.timer); this.timer = null },
            swipe(endX) {
                if (this.startX === null) return;
                const d = endX - this.startX; this.startX = null;
                if (Math.abs(d) > 40) { d < 0 ? this.next() : this.prev() }
            },
         }"
         x-init="play()" x-on:mouseenter="stop()" x-on:mouseleave="startX = null; play()"
         x-on:mousedown.prevent="startX = $event.clientX" x-on:mouseup="swipe($event.clientX)"
         x-on:touchstart.passive="startX = $event.touches[0].clientX; stop()"
         x-on:touchend.passive="swipe($event.changedTouches[0].clientX); play()">
        @foreach ($slides as $k => $slide)
            @php
                [$v, $h] = $slide->positionParts();
                $mobile = $slide->mobileUrl();
                $tablet = $slide->imageUrl('image_tablet');
            @endphp
            <div class="absolute inset-0 transition-opacity duration-700 ease-in-out motion-reduce:transition-none {{ $k === 0 ? 'opacity-100' : 'opacity-0' }}"
                 style="background-color: {{ preg_match('/^#[0-9a-fA-F]{6}$/', (string) $slide->bg_color) ? $slide->bg_color : '#000000' }}"
                 role="group" aria-roledescription="slide" aria-label="{{ $k + 1 }} of {{ $slides->count() }}"
                 x-bind:class="i === {{ $k }} ? 'z-10 opacity-100' : 'z-0 opacity-0'"
                 x-bind:aria-hidden="i !== {{ $k }}">
                <picture>
                    @if ($mobile)
                        <source media="(max-width: 639px)" srcset="{{ $mobile }}">
                    @endif
                    @if ($tablet)
                        <source media="(max-width: 1023px)" srcset="{{ $tablet }}">
                    @endif
                    <img src="{{ $slide->imageUrl('image_desktop') }}" alt="{{ $slide->title }}" draggable="false"
                         class="block size-full {{ $focus[$h] }} {{ $fits[$slide->image_fit] ?? 'object-cover' }}"
                         @if ($k > 0) loading="lazy" @endif>
                </picture>
                @if ($slide->hasText())
                    <div class="absolute inset-0 flex flex-col px-4 py-3 sm:px-8 sm:py-4 lg:px-14 lg:py-6 {{ $vertical[$v] }} {{ $horizontal[$h] }} {{ $colors[$slide->text_color] ?? 'text-white' }}">
                        <div class="{{ $box[$h] }} {{ $typography }}">{!! str($slide->content)->sanitizeHtml() !!}</div>
                    </div>
                @endif
            </div>
        @endforeach
    </div>
@endif
