@extends('layouts.auth')
@section('title', 'Notes admin')
@section('form')
    <form method="POST" action="{{ route('login.attempt') }}" class="grid gap-5">
        @csrf
        <label>Email<input type="email" name="email" required value="{{ old('email') }}" autocomplete="username"></label>
        <label>Password<input type="password" name="password" required autocomplete="current-password"></label>
        <label><input type="checkbox" name="remember" value="1"> Remember me</label>
        <button type="submit" class="button">Sign in</button>
        <a href="{{ route('password.request') }}" class="text-link">Forgot password?</a>
    </form>
@endsection
