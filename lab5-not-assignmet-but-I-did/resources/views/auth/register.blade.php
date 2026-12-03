@extends('layouts.app')

@section('title', 'Register')

@section('content')

    <h1>this is registeration</h1>
    <form action="{{route('register.store')}}" method="POST">
        
    @csrf
        <label for="name">Name: </label>
        <input id="name" type="text" name="name" autocomplete="name" value="{{ old('name') }}" required><br>

        <label for="email">Email: </label>
        <input id="email" type="email" name="email" autocomplete="email" value="{{ old('email') }}" required ><br>

        <label for="password">Password: </label>
        <input id="password" type="password" name="password" minlength="8" required><br>

        <label for="password_confirmation">Confirm Password:</label>
        <input type="password" id="password_confirmation" name="password_confirmation" minlength="8" required><br>

        <input type="submit">
        
    </form>


@endsection