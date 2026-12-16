@php
    use Knuckles\Scribe\Tools\Utils as u;
    /** @var  Knuckles\Camel\Output\OutputEndpointData $endpoint */
    $id = $endpoint->endpointId();
    $languages = array_values($metadata['example_languages'] ?? []);
    $langLabels = ['bash' => 'cURL', 'javascript' => 'JavaScript', 'php' => 'PHP', 'python' => 'Python'];
    $tryOut = $metadata['try_it_out']['enabled'] ?? false;
@endphp
{{-- One endpoint card. IDs / data-* / .auth-value are used by Scribe's tryitout.js — keep them. --}}
<section id="{!! $endpoint->fullSlug() !!}"
         class="scroll-mt-24 overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-slate-200 dark:bg-slate-900 dark:ring-white/10">
    <div class="grid lg:grid-cols-2">

        {{-- Left: what it does + parameters --}}
        <div class="min-w-0 p-6 sm:p-8">
            <div class="flex flex-wrap items-center gap-2">
                @component('scribe::components.badges.auth', ['authenticated' => $endpoint->isAuthed()])@endcomponent
                @component('scribe::components.badges.deprecated', ['deprecated' => $endpoint->metadata->deprecated])@endcomponent
            </div>
            <h2 class="mt-3 font-heading text-2xl font-semibold tracking-tight text-klever-navy dark:text-white">{{ $endpoint->name() }}</h2>

            @foreach($endpoint->httpMethods as $method)
                <div class="mt-3 flex items-center gap-2 overflow-x-auto rounded-xl bg-slate-50 px-3 py-2 ring-1 ring-slate-200 dark:bg-white/5 dark:ring-white/10">
                    @component('scribe::components.badges.http-method', ['method' => $method])@endcomponent
                    <code class="whitespace-nowrap font-mono text-sm font-medium text-slate-800 dark:text-slate-100">/{{ ltrim($endpoint->uri, '/') }}</code>
                </div>
            @endforeach

            @if($endpoint->metadata->description)
                <div class="@{{ \App\Support\DocsStyle::PROSE }} mt-5 text-[15px]">{!! Parsedown::instance()->text($endpoint->metadata->description) !!}</div>
            @endif

            <form id="form-{{ $id }}" data-method="{{ $endpoint->httpMethods[0] }}"
                  data-path="{{ $endpoint->uri }}"
                  data-authed="{{ $endpoint->isAuthed() ? 1 : 0 }}"
                  data-hasfiles="{{ $endpoint->hasFiles() ? 1 : 0 }}"
                  data-isarraybody="{{ $endpoint->isArrayBody() ? 1 : 0 }}"
                  autocomplete="off"
                  onsubmit="event.preventDefault(); executeTryOut('{{ $id }}', this);"
                  class="mt-6">

                @if($tryOut)
                    <div class="flex flex-wrap items-center gap-2">
                        <button type="button" id="btn-tryout-{{ $id }}" onclick="tryItOut('{{ $id }}');"
                                class="rounded-lg bg-klever-navy px-3.5 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue">{{ u::trans("scribe::try_it_out.open") }}</button>
                        <button type="submit" id="btn-executetryout-{{ $id }}" hidden
                                data-initial-text="{{ u::trans("scribe::try_it_out.send") }}"
                                data-loading-text="{{ u::trans("scribe::try_it_out.loading") }}"
                                class="rounded-lg bg-orange px-3.5 py-2 text-sm font-semibold text-white shadow-sm hover:bg-orange/90 disabled:opacity-60">{{ u::trans("scribe::try_it_out.send") }}</button>
                        <button type="button" id="btn-canceltryout-{{ $id }}" onclick="cancelTryOut('{{ $id }}');" hidden
                                class="rounded-lg px-3.5 py-2 text-sm font-semibold text-slate-600 ring-1 ring-slate-300 hover:bg-slate-50 dark:text-slate-300 dark:ring-white/20 dark:hover:bg-white/5">{{ u::trans("scribe::try_it_out.cancel") }}</button>
                    </div>
                @endif

                @if(count($endpoint->headers))
                    <h3 class="mt-7 text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">{{ u::trans("scribe::endpoint.headers") }}</h3>
                    <div class="mt-2 divide-y divide-slate-100 border-y border-slate-100 dark:divide-white/5 dark:border-white/5">
                        @foreach($endpoint->headers as $name => $example)
                            @php
                                $htmlOptions = ($endpoint->isAuthed() && 'header' == $metadata['auth']['location'] && $metadata['auth']['name'] == $name) ? ['class' => 'auth-value'] : [];
                            @endphp
                            @component('scribe::components.field-details', [
                              'name' => $name, 'type' => null, 'required' => true, 'deprecated' => false, 'description' => null,
                              'example' => $example, 'endpointId' => $id, 'component' => 'header', 'isInput' => true, 'html' => $htmlOptions,
                            ])@endcomponent
                        @endforeach
                    </div>
                @endif

                @if(count($endpoint->urlParameters))
                    <h3 class="mt-7 text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">{{ u::trans("scribe::endpoint.url_parameters") }}</h3>
                    <div class="mt-2 divide-y divide-slate-100 border-y border-slate-100 dark:divide-white/5 dark:border-white/5">
                        @foreach($endpoint->urlParameters as $attribute => $parameter)
                            @component('scribe::components.field-details', [
                              'name' => $parameter->name, 'type' => $parameter->type ?? 'string', 'required' => $parameter->required,
                              'deprecated' => $parameter->deprecated, 'description' => $parameter->description, 'example' => $parameter->example ?? '',
                              'enumValues' => $parameter->enumValues, 'endpointId' => $id, 'component' => 'url', 'isInput' => true,
                            ])@endcomponent
                        @endforeach
                    </div>
                @endif

                @if(count($endpoint->queryParameters))
                    <h3 class="mt-7 text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">{{ u::trans("scribe::endpoint.query_parameters") }}</h3>
                    <div class="mt-2 divide-y divide-slate-100 border-y border-slate-100 dark:divide-white/5 dark:border-white/5">
                        @foreach($endpoint->queryParameters as $attribute => $parameter)
                            @php
                                $htmlOptions = ($endpoint->isAuthed() && 'query' == $metadata['auth']['location'] && $metadata['auth']['name'] == $attribute) ? ['class' => 'auth-value'] : [];
                            @endphp
                            @component('scribe::components.field-details', [
                              'name' => $parameter->name, 'type' => $parameter->type, 'required' => $parameter->required,
                              'deprecated' => $parameter->deprecated, 'description' => $parameter->description, 'example' => $parameter->example ?? '',
                              'enumValues' => $parameter->enumValues, 'endpointId' => $id, 'component' => 'query', 'isInput' => true, 'html' => $htmlOptions,
                            ])@endcomponent
                        @endforeach
                    </div>
                @endif

                @if(count($endpoint->nestedBodyParameters))
                    <h3 class="mt-7 text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">{{ u::trans("scribe::endpoint.body_parameters") }}</h3>
                    <x-scribe::nested-fields :fields="$endpoint->nestedBodyParameters" :endpointId="$id" />
                @endif
            </form>

            @if(count($endpoint->responseFields))
                <h3 class="mt-7 text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">{{ u::trans("scribe::endpoint.response_fields") }}</h3>
                <x-scribe::nested-fields :fields="$endpoint->nestedResponseFields" :endpointId="$id" :isInput="false" />
            @endif
        </div>

        {{-- Right: dark code panel --}}
        <div id="code-{{ $id }}" class="min-w-0 space-y-5 bg-klever-dark p-5 sm:p-6 lg:rounded-none">
            <div id="example-requests-{{ $id }}">
                <div class="flex items-center justify-between gap-2">
                    <div class="flex gap-1 overflow-x-auto rounded-lg bg-black/25 p-1" role="tablist">
                        @foreach($languages as $language)
                            <button type="button" role="tab" data-lang-tab="{{ $language }}"
                                    class="whitespace-nowrap rounded-md px-2.5 py-1 text-xs font-medium text-slate-400 transition hover:text-white">{{ $langLabels[$language] ?? $language }}</button>
                        @endforeach
                    </div>
                    <button type="button" data-copy="example-requests-{{ $id }}" class="rounded-md px-2 py-1 text-xs font-medium text-slate-400 hover:bg-white/10 hover:text-white">Copy</button>
                </div>
                @foreach($languages as $language)
                    <div data-lang="{{ $language }}" class="mt-3 overflow-x-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed text-slate-100 ring-1 ring-white/10 [&_pre]:m-0 [&_pre]:bg-transparent [&_pre]:p-0">
                        @include("scribe::partials.example-requests.$language")
                    </div>
                @endforeach
            </div>

            <div id="example-responses-{{ $id }}" class="space-y-4">
                @if($endpoint->isGet() || $endpoint->hasResponses())
                    @foreach($endpoint->responses as $response)
                        <div>
                            <p class="flex items-center gap-2 text-xs font-medium text-slate-400">
                                <span @class([
                                    'rounded-md px-1.5 py-0.5 font-mono font-semibold',
                                    'bg-emerald-400/15 text-emerald-300' => $response->status < 300,
                                    'bg-sky-400/15 text-sky-300' => $response->status >= 300 && $response->status < 400,
                                    'bg-amber-400/15 text-amber-300' => $response->status >= 400 && $response->status < 500,
                                    'bg-rose-400/15 text-rose-300' => $response->status >= 500,
                                ])>{{ $response->status }}</span>
                                {{ u::trans("scribe::endpoint.example_response") }}{{ $response->description ? ' · '.$response->description : '' }}
                            </p>
                            @if(count($response->headers))
                                <details class="mt-2 text-xs text-slate-400">
                                    <summary class="cursor-pointer select-none hover:text-white">Response headers</summary>
                                    <pre class="mt-2 overflow-x-auto rounded-lg bg-black/30 p-3 font-mono text-slate-300"><code class="language-http">@foreach($response->headers as $header => $value){{ $header }}: {{ is_array($value) ? implode('; ', $value) : $value }}
@endforeach</code></pre>
                                </details>
                            @endif
                            <pre class="mt-2 max-h-96 overflow-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed ring-1 ring-white/10">@if($response->isBinary())<code>{!! u::trans("scribe::endpoint.responses.binary") !!} - {{ htmlentities(str_replace("<<binary>>", "", $response->content)) }}</code>@elseif($response->status == 204 || $response->content === '' || $response->content === '""')<code class="text-slate-400">{!! u::trans("scribe::endpoint.responses.empty") !!}</code>@else @php($parsed = json_decode($response->content))<code class="language-json">{!! htmlentities($parsed !== null ? json_encode($parsed, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : $response->content) !!}</code>@endif</pre>
                        </div>
                    @endforeach
                @endif
            </div>

            <div id="execution-results-{{ $id }}" hidden>
                <p class="text-xs font-medium text-emerald-300">{{ u::trans("scribe::try_it_out.received_response") }} <span id="execution-response-status-{{ $id }}"></span></p>
                <pre class="mt-2 max-h-[28rem] overflow-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] leading-relaxed text-slate-100 ring-1 ring-emerald-400/30"><code id="execution-response-content-{{ $id }}" data-empty-response-text="<{{ u::trans("scribe::endpoint.responses.empty") }}>"></code></pre>
            </div>
            <div id="execution-error-{{ $id }}" hidden>
                <p class="text-xs font-medium text-rose-300">{{ u::trans("scribe::try_it_out.request_failed") }}</p>
                <pre class="mt-2 overflow-auto rounded-xl bg-black/30 p-4 font-mono text-[12.5px] text-rose-200 ring-1 ring-rose-400/30"><code id="execution-error-message-{{ $id }}">{{ "\n\n".u::trans("scribe::try_it_out.error_help") }}</code></pre>
            </div>
        </div>
    </div>
</section>
