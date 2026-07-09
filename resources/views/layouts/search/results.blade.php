@extends('layouts.app')

@section('content')
    <h1>Search Results</h1>
    @if ($results->isEmpty())
        <p>No results found for "{{ request('query') }}"</p>
    @else
        <ul>
            @foreach ($results as $result)
                <li>{{ $result->name }} - {{ $result->email }}</li>
            @endforeach
        </ul>
    @endif
@endsection
