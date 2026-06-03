@extends('layouts.master')

@section('content')
    <!-- Article Hero -->
    <section class="relative py-20 overflow-hidden bg-gradient-to-br from-primary-50 via-purple-50 to-pink-50 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900">
        <div class="floating-shapes">
            <div class="shape shape-1"></div>
            <div class="shape shape-2"></div>
            <div class="shape shape-3"></div>
        </div>

        <div class="container mx-auto px-4 relative z-10">
            <div class="max-w-4xl mx-auto">
                <!-- Breadcrumb -->
                <nav class="flex items-center space-x-2 space-x-reverse text-sm mb-8 animate-slide-up">
                    <a href="index.html" class="text-gray-600 dark:text-gray-400 hover:text-primary-600 dark:hover:text-primary-400 transition-colors">خانه</a>
                    <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd"/>
                    </svg>
                    <a href="#" class="text-gray-600 dark:text-gray-400 hover:text-primary-600 dark:hover:text-primary-400 transition-colors">برنامه‌نویسی</a>
                    <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd"/>
                    </svg>
                    <span class="text-gray-900 dark:text-white font-medium">آموزش React</span>
                </nav>

                <!-- Category Badge -->
                <div class="mb-6 animate-slide-up" style="animation-delay: 0.1s;">
                    <span class="inline-flex items-center px-4 py-2 bg-white/80 dark:bg-gray-800/80 backdrop-blur-sm rounded-full text-sm font-medium text-primary-600 dark:text-primary-400 border border-primary-200 dark:border-primary-800">
                        <svg class="w-4 h-4 ml-2" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M2 6a2 2 0 012-2h6a2 2 0 012 2v8a2 2 0 01-2 2H4a2 2 0 01-2-2V6zM14.553 7.106A1 1 0 0014 8v4a1 1 0 00.553.894l2 1A1 1 0 0018 13V7a1 1 0 00-1.447-.894l-2 1z"/>
                        </svg>
                        آموزش برنامه‌نویسی
                    </span>
                </div>

                <!-- Title -->
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-black text-gray-900 dark:text-white mb-6 leading-tight animate-slide-up" style="animation-delay: 0.2s;">
                    آموزش جامع React برای مبتدیان: از صفر تا صد
                </h1>

                <!-- Meta Info -->
                <div class="flex flex-wrap items-center gap-6 mb-8 animate-slide-up" style="animation-delay: 0.3s;">
                    <!-- Author -->
                    <div class="flex items-center space-x-3 space-x-reverse">
                        <div class="w-12 h-12 bg-gradient-to-br from-primary-500 to-purple-600 rounded-full flex items-center justify-center ring-4 ring-white dark:ring-gray-800">
                            <span class="text-lg font-bold text-white">ع</span>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-900 dark:text-white">علی محمدی</p>
                            <p class="text-xs text-gray-600 dark:text-gray-400">توسعه‌دهنده فرانت‌اند</p>
                        </div>
                    </div>

                    <div class="h-8 w-px bg-gray-300 dark:bg-gray-700"></div>

                    <!-- Date -->
                    <div class="flex items-center space-x-2 space-x-reverse text-gray-600 dark:text-gray-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <span class="text-sm font-medium">۱۵ اردیبهشت ۱۴۰۵</span>
                    </div>

                    <div class="h-8 w-px bg-gray-300 dark:bg-gray-700"></div>

                    <!-- Reading Time -->
                    <div class="flex items-center space-x-2 space-x-reverse text-gray-600 dark:text-gray-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span class="text-sm font-medium">۱۲ دقیقه مطالعه</span>
                    </div>

                    <div class="h-8 w-px bg-gray-300 dark:bg-gray-700"></div>

                    <!-- Views -->
                    <div class="flex items-center space-x-2 space-x-reverse text-gray-600 dark:text-gray-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                        <span class="text-sm font-medium">۲,۳۴۵ بازدید</span>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-wrap items-center gap-4 animate-slide-up" style="animation-delay: 0.4s;">
                    <button class="flex items-center space-x-2 space-x-reverse px-6 py-3 bg-white dark:bg-gray-800 text-gray-900 dark:text-white rounded-xl hover:shadow-lg transition-all duration-300 border border-gray-200 dark:border-gray-700 group">
                        <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                        </svg>
                        <span class="font-medium">۱۲۳</span>
                    </button>

                    <button class="flex items-center space-x-2 space-x-reverse px-6 py-3 bg-white dark:bg-gray-800 text-gray-900 dark:text-white rounded-xl hover:shadow-lg transition-all duration-300 border border-gray-200 dark:border-gray-700 group">
                        <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                        </svg>
                        <span class="font-medium">ذخیره</span>
                    </button>

                    <button class="flex items-center space-x-2 space-x-reverse px-6 py-3 bg-gradient-to-r from-primary-600 to-purple-600 text-white rounded-xl hover:shadow-lg hover:shadow-primary-500/50 transition-all duration-300 group">
                        <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/>
                        </svg>
                        <span class="font-medium">اشتراک‌گذاری</span>
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Image -->
    <section class="py-12 bg-white dark:bg-gray-900">
        <div class="container mx-auto px-4">
            <div class="max-w-5xl mx-auto">
                <div class="relative rounded-3xl overflow-hidden shadow-2xl group">
                    <img src="https://images.unsplash.com/photo-1633356122544-f134324a6cee?w=1200&h=600&fit=crop"
                         alt="React Tutorial"
                         class="w-full h-[400px] md:h-[500px] object-cover transform group-hover:scale-105 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Article Content -->
    <article class="py-16 bg-white dark:bg-gray-900">
        <div class="container mx-auto px-4">
            <div class="max-w-7xl mx-auto">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
                    <!-- Main Content -->
                    <div class="lg:col-span-8">
                        <!-- Table of Contents -->
                        <div class="bg-gradient-to-br from-primary-50 to-purple-50 dark:from-gray-800 dark:to-gray-800 rounded-2xl p-8 mb-12 border border-primary-100 dark:border-gray-700">
                            <div class="flex items-center space-x-3 space-x-reverse mb-6">
                                <div class="w-10 h-10 bg-gradient-to-br from-primary-500 to-purple-600 rounded-lg flex items-center justify-center">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/>
                                    </svg>
                                </div>
                                <h2 class="text-2xl font-bold text-gray-900 dark:text-white">فهرست مطالب</h2>
                            </div>
                            <ul class="space-y-3">
                                <li>
                                    <a href="#intro" class="flex items-center space-x-3 space-x-reverse text-gray-700 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 transition-colors group">
                                        <span class="w-2 h-2 bg-primary-500 rounded-full group-hover:scale-150 transition-transform"></span>
                                        <span class="font-medium">مقدمه</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="#why-react" class="flex items-center space-x-3 space-x-reverse text-gray-700 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 transition-colors group">
                                        <span class="w-2 h-2 bg-primary-500 rounded-full group-hover:scale-150 transition-transform"></span>
                                        <span class="font-medium">چرا React؟</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="#installation" class="flex items-center space-x-3 space-x-reverse text-gray-700 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 transition-colors group">
                                        <span class="w-2 h-2 bg-primary-500 rounded-full group-hover:scale-150 transition-transform"></span>
                                        <span class="font-medium">نصب و راه‌اندازی</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="#first-component" class="flex items-center space-x-3 space-x-reverse text-gray-700 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 transition-colors group">
                                        <span class="w-2 h-2 bg-primary-500 rounded-full group-hover:scale-150 transition-transform"></span>
                                        <span class="font-medium">اولین کامپوننت</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="#conclusion" class="flex items-center space-x-3 space-x-reverse text-gray-700 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 transition-colors group">
                                        <span class="w-2 h-2 bg-primary-500 rounded-full group-hover:scale-150 transition-transform"></span>
                                        <span class="font-medium">نتیجه‌گیری</span>
                                    </a>
                                </li>
                            </ul>
                        </div>

                        <!-- Article Body -->
                        <div class="article-content prose prose-lg max-w-none">
                            <!-- Introduction -->
                            <div id="intro" class="mb-12">
                                <h2 class="flex items-center space-x-3 space-x-reverse">
                                    <span class="w-1 h-8 bg-gradient-to-b from-primary-500 to-purple-600 rounded-full"></span>
                                    <span>مقدمه</span>
                                </h2>
                                <p class="text-lg leading-relaxed">
                                    React یکی از محبوب‌ترین کتابخانه‌های JavaScript برای ساخت رابط‌های کاربری است که توسط فیسبوک توسعه یافته است. این کتابخانه به شما امکان می‌دهد تا اپلیکیشن‌های وب تعاملی و پویا بسازید.
                                </p>
                                <p>
                                    در این مقاله، ما به صورت گام به گام با React آشنا می‌شویم و یاد می‌گیریم چگونه اولین اپلیکیشن خود را با این کتابخانه قدرتمند بسازیم.
                                </p>
                            </div>

                            <!-- Why React -->
                            <div id="why-react" class="mb-12">
                                <h2 class="flex items-center space-x-3 space-x-reverse">
                                    <span class="w-1 h-8 bg-gradient-to-b from-primary-500 to-purple-600 rounded-full"></span>
                                    <span>چرا React؟</span>
                                </h2>
                                <p>
                                    React دارای مزایای متعددی است که آن را به انتخاب اول توسعه‌دهندگان تبدیل کرده است:
                                </p>
                                <ul class="space-y-3">
                                    <li class="flex items-start space-x-3 space-x-reverse">
                                        <svg class="w-6 h-6 text-green-500 mt-1 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                        </svg>
                                        <span><strong>کامپوننت محور:</strong> امکان ساخت کامپوننت‌های قابل استفاده مجدد</span>
                                    </li>
                                    <li class="flex items-start space-x-3 space-x-reverse">
                                        <svg class="w-6 h-6 text-green-500 mt-1 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                        </svg>
                                        <span><strong>Virtual DOM:</strong> عملکرد بهینه و سریع</span>
                                    </li>
                                    <li class="flex items-start space-x-3 space-x-reverse">
                                        <svg class="w-6 h-6 text-green-500 mt-1 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                        </svg>
                                        <span><strong>اکوسیستم غنی:</strong> کتابخانه‌ها و ابزارهای فراوان</span>
                                    </li>
                                    <li class="flex items-start space-x-3 space-x-reverse">
                                        <svg class="w-6 h-6 text-green-500 mt-1 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                        </svg>
                                        <span><strong>جامعه بزرگ:</strong> پشتیبانی و منابع آموزشی فراوان</span>
                                    </li>
                                </ul>
                            </div>

                            <!-- Installation -->
                            <div id="installation" class="mb-12">
                                <h2 class="flex items-center space-x-3 space-x-reverse">
                                    <span class="w-1 h-8 bg-gradient-to-b from-primary-500 to-purple-600 rounded-full"></span>
                                    <span>نصب و راه‌اندازی</span>
                                </h2>
                                <p>
                                    برای شروع کار با React، ابتدا باید Node.js را روی سیستم خود نصب کنید. سپس می‌توانید با استفاده از Create React App، یک پروژه جدید ایجاد کنید:
                                </p>
                                <div class="relative group">
                                    <div class="absolute -inset-1 bg-gradient-to-r from-primary-500 to-purple-600 rounded-lg blur opacity-25 group-hover:opacity-50 transition duration-300"></div>
                                    <pre class="relative bg-gray-900 text-gray-100 p-6 rounded-lg overflow-x-auto"><code class="language-bash">npx create-react-app my-app
cd my-app
npm start</code></pre>
                                </div>
                                <p class="mt-4">
                                    این دستورات یک پروژه React جدید ایجاد می‌کنند و سرور توسعه را اجرا می‌کنند. پروژه شما در آدرس <code>http://localhost:3000</code> در دسترس خواهد بود.
                                </p>
                            </div>

                            <!-- First Component -->
                            <div id="first-component" class="mb-12">
                                <h2 class="flex items-center space-x-3 space-x-reverse">
                                    <span class="w-1 h-8 bg-gradient-to-b from-primary-500 to-purple-600 rounded-full"></span>
                                    <span>اولین کامپوننت</span>
                                </h2>
                                <p>
                                    حالا بیایید اولین کامپوننت React خود را بسازیم. یک کامپوننت ساده که یک پیام خوش‌آمدگویی نمایش می‌دهد:
                                </p>
                                <div class="relative group">
                                    <div class="absolute -inset-1 bg-gradient-to-r from-primary-500 to-purple-600 rounded-lg blur opacity-25 group-hover:opacity-50 transition duration-300"></div>
                                    <pre class="relative bg-gray-900 text-gray-100 p-6 rounded-lg overflow-x-auto"><code class="language-jsx">import React from 'react';

function Welcome() {
  return (
    &lt;div className="welcome"&gt;
      &lt;h1&gt;به React خوش آمدید!&lt;/h1&gt;
      &lt;p&gt;این اولین کامپوننت شماست.&lt;/p&gt;
    &lt;/div&gt;
  );
}

export default Welcome;</code></pre>
                                </div>
                            </div>

                            <!-- Important Note -->
                            <div class="bg-gradient-to-br from-amber-50 to-orange-50 dark:from-amber-900/20 dark:to-orange-900/20 border-r-4 border-amber-500 rounded-xl p-6 my-8">
                                <div class="flex items-start space-x-4 space-x-reverse">
                                    <div class="flex-shrink-0">
                                        <div class="w-10 h-10 bg-amber-500 rounded-lg flex items-center justify-center">
                                            <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                                            </svg>
                                        </div>
                                    </div>
                                    <div>
                                        <h3 class="text-lg font-bold text-amber-900 dark:text-amber-200 mb-2">نکته مهم</h3>
                                        <p class="text-amber-800 dark:text-amber-300 leading-relaxed">
                                            همیشه به یاد داشته باشید که نام کامپوننت‌های React باید با حرف بزرگ شروع شوند. این یک قرارداد مهم در React است که به تشخیص کامپوننت‌ها از تگ‌های HTML کمک می‌کند.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Conclusion -->
                            <div id="conclusion" class="mb-12">
                                <h2 class="flex items-center space-x-3 space-x-reverse">
                                    <span class="w-1 h-8 bg-gradient-to-b from-primary-500 to-purple-600 rounded-full"></span>
                                    <span>نتیجه‌گیری</span>
                                </h2>
                                <p>
                                    در این مقاله با مفاهیم پایه React آشنا شدیم و یاد گرفتیم چگونه یک پروژه React راه‌اندازی کنیم و اولین کامپوننت خود را بسازیم. این تنها شروع سفر شماست و React قابلیت‌های بسیار بیشتری دارد که در مقالات بعدی به آن‌ها خواهیم پرداخت.
                                </p>
                                <blockquote class="border-r-4 border-primary-500 pr-6 py-4 my-6 bg-primary-50 dark:bg-primary-900/20 rounded-lg">
                                    <p class="text-gray-700 dark:text-gray-300 italic">
                                        "یادگیری React مانند یادگیری یک زبان جدید است - در ابتدا سخت به نظر می‌رسد، اما با تمرین و پشتکار، به زودی روان خواهید شد."
                                    </p>
                                </blockquote>
                            </div>

                            <!-- Tags -->
                            <div class="border-t border-gray-200 dark:border-gray-700 pt-8 mt-12">
                                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">برچسب‌ها</h3>
                                <div class="flex flex-wrap gap-3">
                                    <span class="px-4 py-2 bg-gradient-to-r from-primary-500 to-purple-600 text-white rounded-full text-sm font-medium hover:shadow-lg transition-shadow cursor-pointer">React</span>
                                    <span class="px-4 py-2 bg-gradient-to-r from-blue-500 to-cyan-600 text-white rounded-full text-sm font-medium hover:shadow-lg transition-shadow cursor-pointer">JavaScript</span>
                                    <span class="px-4 py-2 bg-gradient-to-r from-green-500 to-emerald-600 text-white rounded-full text-sm font-medium hover:shadow-lg transition-shadow cursor-pointer">فرانت‌اند</span>
                                    <span class="px-4 py-2 bg-gradient-to-r from-pink-500 to-rose-600 text-white rounded-full text-sm font-medium hover:shadow-lg transition-shadow cursor-pointer">آموزش</span>
                                    <span class="px-4 py-2 bg-gradient-to-r from-orange-500 to-amber-600 text-white rounded-full text-sm font-medium hover:shadow-lg transition-shadow cursor-pointer">مبتدی</span>
                                </div>
                            </div>

                            <!-- Share Buttons -->
                            <div class="border-t border-gray-200 dark:border-gray-700 pt-8 mt-8">
                                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">این مقاله را به اشتراک بگذارید</h3>
                                <div class="flex flex-wrap gap-3">
                                    <button class="flex items-center space-x-2 space-x-reverse px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-xl transition-colors">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                                        </svg>
                                        <span>فیسبوک</span>
                                    </button>
                                    <button class="flex items-center space-x-2 space-x-reverse px-6 py-3 bg-sky-500 hover:bg-sky-600 text-white rounded-xl transition-colors">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
                                        </svg>
                                        <span>توییتر</span>
                                    </button>
                                    <button class="flex items-center space-x-2 space-x-reverse px-6 py-3 bg-blue-700 hover:bg-blue-800 text-white rounded-xl transition-colors">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                                        </svg>
                                        <span>لینکدین</span>
                                    </button>
                                    <button class="flex items-center space-x-2 space-x-reverse px-6 py-3 bg-green-600 hover:bg-green-700 text-white rounded-xl transition-colors">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
                                        </svg>
                                        <span>واتساپ</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Sidebar -->
                    <aside class="lg:col-span-4">
                        <div class="sticky top-24 space-y-8">
                            <!-- Author Card -->
                            <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-lg border border-gray-200 dark:border-gray-700">
                                <div class="text-center">
                                    <div class="relative inline-block mb-4">
                                        <div class="w-24 h-24 bg-gradient-to-br from-primary-500 to-purple-600 rounded-full flex items-center justify-center ring-4 ring-primary-100 dark:ring-primary-900">
                                            <span class="text-3xl font-bold text-white">ع</span>
                                        </div>
                                        <div class="absolute bottom-0 right-0 w-6 h-6 bg-green-500 rounded-full border-4 border-white dark:border-gray-800"></div>
                                    </div>
                                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">علی محمدی</h3>
                                    <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">توسعه‌دهنده فرانت‌اند و مدرس React</p>
                                    <p class="text-sm text-gray-700 dark:text-gray-300 leading-relaxed mb-6">
                                        بیش از ۵ سال تجربه در توسعه وب و علاقه‌مند به آموزش و اشتراک دانش
                                    </p>
                                    <button class="w-full px-6 py-3 bg-gradient-to-r from-primary-600 to-purple-600 text-white rounded-xl hover:shadow-lg hover:shadow-primary-500/50 transition-all duration-300 font-medium">
                                        دنبال کردن
                                    </button>
                                </div>
                            </div>

                            <!-- Related Articles -->
                            <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-lg border border-gray-200 dark:border-gray-700">
                                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-6 flex items-center space-x-2 space-x-reverse">
                                    <svg class="w-6 h-6 text-primary-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9 4.804A7.968 7.968 0 005.5 4c-1.255 0-2.443.29-3.5.804v10A7.969 7.969 0 015.5 14c1.669 0 3.218.51 4.5 1.385A7.962 7.962 0 0114.5 14c1.255 0 2.443.29 3.5.804v-10A7.968 7.968 0 0014.5 4c-1.255 0-2.443.29-3.5.804V12a1 1 0 11-2 0V4.804z"/>
                                    </svg>
                                    <span>مقالات مرتبط</span>
                                </h3>
                                <div class="space-y-4">
                                    <a href="#" class="group block">
                                        <div class="flex space-x-4 space-x-reverse">
                                            <img src="https://images.unsplash.com/photo-1555066931-4365d14bab8c?w=100&h=100&fit=crop"
                                                 alt="Article"
                                                 class="w-20 h-20 rounded-lg object-cover group-hover:scale-105 transition-transform">
                                            <div class="flex-1">
                                                <h4 class="font-semibold text-gray-900 dark:text-white group-hover:text-primary-600 dark:group-hover:text-primary-400 transition-colors line-clamp-2 mb-2">
                                                    آموزش Hooks در React
                                                </h4>
                                                <p class="text-xs text-gray-600 dark:text-gray-400">۱۰ اردیبهشت ۱۴۰۵</p>
                                            </div>
                                        </div>
                                    </a>
                                    <div class="border-t border-gray-200 dark:border-gray-700"></div>
                                    <a href="#" class="group block">
                                        <div class="flex space-x-4 space-x-reverse">
                                            <img src="https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=100&h=100&fit=crop"
                                                 alt="Article"
                                                 class="w-20 h-20 rounded-lg object-cover group-hover:scale-105 transition-transform">
                                            <div class="flex-1">
                                                <h4 class="font-semibold text-gray-900 dark:text-white group-hover:text-primary-600 dark:group-hover:text-primary-400 transition-colors line-clamp-2 mb-2">
                                                    مدیریت State در React
                                                </h4>
                                                <p class="text-xs text-gray-600 dark:text-gray-400">۵ اردیبهشت ۱۴۰۵</p>
                                            </div>
                                        </div>
                                    </a>
                                    <div class="border-t border-gray-200 dark:border-gray-700"></div>
                                    <a href="#" class="group block">
                                        <div class="flex space-x-4 space-x-reverse">
                                            <img src="https://images.unsplash.com/photo-1461749280684-dccba630e2f6?w=100&h=100&fit=crop"
                                                 alt="Article"
                                                 class="w-20 h-20 rounded-lg object-cover group-hover:scale-105 transition-transform">
                                            <div class="flex-1">
                                                <h4 class="font-semibold text-gray-900 dark:text-white group-hover:text-primary-600 dark:group-hover:text-primary-400 transition-colors line-clamp-2 mb-2">
                                                    React Router برای مبتدیان
                                                </h4>
                                                <p class="text-xs text-gray-600 dark:text-gray-400">۱ اردیبهشت ۱۴۰۵</p>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </aside>
                </div>
            </div>
        </div>
    </article>

    <!-- Comments Section -->
    <section class="py-16 bg-gray-50 dark:bg-gray-800">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto">
                <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-8 flex items-center space-x-3 space-x-reverse">
                    <svg class="w-8 h-8 text-primary-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10c0 3.866-3.582 7-8 7a8.841 8.841 0 01-4.083-.98L2 17l1.083-3.917A7.02 7.02 0 012 10c0-3.866 3.582-7 8-7s8 3.134 8 7zM7 9H5v2h2V9zm8 0h-2v2h2V9zM9 9h2v2H9V9z" clip-rule="evenodd"/>
                    </svg>
                    <span>نظرات (۱۲)</span>
                </h2>

                <!-- Comment Form -->
                <div class="bg-white dark:bg-gray-900 rounded-2xl p-8 shadow-lg border border-gray-200 dark:border-gray-700 mb-8">
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-6">نظر خود را بنویسید</h3>
                    <form class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">نام</label>
                                <input type="text"
                                       class="w-full px-4 py-3 bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all"
                                       placeholder="نام شما">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">ایمیل</label>
                                <input type="email"
                                       class="w-full px-4 py-3 bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all"
                                       placeholder="email@example.com">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">نظر شما</label>
                            <textarea rows="5"
                                      class="w-full px-4 py-3 bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all resize-none"
                                      placeholder="نظر خود را بنویسید..."></textarea>
                        </div>
                        <button type="submit"
                                class="px-8 py-3 bg-gradient-to-r from-primary-600 to-purple-600 text-white rounded-xl hover:shadow-lg hover:shadow-primary-500/50 transition-all duration-300 font-medium">
                            ارسال نظر
                        </button>
                    </form>
                </div>

                <!-- Comments List -->
                <div class="space-y-6">
                    <!-- Comment 1 -->
                    <div class="bg-white dark:bg-gray-900 rounded-2xl p-6 shadow-lg border border-gray-200 dark:border-gray-700">
                        <div class="flex items-start space-x-4 space-x-reverse">
                            <div class="flex-shrink-0">
                                <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-cyan-600 rounded-full flex items-center justify-center">
                                    <span class="text-lg font-bold text-white">م</span>
                                </div>
                            </div>
                            <div class="flex-1">
                                <div class="flex items-center justify-between mb-2">
                                    <div>
                                        <h4 class="font-bold text-gray-900 dark:text-white">محمد رضایی</h4>
                                        <p class="text-sm text-gray-600 dark:text-gray-400">۲ روز پیش</p>
                                    </div>
                                    <button class="text-primary-600 hover:text-primary-700 text-sm font-medium">پاسخ</button>
                                </div>
                                <p class="text-gray-700 dark:text-gray-300 leading-relaxed">
                                    مقاله بسیار عالی و کاربردی بود. توضیحات خیلی واضح و قابل فهم بودند. ممنون از زحمات شما 🙏
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Comment 2 -->
                    <div class="bg-white dark:bg-gray-900 rounded-2xl p-6 shadow-lg border border-gray-200 dark:border-gray-700">
                        <div class="flex items-start space-x-4 space-x-reverse">
                            <div class="flex-shrink-0">
                                <div class="w-12 h-12 bg-gradient-to-br from-pink-500 to-rose-600 rounded-full flex items-center justify-center">
                                    <span class="text-lg font-bold text-white">س</span>
                                </div>
                            </div>
                            <div class="flex-1">
                                <div class="flex items-center justify-between mb-2">
                                    <div>
                                        <h4 class="font-bold text-gray-900 dark:text-white">سارا احمدی</h4>
                                        <p class="text-sm text-gray-600 dark:text-gray-400">۵ روز پیش</p>
                                    </div>
                                    <button class="text-primary-600 hover:text-primary-700 text-sm font-medium">پاسخ</button>
                                </div>
                                <p class="text-gray-700 dark:text-gray-300 leading-relaxed">
                                    من تازه شروع به یادگیری React کردم و این مقاله خیلی بهم کمک کرد. آیا مقاله‌ای در مورد Hooks هم دارید؟
                                </p>

                                <!-- Reply -->
                                <div class="mt-4 pr-8 border-r-2 border-primary-500">
                                    <div class="flex items-start space-x-4 space-x-reverse">
                                        <div class="flex-shrink-0">
                                            <div class="w-10 h-10 bg-gradient-to-br from-primary-500 to-purple-600 rounded-full flex items-center justify-center">
                                                <span class="text-sm font-bold text-white">ع</span>
                                            </div>
                                        </div>
                                        <div class="flex-1">
                                            <div class="flex items-center justify-between mb-2">
                                                <div>
                                                    <h4 class="font-bold text-gray-900 dark:text-white">علی محمدی <span class="text-xs bg-primary-100 dark:bg-primary-900 text-primary-600 dark:text-primary-400 px-2 py-1 rounded-full mr-2">نویسنده</span></h4>
                                                    <p class="text-sm text-gray-600 dark:text-gray-400">۴ روز پیش</p>
                                                </div>
                                            </div>
                                            <p class="text-gray-700 dark:text-gray-300 leading-relaxed">
                                                سلام سارا جان! خوشحالم که مقاله براتون مفید بوده. بله، مقاله جامعی در مورد Hooks دارم که به زودی منتشر می‌شه 😊
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Comment 3 -->
                    <div class="bg-white dark:bg-gray-900 rounded-2xl p-6 shadow-lg border border-gray-200 dark:border-gray-700">
                        <div class="flex items-start space-x-4 space-x-reverse">
                            <div class="flex-shrink-0">
                                <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-emerald-600 rounded-full flex items-center justify-center">
                                    <span class="text-lg font-bold text-white">ح</span>
                                </div>
                            </div>
                            <div class="flex-1">
                                <div class="flex items-center justify-between mb-2">
                                    <div>
                                        <h4 class="font-bold text-gray-900 dark:text-white">حسین کریمی</h4>
                                        <p class="text-sm text-gray-600 dark:text-gray-400">۱ هفته پیش</p>
                                    </div>
                                    <button class="text-primary-600 hover:text-primary-700 text-sm font-medium">پاسخ</button>
                                </div>
                                <p class="text-gray-700 dark:text-gray-300 leading-relaxed">
                                    عالی بود! کدهای نمونه خیلی کمک کننده بودند. منتظر مقالات بعدی هستم 👍
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Load More Comments -->
                <div class="text-center mt-8">
                    <button class="px-8 py-3 bg-white dark:bg-gray-900 text-gray-700 dark:text-gray-300 border-2 border-gray-300 dark:border-gray-600 rounded-xl hover:border-primary-500 hover:text-primary-600 transition-all duration-300 font-medium">
                        نمایش نظرات بیشتر
                    </button>
                </div>
            </div>
        </div>
    </section>
@endsection
