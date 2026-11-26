@extends('layouts.app')

@section('title', 'Login')

@section('content')
<section class="card">
    <h2>Login</h2>

    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ url('/login') }}" novalidate>
        @csrf

        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}"
               required autocomplete="email" autofocus>

        <label for="password">Password</label>
        <input type="password" id="password" name="password"
               required autocomplete="current-password">

        <label style="display: flex; gap: .5rem; align-items: center;">
            <input type="checkbox" name="remember"> Remember me
        </label>

        <button type="submit">Masuk</button>
    </form>

    <p class="muted">Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>
</section>
@endsection