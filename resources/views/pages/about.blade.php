@extends('layouts.master')

@section('content')
    <!-- هیرو صفحه -->
    <section class="hero" style="padding: 3rem 0;">
        <div class="container">
            <div style="text-align: center; max-width: 700px; margin: 0 auto;">
                <h1 class="fade-in" style="font-size: 2.5rem; margin-bottom: 1rem;">درباره من</h1>
                <p class="fade-in-delay-1" style="font-size: 1.25rem; color: var(--text-secondary);">داستان من و این وبلاگ</p>
            </div>
        </div>
    </section>

    <!-- محتوای اصلی -->
    <section class="section">
        <div class="container">
            <div style="max-width: 900px; margin: 0 auto;">
                <!-- تصویر و معرفی -->
                <div style="display: grid; grid-template-columns: 1fr; gap: 3rem; margin-bottom: 4rem;">
                    <div class="fade-in" style="text-align: center;">
                        <div style="width: 200px; height: 200px; margin: 0 auto 2rem; border-radius: 50%; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center; font-size: 5rem; color: white; font-weight: bold; box-shadow: 0 20px 60px rgba(102, 126, 234, 0.3);">
                            م
                        </div>
                    </div>

                    <div class="fade-in-delay-1" style="line-height: 1.8; color: var(--text-secondary);">
                        <p style="margin-bottom: 1.5rem; font-size: 1.1rem;">
                            سلام! من محمد احمدی هستم، یک توسعه‌دهنده فول‌استک با بیش از ۵ سال تجربه در زمینه توسعه وب. علاقه‌مند به یادگیری فناوری‌های جدید و به اشتراک‌گذاری دانش با دیگران.
                        </p>
                        <p style="margin-bottom: 1.5rem; font-size: 1.1rem;">
                            این وبلاگ را در سال ۱۴۰۰ راه‌اندازی کردم تا تجربیات و دانش خود را در زمینه برنامه‌نویسی، طراحی وب و فناوری‌های نوین با جامعه فارسی‌زبان به اشتراک بگذارم. هدف من کمک به توسعه‌دهندگان مبتدی و حرفه‌ای برای یادگیری بهتر و سریع‌تر است.
                        </p>
                        <p style="font-size: 1.1rem;">
                            من معتقدم که یادگیری یک فرآیند مداوم است و همیشه چیزهای جدیدی برای یاد گرفتن وجود دارد. امیدوارم محتوای این وبلاگ برای شما مفید باشد.
                        </p>
                    </div>
                </div>

                <!-- مهارت‌ها -->
                <div style="margin-bottom: 4rem;">
                    <h2 class="section-title">مهارت‌ها و تخصص‌ها</h2>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem;">
                        <div class="fade-in" style="background: var(--card-bg); padding: 2rem; border-radius: 1rem; border: 1px solid var(--border-color); transition: all 0.3s ease;">
                            <div style="width: 3rem; height: 3rem; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 0.75rem; display: flex; align-items: center; justify-content: center; margin-bottom: 1rem;">
                                <svg fill="none" stroke="white" viewBox="0 0 24 24" style="width: 1.5rem; height: 1.5rem;">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/>
                                </svg>
                            </div>
                            <h3 style="font-size: 1.25rem; margin-bottom: 0.5rem;">توسعه فرانت‌اند</h3>
                            <p style="color: var(--text-secondary); line-height: 1.6;">React, Vue, JavaScript, TypeScript, Tailwind CSS</p>
                        </div>

                        <div class="fade-in-delay-1" style="background: var(--card-bg); padding: 2rem; border-radius: 1rem; border: 1px solid var(--border-color); transition: all 0.3s ease;">
                            <div style="width: 3rem; height: 3rem; background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); border-radius: 0.75rem; display: flex; align-items: center; justify-content: center; margin-bottom: 1rem;">
                                <svg fill="none" stroke="white" viewBox="0 0 24 24" style="width: 1.5rem; height: 1.5rem;">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2m-2-4h.01M17 16h.01"/>
                                </svg>
                            </div>
                            <h3 style="font-size: 1.25rem; margin-bottom: 0.5rem;">توسعه بک‌اند</h3>
                            <p style="color: var(--text-secondary); line-height: 1.6;">Node.js, Express, Python, Django, REST API</p>
                        </div>

                        <div class="fade-in-delay-2" style="background: var(--card-bg); padding: 2rem; border-radius: 1rem; border: 1px solid var(--border-color); transition: all 0.3s ease;">
                            <div style="width: 3rem; height: 3rem; background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); border-radius: 0.75rem; display: flex; align-items: center; justify-content: center; margin-bottom: 1rem;">
                                <svg fill="none" stroke="white" viewBox="0 0 24 24" style="width: 1.5rem; height: 1.5rem;">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"/>
                                </svg>
                            </div>
                            <h3 style="font-size: 1.25rem; margin-bottom: 0.5rem;">پایگاه داده</h3>
                            <p style="color: var(--text-secondary); line-height: 1.6;">MongoDB, PostgreSQL, MySQL, Redis</p>
                        </div>

                        <div class="fade-in" style="background: var(--card-bg); padding: 2rem; border-radius: 1rem; border: 1px solid var(--border-color); transition: all 0.3s ease;">
                            <div style="width: 3rem; height: 3rem; background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); border-radius: 0.75rem; display: flex; align-items: center; justify-content: center; margin-bottom: 1rem;">
                                <svg fill="none" stroke="white" viewBox="0 0 24 24" style="width: 1.5rem; height: 1.5rem;">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                                </svg>
                            </div>
                            <h3 style="font-size: 1.25rem; margin-bottom: 0.5rem;">DevOps</h3>
                            <p style="color: var(--text-secondary); line-height: 1.6;">Docker, Git, CI/CD, Linux, AWS</p>
                        </div>

                        <div class="fade-in-delay-1" style="background: var(--card-bg); padding: 2rem; border-radius: 1rem; border: 1px solid var(--border-color); transition: all 0.3s ease;">
                            <div style="width: 3rem; height: 3rem; background: linear-gradient(135deg, #30cfd0 0%, #330867 100%); border-radius: 0.75rem; display: flex; align-items: center; justify-content: center; margin-bottom: 1rem;">
                                <svg fill="none" stroke="white" viewBox="0 0 24 24" style="width: 1.5rem; height: 1.5rem;">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/>
                                </svg>
                            </div>
                            <h3 style="font-size: 1.25rem; margin-bottom: 0.5rem;">طراحی UI/UX</h3>
                            <p style="color: var(--text-secondary); line-height: 1.6;">Figma, Adobe XD, طراحی رابط کاربری</p>
                        </div>

                        <div class="fade-in-delay-2" style="background: var(--card-bg); padding: 2rem; border-radius: 1rem; border: 1px solid var(--border-color); transition: all 0.3s ease;">
                            <div style="width: 3rem; height: 3rem; background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%); border-radius: 0.75rem; display: flex; align-items: center; justify-content: center; margin-bottom: 1rem;">
                                <svg fill="none" stroke="white" viewBox="0 0 24 24" style="width: 1.5rem; height: 1.5rem;">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <h3 style="font-size: 1.25rem; margin-bottom: 0.5rem;">توسعه موبایل</h3>
                            <p style="color: var(--text-secondary); line-height: 1.6;">React Native, Flutter, اپلیکیشن موبایل</p>
                        </div>
                    </div>
                </div>

                <!-- مسیر شغلی -->
                <div style="margin-bottom: 4rem;">
                    <h2 class="section-title">مسیر من</h2>
                    <div style="position: relative; padding-right: 2rem;">
                        <!-- خط عمودی -->
                        <div style="position: absolute; right: 0; top: 0; bottom: 0; width: 2px; background: var(--border-color);"></div>

                        <!-- مرحله 1 -->
                        <div class="fade-in" style="position: relative; margin-bottom: 3rem; padding-right: 2rem;">
                            <div style="position: absolute; right: -0.5rem; top: 0; width: 1rem; height: 1rem; background: var(--primary); border-radius: 50%; border: 3px solid var(--bg-primary);"></div>
                            <div style="background: var(--card-bg); padding: 1.5rem; border-radius: 1rem; border: 1px solid var(--border-color);">
                                <div style="color: var(--primary); font-weight: 600; margin-bottom: 0.5rem;">۱۴۰۰ - اکنون</div>
                                <h3 style="font-size: 1.25rem; margin-bottom: 0.5rem;">توسعه‌دهنده فول‌استک ارشد</h3>
                                <p style="color: var(--text-secondary); line-height: 1.6;">کار بر روی پروژه‌های بزرگ و مدیریت تیم توسعه. تمرکز بر معماری نرم‌افزار و بهینه‌سازی عملکرد.</p>
                            </div>
                        </div>

                        <!-- مرحله 2 -->
                        <div class="fade-in-delay-1" style="position: relative; margin-bottom: 3rem; padding-right: 2rem;">
                            <div style="position: absolute; right: -0.5rem; top: 0; width: 1rem; height: 1rem; background: var(--primary); border-radius: 50%; border: 3px solid var(--bg-primary);"></div>
                            <div style="background: var(--card-bg); padding: 1.5rem; border-radius: 1rem; border: 1px solid var(--border-color);">
                                <div style="color: var(--primary); font-weight: 600; margin-bottom: 0.5rem;">۱۳۹۸ - ۱۴۰۰</div>
                                <h3 style="font-size: 1.25rem; margin-bottom: 0.5rem;">توسعه‌دهنده فرانت‌اند</h3>
                                <p style="color: var(--text-secondary); line-height: 1.6;">توسعه رابط کاربری با React و Vue. یادگیری عمیق JavaScript و فریمورک‌های مدرن.</p>
                            </div>
                        </div>

                        <!-- مرحله 3 -->
                        <div class="fade-in-delay-2" style="position: relative; margin-bottom: 3rem; padding-right: 2rem;">
                            <div style="position: absolute; right: -0.5rem; top: 0; width: 1rem; height: 1rem; background: var(--primary); border-radius: 50%; border: 3px solid var(--bg-primary);"></div>
                            <div style="background: var(--card-bg); padding: 1.5rem; border-radius: 1rem; border: 1px solid var(--border-color);">
                                <div style="color: var(--primary); font-weight: 600; margin-bottom: 0.5rem;">۱۳۹۶ - ۱۳۹۸</div>
                                <h3 style="font-size: 1.25rem; margin-bottom: 0.5rem;">توسعه‌دهنده جونیور</h3>
                                <p style="color: var(--text-secondary); line-height: 1.6;">شروع کار حرفه‌ای در زمینه توسعه وب. یادگیری HTML, CSS, JavaScript و مفاهیم پایه.</p>
                            </div>
                        </div>

                        <!-- مرحله 4 -->
                        <div class="fade-in" style="position: relative; padding-right: 2rem;">
                            <div style="position: absolute; right: -0.5rem; top: 0; width: 1rem; height: 1rem; background: var(--primary); border-radius: 50%; border: 3px solid var(--bg-primary);"></div>
                            <div style="background: var(--card-bg); padding: 1.5rem; border-radius: 1rem; border: 1px solid var(--border-color);">
                                <div style="color: var(--primary); font-weight: 600; margin-bottom: 0.5rem;">۱۳۹۲ - ۱۳۹۶</div>
                                <h3 style="font-size: 1.25rem; margin-bottom: 0.5rem;">دانشجوی مهندسی کامپیوتر</h3>
                                <p style="color: var(--text-secondary); line-height: 1.6;">تحصیل در رشته مهندسی کامپیوتر و شروع یادگیری برنامه‌نویسی به صورت جدی.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ارزش‌ها -->
                <div style="margin-bottom: 4rem;">
                    <h2 class="section-title">ارزش‌های من</h2>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem;">
                        <div class="fade-in" style="background: var(--card-bg); padding: 2rem; border-radius: 1rem; border: 1px solid var(--border-color); text-align: center;">
                            <div style="width: 4rem; height: 4rem; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem;">
                                <svg fill="none" stroke="white" viewBox="0 0 24 24" style="width: 2rem; height: 2rem;">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                </svg>
                            </div>
                            <h3 style="font-size: 1.25rem; margin-bottom: 0.5rem;">یادگیری مداوم</h3>
                            <p style="color: var(--text-secondary); line-height: 1.6;">همیشه در حال یادگیری و به‌روز ماندن با آخرین فناوری‌ها</p>
                        </div>

                        <div class="fade-in-delay-1" style="background: var(--card-bg); padding: 2rem; border-radius: 1rem; border: 1px solid var(--border-color); text-align: center;">
                            <div style="width: 4rem; height: 4rem; background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem;">
                                <svg fill="none" stroke="white" viewBox="0 0 24 24" style="width: 2rem; height: 2rem;">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                            </div>
                            <h3 style="font-size: 1.25rem; margin-bottom: 0.5rem;">همکاری تیمی</h3>
                            <p style="color: var(--text-secondary); line-height: 1.6;">اعتقاد به قدرت کار تیمی و به اشتراک‌گذاری دانش</p>
                        </div>

                        <div class="fade-in-delay-2" style="background: var(--card-bg); padding: 2rem; border-radius: 1rem; border: 1px solid var(--border-color); text-align: center;">
                            <div style="width: 4rem; height: 4rem; background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem;">
                                <svg fill="none" stroke="white" viewBox="0 0 24 24" style="width: 2rem; height: 2rem;">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <h3 style="font-size: 1.25rem; margin-bottom: 0.5rem;">کیفیت کد</h3>
                            <p style="color: var(--text-secondary); line-height: 1.6;">نوشتن کد تمیز، قابل نگهداری و مستند</p>
                        </div>

                        <div class="fade-in" style="background: var(--card-bg); padding: 2rem; border-radius: 1rem; border: 1px solid var(--border-color); text-align: center;">
                            <div style="width: 4rem; height: 4rem; background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem;">
                                <svg fill="none" stroke="white" viewBox="0 0 24  24" style="width: 2rem; height: 2rem;">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                                </svg>
                            </div>
                            <h3 style="font-size: 1.25rem; margin-bottom: 0.5rem;">حل مسئله</h3>
                            <p style="color: var(--text-secondary); line-height: 1.6;">رویکرد خلاقانه و منطقی برای حل چالش‌های پیچیده</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
