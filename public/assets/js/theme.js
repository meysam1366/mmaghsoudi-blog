// ===== تم تاریک/روشن =====
const themeToggleBtns = document.querySelectorAll('#themeToggle');
const html = document.documentElement;

// بارگذاری تم ذخیره‌شده
const savedTheme = localStorage.getItem('theme') || 'light';
html.setAttribute('data-theme', savedTheme);

themeToggleBtns.forEach(btn => {
    btn.addEventListener('click', () => {
        const current = html.getAttribute('data-theme');
        const next = current === 'dark' ? 'light' : 'dark';
        html.setAttribute('data-theme', next);
        localStorage.setItem('theme', next);
    });
});

// ===== منوی موبایل =====
const mobileMenuBtns = document.querySelectorAll('#mobileMenuToggle');
const mobileMenus = document.querySelectorAll('#mobileMenu');

mobileMenuBtns.forEach((btn, i) => {
    btn.addEventListener('click', () => {
        mobileMenus[i]?.classList.toggle('open');
    });
});

// ===== فیلتر مقالات =====
const filterTags = document.querySelectorAll('.filter-tag');
const articleCards = document.querySelectorAll('.article-card[data-category]');

filterTags.forEach(tag => {
    tag.addEventListener('click', () => {
        filterTags.forEach(t => t.classList.remove('active'));
        tag.classList.add('active');

        const category = tag.dataset.filter;

        articleCards.forEach(card => {
            if (category === 'all' || card.dataset.category === category) {
                card.style.display = '';
                card.style.animation = 'fadeInUp 0.4s ease forwards';
            } else {
                card.style.display = 'none';
            }
        });
    });
});

// ===== جستجو =====
const searchInput = document.querySelector('#searchInput');

if (searchInput) {
    searchInput.addEventListener('input', (e) => {
              const query = e.target.value.toLowerCase().trim();

        articleCards.forEach(card => {
            const title = card.querySelector('.card-title')?.textContent.toLowerCase() || '';
            const excerpt = card.querySelector('.card-excerpt')?.textContent.toLowerCase() || '';
            const tag = card.querySelector('.card-tag')?.textContent.toLowerCase() || '';

            if (title.includes(query) || excerpt.includes(query) || tag.includes(query)) {
                card.style.display = '';
                card.style.animation = 'fadeInUp 0.4s ease forwards';
            } else {
                card.style.display = 'none';
            }
        });
    });
}

// ===== فرم خبرنامه =====
const newsletterForm = document.querySelector('#newsletterForm');

if (newsletterForm) {
    newsletterForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const email = newsletterForm.querySelector('input[type="email"]').value;
        showToast('ایمیل شما با موفقیت ثبت شد!');
        newsletterForm.reset();
    });
}

// ===== فرم تماس =====
const contactForm = document.querySelector('#contactForm');

if (contactForm) {
    contactForm.addEventListener('submit', (e) => {
        e.preventDefault();
        showToast('پیام شما با موفقیت ارسال شد!');
        contactForm.reset();
    });
}

// ===== نمایش پیام موفقیت =====
function showToast(message) {
    const toast = document.createElement('div');
    toast.className = 'toast';
    toast.textContent = message;
    document.body.appendChild(toast);

    setTimeout(() => toast.classList.add('show'), 100);
    setTimeout(() => {
        toast.classList.remove('show');
        setTimeout(() => toast.remove(), 400);
    }, 3000);
}

// ===== لینک فعال در منو =====
const currentPath = window.location.pathname.split('/').pop() || '';
document.querySelectorAll('.nav-links a, .mobile-menu a').forEach(link => {
    const href = link.getAttribute('href');
    if (href === currentPath || (currentPath === '' && href === '')) {
        link.classList.add('active');
    }
});
