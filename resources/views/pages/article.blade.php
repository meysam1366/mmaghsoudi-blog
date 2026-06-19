@extends('layouts.master')

@section('content')
    <div class="bg-gray-50 dark:bg-gray-900 py-8 md:py-12">
        <div class="container mx-auto px-4 max-w-7xl">

            <!-- مسیر راهنما (Breadcrumb) -->
            <nav class="mb-8 text-sm text-gray-500 dark:text-gray-400 flex items-center gap-2">
                <a href="{{ route('/') }}" class="hover:text-indigo-600 transition">خانه</a>
                <svg class="w-4 h-4 rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
                <a href="{{ route('articles') }}" class="hover:text-indigo-600 transition">مقالات</a>
                <svg class="w-4 h-4 rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
                <span class="text-gray-800 dark:text-gray-200 font-medium">{{ $article->title }}</span>
            </nav>

            <!-- لایه‌بندی اصلی (گرید) -->
            <div class="lg:grid lg:grid-cols-12 lg:gap-10">

                <!-- ستون محتوای اصلی -->
                <main class="lg:col-span-8">

                    <!-- هدر مقاله -->
                    <header class="mb-8">
                        <span
                            class="inline-block px-3 py-1 text-xs font-semibold text-indigo-600 bg-indigo-100 dark:text-indigo-400 dark:bg-indigo-900/30 rounded-full mb-4">
                            {{ $article->category->name }}
                        </span>
                        <h1
                            class="text-3xl md:text-4xl lg:text-5xl font-extrabold text-gray-900 dark:text-white leading-tight mb-6">
                            {{ $article->title }}
                        </h1>

                        <!-- اطلاعات نویسنده و تاریخ -->
                        <div class="flex items-center gap-4 border-b border-gray-200 dark:border-gray-700 pb-6">
                            <img src="{{ $article->author->avatar ?? 'https://ui-avatars.com/api/?name=' . str_replace(' ', '+', $article->author->name) }}"
                                alt="{{ $article->author->name }}"
                                class="w-12 h-12 rounded-full object-cover ring-2 ring-white dark:ring-gray-800">
                            <div>
                                <p class="font-bold text-gray-900 dark:text-white">{{ $article->author->name }}</p>
                                <div class="flex items-center gap-3 text-sm text-gray-500 dark:text-gray-400 mt-1">
                                    <span>{{ verta($article->created_at)->format('j d F Y') }}</span>
                                    <span>·</span>
                                    <span>{{ $article->reading_time }} دقیقه مطالعه</span>
                                    <span>·</span>
                                    <span>{{ number_format($article->views) }} بازدید</span>
                                </div>
                            </div>
                        </div>
                    </header>

                    <!-- تصویر شاخص -->
                    <div class="mb-10 rounded-3xl overflow-hidden shadow-xl">
                        <img src="{{ $article->image }}" alt="{{ $article->title }}"
                            class="w-full h-auto object-cover aspect-video">
                    </div>

                    <!-- بدنه مقاله -->
                    <article
                        class="prose prose-lg dark:prose-invert max-w-none prose-headings:font-bold prose-a:text-indigo-600 dark:prose-a:text-indigo-400 prose-blockquote:border-indigo-500 prose-blockquote:bg-indigo-50 dark:prose-blockquote:bg-gray-800 prose-blockquote:rounded-r-lg prose-blockquote:py-1 prose-img:rounded-2xl">

                        {!! $article->description !!}

                    </article>

                    <!-- دکمه‌های اشتراک‌گذاری و لایک -->
                    <div
                        class="mt-12 pt-6 border-t border-gray-200 dark:border-gray-700 flex flex-wrap items-center justify-between gap-4">
                        <form action="{{ route('articles', $article->id) }}" method="POST">
                            @csrf
                            <button type="submit"
                                class="inline-flex items-center gap-2 px-5 py-2.5 bg-red-50 dark:bg-red-900/20 text-red-600 dark:text-red-400 rounded-full font-medium hover:bg-red-100 dark:hover:bg-red-900/40 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                </svg>
                                پسندیدم
                            </button>
                        </form>

                        <div class="flex items-center gap-2">
                            <span class="text-sm text-gray-500 dark:text-gray-400 ml-2">اشتراک‌گذاری:</span>
                            <a href="https://t.me/share/url?url={{ request()->url() }}" target="_blank"
                                class="w-10 h-10 flex items-center justify-center rounded-full bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-300 hover:bg-blue-500 hover:text-white transition">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M12 0C5.373 0 0 5.373 0 12s5.373 12 12 12 12-5.373 12-12S18.627 0 12 0zm5.894 8.221l-1.97 9.28c-.145.658-.537.818-1.084.508l-3-2.21-1.446 1.394c-.14.18-.357.295-.6.295-.002 0-.003 0-.005 0l.213-3.054 5.56-5.022c.24-.213-.054-.334-.373-.121l-6.869 4.326-2.96-.924c-.64-.203-.658-.64.135-.954l11.566-4.458c.538-.196 1.006.128.832.941z" />
                                </svg>
                            </a>
                            <a href="https://twitter.com/intent/tweet?url={{ request()->url() }}" target="_blank"
                                class="w-10 h-10 flex items-center justify-center rounded-full bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-300 hover:bg-sky-500 hover:text-white transition">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z" />
                                </svg>
                            </a>
                        </div>
                    </div>

                </main>

                <!-- ستون سایدبار -->
                <aside class="hidden lg:block lg:col-span-4">
                    <div class="sticky top-8 space-y-8">

                        <!-- کارت نویسنده -->
                        <div
                            class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-100 dark:border-gray-700 text-center">
                            <img src="{{ $article->author->avatar ?? 'https://ui-avatars.com/api/?name=' . str_replace(' ', '+', $article->author->name) }}"
                                alt="{{ $article->author->name }}"
                                class="w-20 h-20 rounded-full mx-auto mb-4 ring-4 ring-indigo-50 dark:ring-gray-700">
                            <h3 class="font-bold text-gray-900 dark:text-white text-lg">{{ $article->author->name }}</h3>
                            <p class="text-sm text-gray-500 dark:text-gray-400 mt-2 leading-relaxed">
                                {{ $article->author->bio }}</p>
                            <a href="{{ route('author', $article->author->id) }}"
                                class="mt-4 inline-block w-full text-center px-4 py-2 bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200 rounded-lg font-medium hover:bg-indigo-600 hover:text-white transition">
                                مشاهده پروفایل
                            </a>
                        </div>

                        <!-- فهرست مطالب -->
                        <div
                            class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-100 dark:border-gray-700">
                            <h3 class="font-bold text-gray-900 dark:text-white text-lg mb-4">فهرست مطالب</h3>
                            <ul class="space-y-3 text-sm">
                                <li><a href="#"
                                        class="flex items-center gap-2 text-gray-600 dark:text-gray-400 hover:text-indigo-600 dark:hover:text-indigo-400 transition"><span
                                            class="w-1.5 h-1.5 rounded-full bg-indigo-500"></span>ری‌اکت چیست؟</a></li>
                                <li><a href="#"
                                        class="flex items-center gap-2 text-gray-600 dark:text-gray-400 hover:text-indigo-600 dark:hover:text-indigo-400 transition"><span
                                            class="w-1.5 h-1.5 rounded-full bg-indigo-500"></span>مزایای استفاده از
                                        React</a></li>
                                <li><a href="#"
                                        class="flex items-center gap-2 text-gray-600 dark:text-gray-400 hover:text-indigo-600 dark:hover:text-indigo-400 transition"><span
                                            class="w-1.5 h-1.5 rounded-full bg-indigo-500"></span>نمونه کد ساده در React</a>
                                </li>
                            </ul>
                        </div>

                    </div>
                </aside>

            </div>

            <!-- مقالات مرتبط -->
            {{-- <article
                class="group bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                <div class="aspect-video overflow-hidden">
                    <img src="{{ $article->image ?? 'https://picsum.photos/seed/' . $article->id . '/800/400' }}"
                        alt="{{ $article->title }}"
                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                </div>
                <div class="p-6">
                    <div class="flex items-center gap-3 text-xs text-gray-500 dark:text-gray-400 mb-3">
                        <span
                            class="px-2.5 py-1 bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 rounded-full font-medium">{{ $article->category->name }}</span>
                        <span>{{ verta($article->created_at)->format('j F Y') }}</span>
                    </div>
                    <h3
                        class="font-bold text-gray-900 dark:text-white text-lg mb-3 line-clamp-2 leading-relaxed group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition">
                        {{ $article->title }}
                    </h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400 line-clamp-3 leading-relaxed">
                        {{ Str::limit($article->excerpt, 120) }}
                    </p>
                    <a href="{{ route('articles', $article->slug) }}"
                        class="inline-flex items-center gap-2 mt-5 text-sm font-semibold text-indigo-600 dark:text-indigo-400 hover:gap-3 transition-all">
                        ادامه مطلب
                        <svg class="w-4 h-4 rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                    </a>
                </div>
            </article> --}}

        </div>
    </div>
@endsection
