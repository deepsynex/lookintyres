@if($deprecated !== false)
@component('scribe::components.badges.base', ['colour' => 'darkgoldenrod', 'text' => $deprecated === true ? 'deprecated' : "deprecated: $deprecated"])
@endcomponent
@endif
