@php
    /* Tailwind version of Scribe's parameter row. Inputs keep name / data-endpoint / data-component /
       class="auth-value" and start with the Tailwind `hidden` class; tryitout.js sets inline display to reveal / hide them. */
    $html ??= [];
    $class = trim('hidden mt-2 w-full max-w-sm rounded-lg border-0 bg-white px-3 py-1.5 font-mono text-sm text-slate-900 shadow-sm ring-1 ring-slate-300 focus:ring-2 focus:ring-blue dark:bg-white/5 dark:text-white dark:ring-white/15 '.($html['class'] ?? ''));
    $radioClass = trim('accent-orange '.($html['class'] ?? ''));
    $description ??= '';
    // the API key box starts empty (a pre-filled "{YOUR_API_KEY}" would be sent as the key)
    $isAuth = str_contains($html['class'] ?? '', 'auth-value');
    if ($example !== null && $example !== '' && ! is_array($example)) {
        $exampleAsString = is_bool($example) ? ($example ? 'true' : 'false') : $example;
    }
@endphp
<div class="py-3">
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <code class="font-mono text-sm font-semibold text-klever-navy dark:text-sky-200">{{ $name }}</code>
        @if($type)<span class="rounded-md bg-slate-100 px-1.5 py-0.5 font-mono text-[11px] text-slate-600 dark:bg-white/10 dark:text-slate-300">{{ $type }}</span>@endif
        @if($isInput && $required)<span class="text-[11px] font-semibold uppercase tracking-wide text-orange">required</span>@endif
        @if($isInput && ! $required)<span class="text-[11px] font-medium uppercase tracking-wide text-slate-400">optional</span>@endif
        @if($isInput && $deprecated)<span class="rounded-md bg-amber-100 px-1.5 py-0.5 text-[11px] font-medium text-amber-800">deprecated</span>@endif
    </div>

    @if(trim((string) $description))
        <div class="@{{ \App\Support\DocsStyle::PROSE }} mt-1 text-sm text-slate-600 dark:text-slate-400 [&_p]:my-0">{!! Parsedown::instance()->text(trim($description)) !!}</div>
    @endif
    @isset($exampleAsString)
        <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Example: <code class="rounded bg-slate-100 px-1 py-0.5 font-mono text-slate-700 dark:bg-white/10 dark:text-slate-200">{{ $exampleAsString }}</code></p>
    @endisset
    @if(! empty($enumValues ?? null))
        <p class="mt-1 text-xs text-slate-500">One of: @foreach($enumValues as $val)<code class="mr-1 rounded bg-slate-100 px-1 font-mono dark:bg-white/10">{{ $val }}</code>@endforeach</p>
    @endif

    @if($isInput && empty($hasChildren))
        @php
            $isList = Str::endsWith((string) $type, '[]');
            $fullName = str_replace('[]', '.0', $fullName ?? $name);
            $baseType = $isList ? substr($type, 0, -2) : $type;
            while (Str::endsWith((string) $baseType, '[]')) {
                $fullName .= '.0';
                $baseType = substr($baseType, 0, -2);
            }
            $fullName = ltrim($fullName, '.');
            $inputType = match ($baseType) { 'number', 'integer' => 'number', 'file' => 'file', default => 'text' };
        @endphp
        @if($type === 'boolean')
            <div class="mt-2 flex gap-4 text-sm">
                <label data-endpoint="{{ $endpointId }}" class="hidden items-center gap-1.5">
                    <input type="radio" name="{{ $fullName }}" value="{{ $component === 'body' ? 'true' : 1 }}"
                           data-endpoint="{{ $endpointId }}" data-component="{{ $component }}" class="{{ $radioClass }}"> <code>true</code>
                </label>
                <label data-endpoint="{{ $endpointId }}" class="hidden items-center gap-1.5">
                    <input type="radio" name="{{ $fullName }}" value="{{ $component === 'body' ? 'false' : 0 }}"
                           data-endpoint="{{ $endpointId }}" data-component="{{ $component }}" class="{{ $radioClass }}"> <code>false</code>
                </label>
            </div>
        @elseif($isList)
            <input type="{{ $inputType }}" @if($inputType === 'number')step="any"@endif
                   name="{{ $fullName.'[0]' }}" class="{{ $class }}" data-endpoint="{{ $endpointId }}" data-component="{{ $component }}">
            <input type="{{ $inputType }}" @if($inputType === 'number')step="any"@endif
                   name="{{ $fullName.'[1]' }}" class="{{ $class }}" data-endpoint="{{ $endpointId }}" data-component="{{ $component }}">
        @else
            <input type="{{ $inputType }}" @if($inputType === 'number')step="any"@endif
                   name="{{ $fullName }}" class="{{ $class }}" data-endpoint="{{ $endpointId }}"
                   value="{!! ! $isAuth && isset($example) && (is_string($example) || is_numeric($example)) ? e($example) : '' !!}"
                   data-component="{{ $component }}" placeholder="{{ $isAuth ? 'Paste your API key' : $name }}" @if($isAuth) autocomplete="off" spellcheck="false" @endif>
        @endif
    @endif
</div>
