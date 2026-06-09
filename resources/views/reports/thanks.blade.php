@extends('layouts.guest')

@section('title', 'Report Submitted')

@section('content')
<div class="max-w-lg mx-auto text-center">
    <div class="bg-white p-8 rounded-lg shadow-md">
        <div class="text-6xl mb-4">&#9989;</div>
        <h1 class="text-2xl font-bold mb-4">Thank You</h1>
        <p class="text-gray-600 mb-6">Your report has been submitted successfully. Our team will review it as soon as possible.</p>
        <a href="/" class="text-indigo-600 hover:text-indigo-800">Return to Home</a>
    </div>
</div>
@endsection
