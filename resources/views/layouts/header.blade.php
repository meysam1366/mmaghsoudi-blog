<!DOCTYPE html>
<html lang="fa" dir="rtl" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>وبلاگ فارسی - صفحه اصلی</title>
    <meta name="description" content="وبلاگ فارسی با مقالات تخصصی در زمینه برنامه‌نویسی، طراحی و فناوری">
    <link rel="stylesheet" href="/assets/css/output.css">
    @yield('header_style')
</head>
<body>
    <!-- هدر -->
    <header class="header">
        <div class="container">
            <div class="header-inner">
                <a href="{{ route('/') }}" class="logo">{{ env('APP_NAME') }}</a>

                <nav>
                    <ul class="nav-links">
                        <li><a href="{{ route('/') }}">خانه</a></li>
                        <li><a href="{{ route('articles') }}">مقالات</a></li>
                        <li><a href="{{ route('author') }}">نویسنده</a></li>
                        <li><a href="{{ route('about') }}">درباره من</a></li>
                        <li><a href="{{ route('contact') }}">تماس</a></li>
                    </ul>
                </nav>

                <div class="header-actions">
                    <button class="icon-btn" id="themeToggle" aria-label="تغییر تم">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                        </svg>
                    </button>
                    <button class="icon-btn mobile-menu-btn" id="mobileMenuToggle" aria-label="منوی موبایل">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- منوی موبایل -->
            <nav class="mobile-menu" id="mobileMenu">
                <li><a href="{{ route('/') }}">خانه</a></li>
                <li><a href="{{ route('articles') }}">مقالات</a></li>
                <li><a href="{{ route('author') }}">نویسنده</a></li>
                <li><a href="{{ route('about') }}">درباره من</a></li>
                <li><a href="{{ route('contact') }}">تماس</a></li>
            </nav>
        </div>
    </header>
