@extends('layouts.app')
@section('title', 'Login')
@section('content')

<h1>This is Login</h1>

<form action="{{ route('login.store') }}" method="POST">
    @csrf

    <label for="email">Email: </label>
    <input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required><br>

    <label for="password">Password</label>
    <input id="password" type="password" name="password" autocomplete="current-password" minlength="8" required><br>

    <button type="submit">Login</button><br>

    <p>Dont have account?</p>     <a href="{{ route('register') }}">register</a>
</form>

@endsection