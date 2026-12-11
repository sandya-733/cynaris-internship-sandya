
@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <h1>{{ $title }}</h1>

    <h2>Our Features</h2>

    <ul>
        @foreach($features as $feature)
            <li>{{ $feature }}</li>
        @endforeach
    </ul>
@endsection
