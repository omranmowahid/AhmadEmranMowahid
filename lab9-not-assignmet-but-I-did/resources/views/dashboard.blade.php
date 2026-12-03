@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<p>Welcome  {{ auth()->user()->name }}</p>







@include('courses.forms')
@include('courses.tables')
@if($viewing)
    @include('courses.details')
@endif


<form action="{{ route('logout') }}" method="POST">
    @csrf
    <button type="submit">Logout</button>
</form>

@endsection