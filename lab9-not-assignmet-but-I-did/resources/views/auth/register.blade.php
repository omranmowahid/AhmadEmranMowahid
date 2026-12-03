@extends('layouts.app')
@section('title', 'Register')
@section('content')

<h1>This is Register</h1>

    <form action="{{ route('register.store') }}" method="POST">
        @csrf

        <label for="name">Name: </label>
        <input id="name" type="text" name="name" value="{{ old('name') }}" autocomplete="name" required><br>

        <label for="email">Email: </label>
        <input id="email" type="text" name="email" value="{{ old('email') }}" autocomplete="email" required><br>
    
        <label for="password">Password</label>
        <input id="password" type="password" name="password" autocomplete="new-password" minlength="8" required><br>

        <label for="password_confirmation">Confirm Password</label>
        <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" minlength="8" required><br>
    
        <button type="submit">Register</button><br>
    </form>

@endsection