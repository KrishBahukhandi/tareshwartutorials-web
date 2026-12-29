@extends('layouts.auth')
@section('title', 'Choose a new password')
@section('form')
    <form method="POST" action="{{ route('password.change.update') }}" class="grid gap-5">
        @csrf
        @method('PUT')
        <label>New password<input type="password" name="password" required autocomplete="new-password"></label>
        <label>Confirm password<input type="password" name="password_confirmation" required autocomplete="new-password"></label>
        <button class="button">Save password</button>
    </form>
@endsection
