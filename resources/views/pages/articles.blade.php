@extends('layouts.master')

@section('content')
    <!-- هدر صفحه -->
    <section class="page-hero">
        <div class="container">
            <h1>مقالات</h1>
            <p>جدیدترین مقالات و آموزش‌های تخصصی</p>
        </div>
    </section>

    <!-- جستجو و فیلتر -->
    <section class="search-filter">
        <div class="container">
            <div class="search-filter-inner">
                <div class="search-box">
                    <input type="text" id="searchInput" placeholder="جستجو در مقالات...">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
                <div class="filter-tags">
                    <button class="filter-tag active" data-filter="all">همه</button>
                    <button class="filter-tag" data-filter="programming">برنامه‌نویسی</button>
                    <button class="filter-tag" data-filter="design">طراحی</button>
                    <button class="filter-tag" data-filter="technology">فناوری</button>
                    <button class="filter-tag" data-filter="tutorial">آموزش</button>
                </div>
            </div>
        </div>
    </section>

    <!-- لیست مقالات -->
    <section class="section">
        <div class="container">
            <div class="articles-grid">
                <!-- مقاله 1 -->
                <article class="article-card" data-category="programming">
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

                <!-- مقاله 2 -->
                <article class="article-card" data-category="design">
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
                        <a href="{{ route('article', 1) }}" class="card-link">
                            ادامه مطلب
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                            </svg>
                        </a>
                    </div>
                </article>

                <!-- مقاله 3 -->
                <article class="article-card" data-category="technology">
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

                <!-- مقاله 4 -->
                <article class="article-card" data-category="programming">
                    <div class="card-thumb" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);">
                        <div class="card-thumb-overlay"></div>
                    </div>
                    <div class="card-body">
                        <div class="card-meta">
                            <span>
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:1rem;height:1rem">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                ۸ اردیبهشت ۱۴۰۵
                            </span>
                            <span>•</span>
                            <span>۸ دقیقه مطالعه</span>
                        </div>
                        <span class="card-tag">برنامه‌نویسی</span>
                        <h3 class="card-title">معماری Clean Code در JavaScript</h3>
                        <p class="card-excerpt">اصول و تکنیک‌های نوشتن کد تمیز و قابل نگهداری در جاوااسکریپت. بهترین شیوه‌ها برای توسعه‌دهندگان حرفه‌ای.</p>
                        <a href="#" class="card-link">
                            ادامه مطلب
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                            </svg>
                        </a>
                    </div>
                </article>

                <!-- مقاله 5 -->
                <article class="article-card" data-category="tutorial">
                    <div class="card-thumb" style="background: linear-gradient(135deg, #30cfd0 0%, #330867 100%);">
                        <div class="card-thumb-overlay"></div>
                    </div>
                    <div class="card-body">
                        <div class="card-meta">
                            <span>
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:1rem;height:1rem">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                ۵ اردیبهشت ۱۴۰۵
                            </span>
                            <span>•</span>
                            <span>۱۰ دقیقه مطالعه</span>
                        </div>
                        <span class="card-tag">آموزش</span>
                        <h3 class="card-title">راهنمای کامل Git و GitHub</h3>
                        <p class="card-excerpt">از صفر تا صد کار با Git و GitHub. یاد بگیرید چگونه پروژه‌های خود را مدیریت و با تیم همکاری کنید.</p>
                        <a href="#" class="card-link">
                            ادامه مطلب
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                            </svg>
                        </a>
                    </div>
                </article>

                <!-- مقاله 6 -->
                <article class="article-card" data-category="design">
                    <div class="card-thumb" style="background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);">
                        <div class="card-thumb-overlay"></div>
                    </div>
                    <div class="card-body">
                        <div class="card-meta">
                            <span>
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:1rem;height:1rem">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                ۳ اردیبهشت ۱۴۰۵
                            </span>
                            <span>•</span>
                            <span>۶ دقیقه مطالعه</span>
                        </div>
                        <span class="card-tag">طراحی</span>
                        <h3 class="card-title">رنگ‌شناسی در طراحی وب</h3>
                        <p class="card-excerpt">اصول انتخاب و ترکیب رنگ‌ها در طراحی وب. چگونه پالت رنگی حرفه‌ای برای پروژه خود بسازید؟</p>
                        <a href="#" class="card-link">
                            ادامه مطلب
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                            </svg>
                        </a>
                    </div>
                </article>

                <!-- مقاله 7 -->
                <article class="article-card" data-category="technology">
                    <div class="card-thumb" style="background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 100%);">
                        <div class="card-thumb-overlay"></div>
                    </div>
                    <div class="card-body">
                        <div class="card-meta">
                            <span>
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:1rem;height:1rem">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                ۱ اردیبهشت ۱۴۰۵
                            </span>
                            <span>•</span>
                            <span>۹ دقیقه مطالعه</span>
                        </div>
                        <span class="card-tag">فناوری</span>
                        <h3 class="card-title">Web3 و آینده اینترنت</h3>
                        <p class="card-excerpt">آشنایی با مفهوم Web3 و تکنولوژی‌های بلاکچین. چگونه اینترنت در حال تغییر است؟</p>
                        <a href="#" class="card-link">
                            ادامه مطلب
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                            </svg>
                        </a>
                    </div>
                </article>

                <!-- مقاله 8 -->
                <article class="article-card" data-category="programming">
                    <div class="card-thumb" style="background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%);">
                        <div class="card-thumb-overlay"></div>
                    </div>
                    <div class="card-body">
                        <div class="card-meta">
                            <span>
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:1rem;height:1rem">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                ۲۸ فروردین ۱۴۰۵
                            </span>
                            <span>•</span>
                            <span>۷ دقیقه مطالعه</span>
                        </div>
                        <span class="card-tag">برنامه‌نویسی</span>
                        <h3 class="card-title">بهینه‌سازی عملکرد در Next.js</h3>
                        <p class="card-excerpt">تکنیک‌های پیشرفته برای بهبود سرعت و عملکرد اپلیکیشن‌های Next.js. از SSR تا ISR و بهینه‌سازی تصاویر.</p>
                        <a href="#" class="card-link">
                            ادامه مطلب
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                            </svg>
                        </a>
                    </div>
                </article>

                <!-- مقاله 9 -->
                <article class="article-card" data-category="tutorial">
                    <div class="card-thumb" style="background: linear-gradient(135deg, #ff6e7f 0%, #bfe9ff 100%);">
                        <div class="card-thumb-overlay"></div>
                    </div>
                    <div class="card-body">
                        <div class="card-meta">
                            <span>
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:1rem;height:1rem">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                ۲۵ فروردین ۱۴۰۵
                            </span>
                            <span>•</span>
                            <span>۱۲ دقیقه مطالعه</span>
                        </div>
                        <span class="card-tag">آموزش</span>
                        <h3 class="card-title">ساخت API با Node.js و Express</h3>
                        <p class="card-excerpt">آموزش گام به گام ساخت RESTful API با Node.js و Express. از نصب تا دیپلوی و امنیت.</p>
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
@endsection
