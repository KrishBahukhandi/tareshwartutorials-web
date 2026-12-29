@extends('layouts.auth')
@section('title', 'Reset admin password')
@section('form')
    <form method="POST" action="{{ route('password.update') }}" class="grid gap-5">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <label>Email<input type="email" name="email" value="{{ old('email', $email) }}" required autocomplete="username"></label>
        <label>New password<input type="password" name="password" required autocomplete="new-password"></label>
        <label>Confirm password<input type="password" name="password_confirmation" required autocomplete="new-password"></label>
        <button class="button">Save password</button>
        <a href="{{ route('login') }}" class="text-link">Back to sign in</a>
    </form>
@endsection
