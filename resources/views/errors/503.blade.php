@extends('errors.layout')

@section('code', '503')
@section('title', 'Back in a moment')
@section('message', 'We are updating the Look In Tyres API. This usually takes less than a minute.')
@section('actions')
    <a href="{{ url()->current() }}" class="rounded-lg bg-orange px-4 py-2.5 text-white shadow-sm hover:bg-orange/90">Try again</a>
@endsection
