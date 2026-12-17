@extends('layouts.front')
@section('title', 'إنشاء حساب')
@section('hideHero', '1')

@section('content')
<div class="card bio-auth-card shadow-sm">
    <div class="card-body p-4">
        <h1 class="h3 font-weight-bold text-bio mb-4">إنشاء حساب</h1>
        <form method="POST" action="{{ route('register') }}">
            @csrf
            <div class="form-group">
                <label for="name">الاسم</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" autocomplete="name" maxlength="191" required autofocus>
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label for="email">البريد الإلكتروني</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" autocomplete="email" maxlength="191" required>
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label for="password">كلمة المرور</label>
                <input id="password" name="password" type="password" class="form-control @error('password') is-invalid @enderror" autocomplete="new-password" minlength="8" required>
                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label for="password_confirmation">تأكيد كلمة المرور</label>
                <input id="password_confirmation" name="password_confirmation" type="password" class="form-control" autocomplete="new-password" minlength="8" required>
            </div>
            <button type="submit" class="btn btn-bio btn-block">تسجيل</button>
        </form>
        <p class="text-center mt-3 mb-0">لديك حساب؟ <a href="{{ route('login') }}" class="text-bio">تسجيل الدخول</a></p>
    </div>
</div>
@endsection
