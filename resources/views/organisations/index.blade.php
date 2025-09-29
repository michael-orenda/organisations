@extends('layouts.app')

@section('content')
<h1>{{ __('organisations::messages.organisations') }}</h1>
<a href="{{ route('organisations.create') }}">+ Add Organisation</a>
<ul>
    @foreach($organisations as $org)
        <li><a href="{{ route('organisations.show', $org) }}">{{ $org->name }}</a></li>
    @endforeach
</ul>
@endsection
