<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'متجر بيو') - Bio Store</title>
    <link href="{{ asset('sb-admin-2/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link href="{{ asset('sb-admin-2/css/sb-admin-2.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/bio-theme.css') }}" rel="stylesheet">
</head>
<body class="bio-front">
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm bio-front-nav">
    <div class="container">
        <a class="navbar-brand font-weight-bold text-bio" href="{{ route('home') }}"><i class="fas fa-leaf ml-2"></i> BIO STORE</a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#frontNav" aria-controls="frontNav" aria-expanded="false" aria-label="فتح القائمة">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="frontNav">
            <ul class="navbar-nav mr-auto">
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">الرئيسية</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#products">المنتجات</a></li>
                @guest
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">تسجيل الدخول</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">إنشاء حساب</a></li>
                @else
                    <li class="nav-item"><a class="nav-link" href="{{ route('admin.dashboard') }}">لوحة الإدارة</a></li>
                    <li class="nav-item"><form action="{{ route('logout') }}" method="POST">@csrf <button class="btn btn-link nav-link" type="submit">تسجيل الخروج</button></form></li>
                @endguest
            </ul>
        </div>
    </div>
</nav>

@if (!View::hasSection('hideHero'))
<header class="bio-hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <span class="bio-eyebrow">مرحبًا بكم في</span>
                <h1>متجر بيو</h1>
                <p>تصفح منتجاتنا واختر ما يناسبك من الأصناف المتوفرة.</p>
                <a href="#products" class="btn btn-bio btn-lg">تصفح المنتجات</a>
            </div>
            <div class="col-lg-4 d-none d-lg-block text-center">
                <i class="fas fa-store bio-hero-icon"></i>
            </div>
        </div>
    </div>
</header>
@endif

<main class="container py-5">
    @yield('content')
</main>

<footer class="bio-footer">
    <div class="container d-flex flex-column flex-md-row justify-content-between">
        <span>© {{ date('Y') }} Bio Store - جميع الحقوق محفوظة.</span>
        <span>متجر بيو</span>
    </div>
</footer>

<script src="{{ asset('sb-admin-2/vendor/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('sb-admin-2/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
