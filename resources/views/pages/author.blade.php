@extends('layouts.master')

@section('content')
    <!-- هیرو نویسنده -->
    <section class="hero" style="padding: 4rem 0;">
        <div class="container">
            <div style="text-align: center; max-width: 800px; margin: 0 auto;">
                <!-- آواتار -->
                <div style="width: 150px; height: 150px; margin: 0 auto 2rem; border-radius: 50%; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center; font-size: 4rem; color: white; font-weight: bold; box-shadow: 0 10px 40px rgba(102, 126, 234, 0.3);">
                    م
                </div>

                <h1 class="fade-in" style="font-size: 2.5rem; margin-bottom: 0.5rem;">محمد احمدی</h1>
                <p class="fade-in-delay-1" style="font-size: 1.25rem; color: var(--text-secondary); margin-bottom: 1.5rem;">توسعه‌دهنده فول‌استک و نویسنده</p>

                <p class="fade-in-delay-2" style="font-size: 1.1rem; line-height: 1.8; color: var(--text-secondary); margin-bottom: 2rem;">
                    علاقه‌مند به یادگیری و به اشتراک‌گذاری دانش در زمینه برنامه‌نویسی و فناوری. بیش از ۵ سال تجربه در توسعه وب و ایجاد محتوای آموزشی.
                </p>

                <!-- آمار -->
                <div class="fade-in-delay-2" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 2rem; margin-bottom: 2rem;">
                    <div>
                        <div style="font-size: 2rem; font-weight: bold; color: var(--primary); margin-bottom: 0.5rem;">۴۵+</div>
                        <div style="color: var(--text-secondary);">مقاله منتشر شده</div>
                    </div>
                    <div>
                        <div style="font-size: 2rem; font-weight: bold; color: var(--primary); margin-bottom: 0.5rem;">۱۲K+</div>
                        <div style="color: var(--text-secondary);">بازدید ماهانه</div>
                    </div>
                    <div>
                        <div style="font-size: 2rem; font-weight: bold; color: var(--primary); margin-bottom: 0.5rem;">۵+</div>
                        <div style="color: var(--text-secondary);">سال تجربه</div>
                    </div>
                </div>

                <!-- شبکه‌های اجتماعی -->
                <div class="social-links fade-in-delay-2" style="justify-content: center;">
                    <a href="#" class="social-link" aria-label="تلگرام">
                        <svg fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 0C5.373 0 0 5.373 0 12s5.373 12 12 12 12-5.373 12-12S18.627 0 12 0zm5.894 8.221l-1.97 9.28c-.145.658-.537.818-1.084.508l-3-2.21-1.446 1.394c-.14.18-.357.295-.6.295-.002 0-.003 0-.005 0l.213-3.054 5.56-5.022c.24-.213-.054-.334-.373-.121l-6.869 4.326-2.96-.924c-.64-.203-.658-.64.135-.954l11.566-4.458c.538-.196 1.006.128.832.941z"/>
                        </svg>
                    </a>
                    <a href="#" class="social-link" aria-label="گیت‌هاب">
                        <svg fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/>
                        </svg>
                    </a>
                    <a href="#" class="social-link" aria-label="لینکدین">
                        <svg fill="currentColor" viewBox="0 0 24 24">
                            <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                        </svg>
                    </a>
                    <a href="#" class="social-link" aria-label="توییتر">
                        <svg fill="currentColor" viewBox="0 0 24 24">
                            <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- مقالات نویسنده -->
    <section class="section">
        <div class="container">
            <h2 class="section-title">آخرین مقالات</h2>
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

                <!-- کارت مقاله 4 -->
                <article class="article-card fade-in" data-category="tutorial">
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
                        <span class="card-tag">آموزش</span>
                        <h3 class="card-title">راهنمای کامل Tailwind CSS</h3>
                        <p class="card-excerpt">یاد بگیرید چگونه با Tailwind CSS طراحی‌های مدرن و ریسپانسیو بسازید. از مفاهیم پایه تا پیشرفته.</p>
                        <a href="#" class="card-link">
                            ادامه مطلب
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                            </svg>
                        </a>
                    </div>
                </article>

                <!-- کارت مقاله 5 -->
                <article class="article-card fade-in-delay-1" data-category="programming">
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
                        <span class="card-tag">برنامه‌نویسی</span>
                        <h3 class="card-title">معماری Clean Code در جاوااسکریپت</h3>
                        <p class="card-excerpt">اصول و تکنیک‌های نوشتن کد تمیز و قابل نگهداری در جاوااسکریپت. بهترین شیوه‌ها و الگوهای طراحی.</p>
                        <a href="#" class="card-link">
                            ادامه مطلب
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                            </svg>
                        </a>
                    </div>
                </article>

                <!-- کارت مقاله 6 -->
                <article class="article-card fade-in-delay-2" data-category="design">
                    <div class="card-thumb" style="background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);">
                        <div class="card-thumb-overlay"></div>
                    </div>
                    <div class="card-body">
                        <div class="card-meta">
                            <span>
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:1rem;height:1rem">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                ۲ اردیبهشت ۱۴۰۵
                            </span>
                            <span>•</span>
                            <span>۶ دقیقه مطالعه</span>
                        </div>
                        <span class="card-tag">طراحی</span>
                        <h3 class="card-title">انیمیشن در CSS: راهنمای جامع</h3>
                        <p class="card-excerpt">یاد بگیرید چگونه با CSS انیمیشن‌های جذاب و روان بسازید. از transitions ساده تا keyframes پیشرفته.</p>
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
