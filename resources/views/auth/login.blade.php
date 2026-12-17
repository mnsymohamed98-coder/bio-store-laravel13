@extends('layouts.front')
@section('title', 'تسجيل الدخول')
@section('hideHero', '1')

@section('content')
<div class="card bio-auth-card shadow-sm">
    <div class="card-body p-4">
        <h1 class="h3 font-weight-bold text-bio mb-4">تسجيل الدخول</h1>
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="form-group">
                <label for="email">البريد الإلكتروني</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" autocomplete="email" required autofocus>
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label for="password">كلمة المرور</label>
                <input id="password" name="password" type="password" class="form-control @error('password') is-invalid @enderror" autocomplete="current-password" required>
                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label><input name="remember" type="checkbox" value="1" {{ old('remember') ? 'checked' : '' }}> تذكرني</label>
            </div>
            <button type="submit" class="btn btn-bio btn-block">دخول</button>
        </form>
        <p class="text-center mt-3 mb-0">ليس لديك حساب؟ <a href="{{ route('register') }}" class="text-bio">إنشاء حساب</a></p>
    </div>
</div>
@endsection
