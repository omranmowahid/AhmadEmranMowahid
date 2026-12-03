@extends('layouts.app')

@section('title', 'Login')

@section('content')
    
    <h1>login</h1>

    <form action="{{route('login.store')}}" method="POST">
        @csrf

        <label for="email">Email: </label>
        <input id="password" type="email" value="{{ old('email') }}" autocomplete="email" required name="email"><br>
        @if ($errors->has('email'))
            <p>{{ $errors->first('email') }}</p>
        @endif

        <label for="password">Password: </label>
        <input id="password" type="password" name="password" minlength="8" required><br>

        <input type="submit" value="Login">
    </form>

    <p>Need an account? <a href="{{ route('register') }}">register</a></p>
@endsection