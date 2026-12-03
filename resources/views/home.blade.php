@extends('layouts.app')

@section('title', 'Home - UTHM MerchHub')

@section('content')

    {{-- Include the home.css file using Vite --}}
    @vite('resources/css/home.css')

    <h1 class="title">Welcome to UTHM MerchHub!</h1>

    <p>Discover our campus merchandise.</p>

@endsection