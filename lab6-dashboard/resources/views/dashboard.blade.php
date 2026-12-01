@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')

<h1>This is dashboard</h1>
<p>{{ auth()->user()->name }}</p>
<p>{{ auth()->user()->email }}</p>

<form action="{{ route('logout') }}" method="POST">
    @csrf
    <button type="submit">Logout</button>
</form>

@endsection