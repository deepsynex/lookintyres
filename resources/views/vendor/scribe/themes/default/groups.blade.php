@foreach($groupedEndpoints as $group)
    <section class="mt-16">
        <h1 id="{!! Str::slug($group['name']) !!}" class="scroll-mt-24 font-heading text-3xl font-bold tracking-tight text-klever-navy dark:text-white">{!! $group['name'] !!}</h1>
        @if($group['description'])
            <div class="@{{ \App\Support\DocsStyle::PROSE }} mt-3 text-slate-600 dark:text-slate-400">{!! Parsedown::instance()->text($group['description']) !!}</div>
        @endif

        <div class="mt-6 space-y-8">
            @foreach($group['subgroups'] as $subgroupName => $subgroup)
                @if($subgroupName !== "")
                    <h2 id="{!! Str::slug($group['name']) !!}-{!! Str::slug($subgroupName) !!}" class="scroll-mt-24 font-heading text-xl font-semibold text-klever-navy dark:text-white">{{ $subgroupName }}</h2>
                @endif
                @foreach($subgroup as $endpoint)
                    @include("scribe::themes.default.endpoint")
                @endforeach
            @endforeach
        </div>
    </section>
@endforeach
