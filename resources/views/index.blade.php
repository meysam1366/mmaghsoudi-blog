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
                @foreach ($articles_special as $article)

                    <article class="article-card fade-in" data-category="programming">
                        <div class="card-thumb">
                            <img src="{{ $article->image }}" alt="{{ $article->title }}">
                        </div>
                        <div class="card-body">
                            <div class="card-meta">
                                <span>
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:1rem;height:1rem">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    {{ verta($article->created_at)->format('%d %B %Y') }}
                                </span>
                                <span>•</span>
                                <span>{{ ceil(str_word_count($article->description) / 240); }} دقیقه مطالعه</span>
                            </div>
                            <span class="card-tag">{{ $article->category->name }}</span>
                            <h3 class="card-title"><a href="{{ route('article', $article->slug) }}">{{ $article->title }}</a></h3>
                            <p class="card-excerpt">
                                {{ strip_tags($article->excerpt) }}
                            </p>
                            <a href="{{ route('article', $article->slug) }}" class="card-link">
                                ادامه مطلب
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                                </svg>
                            </a>
                        </div>
                    </article>
                @endforeach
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
