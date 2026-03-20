<?php

$fullDomain = strtolower($_SERVER['HTTP_HOST'] ?? '');
$fullDomain = explode(':', $fullDomain)[0];

$parts = explode('.', $fullDomain);
$domainSlug = count($parts) >= 2
        ? $parts[count($parts) - 2]
        : $fullDomain;

$domainTitle = ucwords(str_replace('-', ' ', $domainSlug));

?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $domainTitle ?> | Экспертный консалтинг</title>
    
    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><rect width=%22100%22 height=%22100%22 rx=%2220%22 fill=%22%232d3a30%22/><circle cx=%2250%22 cy=%2250%22 r=%2225%22 fill=%22%23cfff04%22/></svg>">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&family=Syne:wght@700;800&display=swap" rel="stylesheet">
    
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script> и <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header class="header">
        <div class="container header__container">
            <a href="./#hero" class="logo">
                <span class="logo__dot"></span>
                <span class="logo__text"><?= $domainTitle ?></span>
            </a>
            
            <nav class="nav" id="nav">
                <ul class="nav__list">
                    <li><a href="./#hero" class="nav__link">Главная</a></li>
                    <li><a href="./#services" class="nav__link">Услуги</a></li>
                    <li><a href="./#strategy" class="nav__link">Стратегии</a></li>
                    <li><a href="./#expertise" class="nav__link">Экспертиза</a></li>
                    <li><a href="./#blog" class="nav__link">Блог</a></li>
                </ul>
            </nav>

            <div class="header__actions">
                <a href="./#contact" class="btn btn--header">Связаться</a>
                <button class="burger" id="burger" aria-label="Menu">
                    <span></span>
                </button>
            </div>
        </div>
    </header>
    <main class="legal-page">
    <section class="pages">
        <div class="container">

            <span class="hero__badge">Privacy & Security</span>
            <h1 class="section-title">Политика обработки персональных данных</h1>

            <div class="legal-content">
                <div class="legal-section">
                    <h2>1. Общие положения</h2>
                    <p>
                        Настоящая политика обработки персональных данных (далее —
                        «Политика») определяет порядок и условия обработки персональных
                        данных, предпринимаемые платформой <strong><?= $domainTitle ?></strong> (далее — «Оператор»), и
                        устанавливает меры по обеспечению безопасности этих данных в соответствии с европейскими стандартами конфиденциальности.
                    </p>
                    <p>
                        1.1. Важнейшей целью и условием осуществления своей деятельности
                        Оператор считает соблюдение прав и свобод человека при
                        обработке его персональных данных, включая защиту прав на
                        неприкосновенность частной жизни и личную тайну.
                    </p>
                </div>

                <div class="legal-section">
                    <h2>2. Основные понятия</h2>
                    <ul class="pages__list">
                        <li><strong>Пользователь</strong> — любой посетитель веб-сайта <strong><?= $fullDomain ?></strong>.</li>
                        <li><strong>Персональные данные</strong> — любая информация, относящаяся прямо или косвенно к Пользователю.</li>
                        <li><strong>Обработка данных</strong> — любое действие (сбор, запись, хранение, уточнение, использование), совершаемое с персональными данными.</li>
                    </ul>
                </div>

                <div class="legal-section">
                    <h2>3. Данные, которые мы обрабатываем</h2>
                    <div class="data-grid-policy">
                        <div class="data-policy-card">
                            <i data-lucide="user-check" class="icon-accent"></i>
                            <div>
                                <h3>Личные данные</h3>
                                <p>ФИО, адрес электронной почты, номер контактного телефона.</p>
                            </div>
                        </div>
                        <div class="data-policy-card">
                            <i data-lucide="shield-check" class="icon-accent"></i>
                            <div>
                                <h3>Технические данные</h3>
                                <p>Файлы cookie, IP-адрес, данные о типе браузера и времени доступа.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="legal-section">
                    <h2>4. Цели обработки данных</h2>
                    <p>Обработка данных на платформе <strong><?= $domainTitle ?></strong> осуществляется для следующих целей:</p>
                    <ul class="pages__list">
                        <li>Предоставление доступа к информационным материалам консалтинг-блога.</li>
                        <li>Установление обратной связи и экспертная поддержка.</li>
                        <li>Направление уведомлений о новых инновационных технологиях и программах пассивного дохода.</li>
                        <li>Обезличенный анализ активности для улучшения интерфейса.</li>
                    </ul>
                </div>

                <div class="legal-section">
                    <h2>5. Правовые основания</h2>
                    <p>Оператор обрабатывает персональные данные Пользователя только в случае их заполнения и/или отправки Пользователем самостоятельно через специальные формы на сайте <strong><?= $fullDomain ?></strong>. Выражая свое согласие, Пользователь подтверждает готовность к обработке данных на условиях настоящей Политики.</p>
                </div>

                <div class="legal-contact-box">
                    <div class="contact-extra__info">
                        <i data-lucide="mail" class="icon-accent"></i>
                        <h3>Вопросы и отзывы</h3>
                    </div>
                    <p>Если у вас возникли вопросы касательно обработки данных, вы можете направить запрос администрации <strong><?= $domainTitle ?></strong>:</p>
                    
                    <ul class="footer__contacts">
                        <li>
                            <i data-lucide="mail" class="icon-sm"></i>
                            <a href="mailto:hello@<?= $fullDomain ?>">hello@<?= $fullDomain ?></a>
                        </li>
                        <li>
                            <i data-lucide="map-pin" class="icon-sm"></i>
                            <span>Friedrichstraße 101, 10117 Berlin, Germany</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
</main>

    <footer class="footer">
        <div class="container">
            <div class="footer__grid">
                <div class="footer__col">
                    <a href="./#hero" class="logo logo--footer">
                        <span class="logo__dot"></span>
                        <span class="logo__text"><?= $domainTitle ?></span>
                    </a>
                    <p class="footer__tagline">Решения, которые меняют правила игры. Платформа года для вашего карьерного апгрейда.</p>
                </div>

                <div class="footer__col">
                    <h4 class="footer__title">Навигация</h4>
                    <ul class="footer__links">
                        <li><a href="./#hero">Главная</a></li>
                        <li><a href="./#services">Услуги</a></li>
                        <li><a href="./#strategy">Стратегии</a></li>
                        <li><a href="./#expertise">Экспертиза</a></li>
                    </ul>
                </div>

                <div class="footer__col">
                    <h4 class="footer__title">Юридическая информация</h4>
                    <ul class="footer__links">
                        <li><a href="./privacy.php">Privacy Policy</a></li>
                        <li><a href="./cookies.php">Cookie Policy</a></li>
                        <li><a href="./terms.php">Terms of Use</a></li>
                        <li><a href="./return.php">Return Policy</a></li>
                        <li><a href="./disclaimer.php">Disclaimer</a></li>
                        <li><a href="./contact.php">Contact Us</a></li>
                        <li><a href="./personal-data-policy.php">Data Policy</a></li>
                    </ul>
                </div>

                <div class="footer__col">
                    <h4 class="footer__title">Контакты</h4>
                    <ul class="footer__contacts">
                        <li>
                            <i data-lucide="phone" class="icon-sm"></i>
                            <a href="tel:+4930987654321">+49 30 987 654 321</a>
                        </li>
                        <li>
                            <i data-lucide="mail" class="icon-sm"></i>
                            <a href="mailto:hello@<?= $fullDomain ?>">hello@<?= $fullDomain ?></a>
                        </li>
                        <li>
                            <i data-lucide="map-pin" class="icon-sm"></i>
                            <span>Friedrichstraße 101, 10117 Berlin, Germany</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="footer__bottom">
                <p>&copy; 2026 <?= $domainTitle ?>. Все права защищены. Программа пассивного дохода доступна в ЕС.</p>
            </div>
        </div>
    </footer>
    <div id="cookie-popup" class="cookie-popup">
        <div class="cookie-popup__content">
            <i data-lucide="cookie" class="cookie-popup__icon"></i>
            <p class="cookie-popup__text">Этот сайт использует cookies для улучшения работы. Подробнее — в нашей <a href="./cookies.php">Cookie политике</a>.</p>
            <button id="cookie-accept" class="btn btn--header btn--sm">Принять</button>
        </div>
    </div>
    
    <div class="mobile-menu" id="mobile-menu">
        <div class="mobile-menu__inner">
            <nav class="mobile-nav">
                <ul class="mobile-nav__list">
                    <li><a href="./#hero" class="mobile-nav__link">Главная</a></li>
                    <li><a href="./#services" class="mobile-nav__link">Услуги</a></li>
                    <li><a href="./#strategy" class="mobile-nav__link">Стратегии</a></li>
                    <li><a href="./#expertise" class="mobile-nav__link">Экспертиза</a></li>
                    <li><a href="./#blog" class="mobile-nav__link">Блог</a></li>
                </ul>
            </nav>
            <a href="./#contact" class="btn btn--primary btn--full mobile-nav__btn">Связаться</a>
        </div>
    </div>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js" defer></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js" defer></script>

    <script src="script.js" defer></script>
</body>
</html>