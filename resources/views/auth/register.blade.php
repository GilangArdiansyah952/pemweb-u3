@extends('layouts.app')

@section('title', 'Register')

@section('content')
<section class="card">
    <h2>Register</h2>

    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ url('/register') }}" novalidate>
        @csrf

        <label for="name">Nama</label>
        <input type="text" id="name" name="name" value="{{ old('name') }}"
               required autocomplete="name" autofocus>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}"
               required autocomplete="email">

        <label for="password">Password</label>
        <input type="password" id="password" name="password"
               required autocomplete="new-password">

        <label for="password_confirmation">Ulangi Password</label>
        <input type="password" id="password_confirmation" name="password_confirmation"
               required autocomplete="new-password">

        <button type="submit">Daftar</button>
    </form>

    <p class="muted">Sudah punya akun? <a href="{{ route('login') }}">Login</a></p>
</section>
@endsection