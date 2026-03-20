/**
 * PROJECT: twelve-feb-three
 * VERSION: 1.0.0 (Stable)
 * FEATURES: GSAP Deep Animation, 3D Interactive Card, Stable Form, Instant Accordion
 */

"use strict";

document.addEventListener('DOMContentLoaded', () => {
    
    // --- 1. ПРОВЕРКА ИНИЦИАЛИЗАЦИИ ---
    const isGsapLoaded = typeof gsap !== 'undefined';
    
    // Мгновенная инициализация иконок (чтобы не ждали анимаций)
    if (typeof lucide !== 'undefined') lucide.createIcons();

    /* ============================================================
       2. МГНОВЕННЫЙ ФУНКЦИОНАЛ (Без GSAP)
       ============================================================ */

    // Мобильное меню
    const burger = document.getElementById('burger');
    const menu = document.getElementById('mobile-menu');
    const navLinks = document.querySelectorAll('.mobile-nav__link');

    const toggleMenu = () => {
        burger?.classList.toggle('active');
        menu?.classList.toggle('active');
        document.body.style.overflow = menu?.classList.contains('active') ? 'hidden' : '';
    };

    burger?.addEventListener('click', toggleMenu);
    navLinks.forEach(link => link.addEventListener('click', toggleMenu));

    // Аккордеон (Секция Блог)
    const blogItems = document.querySelectorAll('.blog-item');
    blogItems.forEach(item => {
        item.addEventListener('click', function() {
            const isActive = this.classList.contains('active');
            blogItems.forEach(el => el.classList.remove('active')); // Закрыть остальные
            if (!isActive) this.classList.add('active'); // Открыть текущий
        });
    });

    // Логика формы и капчи (Статичная работа)
    let captchaRes;
    const qEl = document.getElementById('captcha-question');
    const aInp = document.getElementById('captcha-answer');

    const generateCaptcha = () => {
        const a = Math.floor(Math.random() * 10), b = Math.floor(Math.random() * 10);
        captchaRes = a + b;
        if (qEl) qEl.innerText = `${a} + ${b} =`;
    };
    generateCaptcha();

    const contactForm = document.getElementById('ajax-form');
    contactForm?.addEventListener('submit', function(e) {
        e.preventDefault();
        if (parseInt(aInp.value) !== captchaRes) {
            // Тряска поля при ошибке
            if (isGsapLoaded) gsap.to(aInp, { x: 10, repeat: 5, yoyo: true, duration: 0.05 });
            aInp.value = '';
            generateCaptcha();
            return;
        }

        const btn = this.querySelector('button');
        btn.disabled = true;
        btn.innerText = 'Синхронизация...';

        setTimeout(() => {
            this.style.display = 'none';
            const success = document.getElementById('form-success');
            if (success) success.style.display = 'block';
            if (typeof lucide !== 'undefined') lucide.createIcons();
        }, 1500);
    });

    // Валидация телефона (только цифры)
    document.getElementById('phone')?.addEventListener('input', (e) => {
        e.target.value = e.target.value.replace(/\D/g, '');
    });

    /* ============================================================
       3. ИНТЕРАКТИВ (Hero 3D Card & Spotlight)
       ============================================================ */

    const heroSection = document.querySelector('.hero');
    const card = document.getElementById('interactive-card');

    if (heroSection && card && isGsapLoaded) {
        heroSection.addEventListener('mousemove', (e) => {
            const { clientX, clientY } = e;
            const xPos = (clientX / window.innerWidth) - 0.5;
            const yPos = (clientY / window.innerHeight) - 0.5;

            gsap.to(card, {
                duration: 0.6,
                rotateY: xPos * 30,
                rotateX: -yPos * 30,
                ease: "power2.out",
                overwrite: true
            });
        });

        heroSection.addEventListener('mouseleave', () => {
            gsap.to(card, {
                duration: 1,
                rotateY: 0,
                rotateX: 0,
                ease: "elastic.out(1, 0.5)"
            });
        });
    }

    // Эффект прожектора на карточках услуг
    document.querySelectorAll('.service-card').forEach(sCard => {
        sCard.addEventListener('mousemove', (e) => {
            const rect = sCard.getBoundingClientRect();
            sCard.style.setProperty('--mouse-x', `${e.clientX - rect.left}px`);
            sCard.style.setProperty('--mouse-y', `${e.clientY - rect.top}px`);
        });
    });

    /* ============================================================
       4. GSAP АНИМАЦИИ (Погрузка контента)
       ============================================================ */

    if (!isGsapLoaded) {
        // Страховка: если GSAP не загрузился, просто всё показываем
        document.body.style.opacity = "1";
        document.querySelectorAll('.hero__content > *, .service-card, .timeline__item, .counter-item')
                .forEach(el => el.style.opacity = "1");
        return;
    }

    gsap.registerPlugin(ScrollTrigger);
    document.body.style.opacity = "1";

    // Появление Hero (Заголовок, текст, кнопки)
    gsap.to(".hero__content > *", {
        opacity: 1,
        y: 0,
        stagger: 0.1,
        duration: 1,
        ease: "power3.out"
    });

    // Глубокий проход по секциям
    const scrollReveal = (selector, trigger) => {
        gsap.to(gsap.utils.toArray(selector), {
            scrollTrigger: {
                trigger: trigger,
                start: "top 85%",
            },
            opacity: 1,
            y: 0,
            stagger: 0.15,
            duration: 0.8
        });
    };

    scrollReveal(".service-card", ".services__grid");
    scrollReveal(".counter-item", ".counters-grid");
    scrollReveal(".blog-item", ".blog__accordion");
    scrollReveal(".footer__col", ".footer");

    // Секция Стратегии (Timeline)
    gsap.to(".timeline__progress", {
        height: "100%",
        ease: "none",
        scrollTrigger: {
            trigger: ".timeline",
            start: "top 70%",
            end: "bottom 80%",
            scrub: 1
        }
    });

    gsap.utils.toArray(".timeline__item").forEach((item) => {
        gsap.to(item, {
            scrollTrigger: { trigger: item, start: "top 85%" },
            opacity: 1,
            y: 0,
            duration: 0.8
        });
    });

    // Анимация чисел счетчика
    document.querySelectorAll('.counter').forEach(counter => {
        const target = +counter.getAttribute('data-target');
        gsap.to(counter, {
            innerText: target,
            duration: 2.5,
            snap: { innerText: (target % 1 === 0) ? 1 : 0.1 },
            scrollTrigger: { trigger: counter, start: "top 90%" },
            onUpdate: function() {
                if (target % 1 !== 0) {
                    counter.innerText = parseFloat(counter.innerText).toFixed(1);
                }
            }
        });
    });

    // Cookie Popup
    const cp = document.getElementById('cookie-popup');
    if (cp && !localStorage.getItem('twelve_cookies')) {
        setTimeout(() => {
            gsap.to(cp, { bottom: 30, opacity: 1, duration: 1, ease: "back.out" });
        }, 3000);
    }
    document.getElementById('cookie-accept')?.addEventListener('click', () => {
        localStorage.setItem('twelve_cookies', 'true');
        gsap.to(cp, { bottom: -150, opacity: 0, duration: 0.5 });
    });

    // Финальный пересчет триггеров после загрузки всех ресурсов
    window.addEventListener('load', () => {
        ScrollTrigger.refresh();
    });
});