@extends('layouts.master')

@section('content')
    <!-- هیرو -->
    <section class="hero">
        <div class="container">
            <h1 class="fade-in">به <span class="gradient-text">وبلاگ فارسی</span> خوش آمدید</h1>
            <p class="fade-in-delay-1">مقالات تخصصی در زمینه برنامه‌نویسی، طراحی وب و فناوری‌های نوین</p>
            <div class="btn-group fade-in-delay-2">
                <a href="{{ route('articles') }}" class="btn btn-primary">
                    مشاهده مقالات
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:1.25rem;height:1.25rem">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
                <a href="{{ route('about') }}" class="btn btn-secondary">درباره من</a>
            </div>
        </div>
    </section>

    <!-- مقالات ویژه -->
    <section class="section">
        <div class="container">
            <h2 class="section-title">مقالات ویژه</h2>
            <div class="articles-grid">
                <!-- کارت مقاله 1 -->
                <article class="article-card fade-in" data-category="programming">
                    <div class="card-thumb" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                        <div class="card-thumb-overlay"></div>
                    </div>
                    <div class="card-body">
                        <div class="card-meta">
                            <span>
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:1rem;height:1rem">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                ۱۵ اردیبهشت ۱۴۰۵
                            </span>
                            <span>•</span>
                            <span>۵ دقیقه مطالعه</span>
                        </div>
                        <span class="card-tag">برنامه‌نویسی</span>
                        <h3 class="card-title">آموزش جامع React برای مبتدیان</h3>
                        <p class="card-excerpt">در این مقاله به صورت کامل با مفاهیم پایه React آشنا می‌شوید و یاد می‌گیرید چگونه اولین اپلیکیشن خود را بسازید.</p>
                        <a href="#" class="card-link">
                            ادامه مطلب
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                            </svg>
                        </a>
                    </div>
                </article>

                <!-- کارت مقاله 2 -->
                <article class="article-card fade-in-delay-1" data-category="design">
                    <div class="card-thumb" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                        <div class="card-thumb-overlay"></div>
                    </div>
                    <div class="card-body">
                        <div class="card-meta">
                            <span>
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:1rem;height:1rem">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                ۱۲ اردیبهشت ۱۴۰۵
                            </span>
                            <span>•</span>
                            <span>۷ دقیقه مطالعه</span>
                        </div>
                        <span class="card-tag">طراحی</span>
                        <h3 class="card-title">اصول طراحی UI/UX مدرن</h3>
                        <p class="card-excerpt">با اصول و تکنیک‌های طراحی رابط کاربری و تجربه کاربری آشنا شوید و یاد بگیرید چگونه طراحی‌های حرفه‌ای بسازید.</p>
                        <a href="#" class="card-link">
                            ادامه مطلب
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                            </svg>
                        </a>
                    </div>
                </article>

                <!-- کارت مقاله 3 -->
                <article class="article-card fade-in-delay-2" data-category="technology">
                    <div class="card-thumb" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                        <div class="card-thumb-overlay"></div>
                    </div>
                    <div class="card-body">
                        <div class="card-meta">
                            <span>
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:1rem;height:1rem">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                ۱۰ اردیبهشت ۱۴۰۵
                            </span>
                            <span>•</span>
                            <span>۶ دقیقه مطالعه</span>
                        </div>
                        <span class="card-tag">فناوری</span>
                        <h3 class="card-title">آینده هوش مصنوعی در وب</h3>
                        <p class="card-excerpt">نگاهی به آینده هوش مصنوعی و تاثیر آن بر توسعه وب. چگونه AI می‌تواند تجربه کاربری را متحول کند؟</p>
                        <a href="#" class="card-link">
                            ادامه مطلب
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                            </svg>
                        </a>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <!-- خبرنامه -->
    <section class="newsletter">
        <div class="container">
            <div class="newsletter-box">
                <h2>عضویت در خبرنامه</h2>
                <p>جدیدترین مقالات را مستقیم در ایمیل خود دریافت کنید</p>
                <form class="newsletter-form" id="newsletterForm">
                    <input type="email" placeholder="ایمیل شما" required>
                    <button type="submit">عضویت</button>
                </form>
            </div>
        </div>
    </section>
@endsection
