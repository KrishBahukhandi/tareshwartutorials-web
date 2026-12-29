@extends('layouts.admin')
@section('content')
    <section class="form-page max-w-md">
        <h1>@yield('title')</h1>
        <x-admin-alerts/>
        @yield('form')
    </section>
@endsection
