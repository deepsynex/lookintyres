{{-- Left navigation (Tailwind). Off-canvas on mobile, fixed on lg+. --}}
<div id="docs-backdrop" class="fixed inset-0 z-40 bg-slate-950/50 lg:hidden" hidden></div>

<aside id="docs-sidebar"
       class="fixed inset-y-0 left-0 z-50 flex w-72 -translate-x-full flex-col bg-klever-dark text-tint transition-transform duration-200 lg:translate-x-0">
    <div class="flex h-16 shrink-0 items-center gap-2 border-b border-white/10 px-5">
        <img src="/images/logo.png" alt="Look In Tyres" class="h-9 w-auto [filter:drop-shadow(0_0_1px_#fff)_drop-shadow(0_0_1px_#fff)]">
        <span class="rounded-md bg-orange/15 px-2 py-0.5 text-[11px] font-semibold uppercase tracking-wider text-orange">API docs</span>
    </div>

    <nav class="flex-1 overflow-y-auto px-3 py-5 text-sm" aria-label="Documentation">
        @foreach($headings as $h1)
            <div class="mb-5" data-nav-group>
                <a href="#{!! $h1['slug'] !!}" data-nav-title
                   class="block rounded-md px-2 py-1 text-[11px] font-semibold uppercase tracking-wider text-slate-400 hover:text-white aria-[current=true]:text-orange">{!! $h1['name'] !!}</a>
                @if(count($h1['subheadings']) > 0)
                    <ul class="mt-1 space-y-0.5">
                        @foreach($h1['subheadings'] as $h2)
                            <li data-nav-item>
                                <a href="#{!! $h2['slug'] !!}"
                                   class="block rounded-md px-2 py-1.5 text-tint transition hover:bg-white/10 hover:text-white aria-[current=true]:bg-white/15 aria-[current=true]:font-medium aria-[current=true]:text-white">{!! $h2['name'] !!}</a>
                                @if(count($h2['subheadings']) > 0)
                                    <ul class="ml-3 border-l border-white/10 pl-2">
                                        @foreach($h2['subheadings'] as $h3)
                                            <li><a href="#{!! $h3['slug'] !!}" class="block rounded-md px-2 py-1 text-xs text-slate-400 hover:text-white aria-[current=true]:text-white">{!! $h3['name'] !!}</a></li>
                                        @endforeach
                                    </ul>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        @endforeach
    </nav>

    <div class="shrink-0 space-y-1 border-t border-white/10 px-5 py-4 text-xs text-slate-400">
        @if($metadata['postman_collection_url'])
            <a href="{!! $metadata['postman_collection_url'] !!}" class="block hover:text-white">↓ Postman collection</a>
        @endif
        @if($metadata['openapi_spec_url'])
            <a href="{!! $metadata['openapi_spec_url'] !!}" class="block hover:text-white">↓ OpenAPI 3 spec</a>
        @endif
        <p class="pt-1 text-slate-500">{{ $metadata['last_updated'] }}</p>
    </div>
</aside>
