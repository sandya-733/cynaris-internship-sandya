
@extends('layouts.app')

@section('title', 'Contact')

@section('content')
    <h1>Contact Us</h1>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <form action="/contact" method="POST">
        @csrf

        <label>Name:</label><br>
        <input type="text" name="name" value="{{ old('name') }}"><br><br>

        <label>Email:</label><br>
        <input type="email" name="email" value="{{ old('email') }}"><br><br>

        <label>Message:</label><br>
        <textarea name="message">{{ old('message') }}</textarea><br><br>

        @error('name') <p>{{ $message }}</p> @enderror
        @error('email') <p>{{ $message }}</p> @enderror
        @error('message') <p>{{ $message }}</p> @enderror

        <button type="submit">Send Message</button>
    </form>
@endsection
