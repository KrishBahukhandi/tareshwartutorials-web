@if($errors->any())
    <p class="alert text-red-800" role="alert">{{ $errors->first() }}</p>
@endif
@if(session('success') || session('status'))
    <p class="alert text-green-900" role="status">{{ session('success') ?? session('status') }}</p>
@endif
