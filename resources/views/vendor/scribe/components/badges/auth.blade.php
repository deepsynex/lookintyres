@if($authenticated)
@component('scribe::components.badges.base', ['colour' => 'darkred', 'text' => 'X-API-Key required'])
@endcomponent
@else
@component('scribe::components.badges.base', ['colour' => 'green', 'text' => 'public'])
@endcomponent
@endif
