@extends('layouts.auth')
@section('title', 'Reset admin password')
@section('form')
    <form method="POST" action="{{ route('password.email') }}" class="grid gap-5">
        @csrf
        <label>Email<input type="email" name="email" required value="{{ old('email') }}" autocomplete="email"></label>
        <button class="button">Email reset link</button>
        <a href="{{ route('login') }}" class="text-link">Back to sign in</a>
    </form>
@endsection
