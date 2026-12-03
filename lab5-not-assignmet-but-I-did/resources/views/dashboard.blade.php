@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

    <h1>this is dashboard</h1>
    <p>{{ auth()->user()->name }}</p><br>
    <p>{{ auth()->user()->email }}</p>
    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <input type="submit" value="logout">
    </form>

@endsection