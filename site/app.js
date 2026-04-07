const body = document.body;
const currentPage = body.dataset.page;
const currentGroup = body.dataset.group;

function subpageLayout() {
    if (body.dataset.layout !== 'subpage') {
        return;
    }

    const eyebrow = body.dataset.eyebrow || '';
    const title = body.dataset.title || '';
    const description = body.dataset.description || '';

    const header = `
        <header class="subpage-header">
            <div class="topbar">
                <div class="container topbar__inner">
                    <div class="topbar__links">
                        <a href="./contacts.html">+7 000 000-00-00</a>
                        <a href="./contacts.html">Город, ул. Название 21, 3 этаж, офис 4</a>
                    </div>
                    <a class="topbar__vision" href="#">
                        <img src="https://www.figma.com/api/mcp/asset/3e7b67ac-abdc-450d-888b-a58cb7837e88" alt="">
                        <span>Версия для слабовидящих</span>
                    </a>
                </div>
            </div>
            <div class="container">
                <div class="header-card">
                    <a class="brand" href="./index.html">
                        <img src="https://www.figma.com/api/mcp/asset/96d973fb-c8a0-4d1d-a802-6ceee6a18ba0" alt="Логотип Сириуса">
                        <span>МКУ «Центр социальной поддержки федеральной территории «Сириус»</span>
                    </a>
                    <nav class="nav nav--desktop" aria-label="Основная навигация">
                        <a href="./index.html" data-page="home">Главная</a>
                        <div class="nav__dropdown">
                            <a class="nav__trigger" href="./about.html" data-group="about">Об учреждении</a>
                            <div class="nav__panel">
                                <a href="./founder.html" data-page="founder">Информация об учредителе</a>
                                <a href="./charter.html" data-page="charter">Устав учреждения</a>
                                <a href="./structure.html" data-page="structure">Структура учреждения</a>
                                <a href="./finance.html" data-page="finance">Финансово-хозяйственная деятельность</a>
                                <a href="./oversight.html" data-page="oversight">Государственный контроль</a>
                                <a href="./quality.html" data-page="quality">Независимая оценка качества</a>
                                <a href="./vacancies.html" data-page="vacancies">Вакансии</a>
                            </div>
                        </div>
                        <a href="./directions.html" data-page="directions">Направления работы</a>
                        <a href="./legal.html" data-page="legal">Правовая информация</a>
                        <a href="./contacts.html" data-page="contacts">Контакты</a>
                        <a href="./news.html" data-page="news">Новости</a>
                    </nav>
                    <button class="search-chip" type="button">
                        <span>Поиск по сайту</span>
                        <span class="search-chip__icon">⌕</span>
                    </button>
                    <button class="burger" type="button" aria-controls="mobile-menu" aria-expanded="false">
                        <span></span>
                        <span></span>
                        <span></span>
                        <span class="visually-hidden">Открыть меню</span>
                    </button>
                </div>
                <section class="page-hero">
                    <p class="page-hero__eyebrow">${eyebrow}</p>
                    <h1>${title}</h1>
                    <p>${description}</p>
                </section>
            </div>
        </header>
    `;

    const footer = `
        <footer class="footer" id="contacts">
            <div class="container footer__grid">
                <div class="footer__brand">
                    <img src="https://www.figma.com/api/mcp/asset/ca9d4733-b4e6-4cde-8b1e-6b95cf790078" alt="Сириус">
                </div>
                <div class="footer__col">
                    <h3>Меню</h3>
                    <a href="./index.html" data-page="home">Главная</a>
                    <a href="./about.html" data-page="about">Об учреждении</a>
                    <a href="./directions.html" data-page="directions">Направления работы</a>
                    <a href="./legal.html" data-page="legal">Правовая информация</a>
                    <a href="./contacts.html" data-page="contacts">Контакты</a>
                    <a href="./contacts.html">Обратная связь</a>
                </div>
                <div class="footer__col">
                    <h3>Контакты</h3>
                    <a href="tel:+79342452423">+7 934 245-24-23</a>
                    <a href="mailto:example@prefix.ru">example@prefix.ru</a>
                    <p>Город, ул. Название 21, 3 этаж, офис 4</p>
                </div>
                <div class="footer__col">
                    <h3>Социальные сети</h3>
                    <div class="footer__socials">
                        <a href="#" aria-label="Telegram"><img src="https://www.figma.com/api/mcp/asset/0660cceb-57d3-4c68-a7a0-ffa8b58c08e7" alt=""></a>
                        <a href="#" aria-label="Rutube"><img src="https://www.figma.com/api/mcp/asset/2271162f-c7d3-4bbd-8bd8-65e020c4bcc8" alt=""></a>
                        <a href="#" aria-label="VK"><img src="https://www.figma.com/api/mcp/asset/c3189118-aa8b-43d5-9a5e-13bf0b7e5387" alt=""></a>
                    </div>
                </div>
            </div>
            <div class="container footer__bottom">
                <span>2025© «Федеральная территория Сириус»</span>
                <div class="footer__links">
                    <a href="./legal.html">Политика конфиденциальности</a>
                    <a href="./legal.html">Противодействие коррупции</a>
                    <a href="./legal.html">Политика обработки персональных данных</a>
                    <span>Разработано в Новые технологии</span>
                </div>
            </div>
        </footer>
        <div class="mobile-menu" id="mobile-menu" hidden>
            <div class="mobile-menu__panel">
                <div class="mobile-menu__head">
                    <a class="brand brand--mobile" href="./index.html">
                        <img src="https://www.figma.com/api/mcp/asset/96d973fb-c8a0-4d1d-a802-6ceee6a18ba0" alt="Логотип Сириуса">
                        <span>Федеральная территория «Сириус»</span>
                    </a>
                    <button class="mobile-menu__close" type="button" aria-label="Закрыть меню">×</button>
                </div>
                <nav class="nav nav--mobile" aria-label="Мобильная навигация">
                    <a href="./index.html" data-page="home">Главная</a>
                    <details>
                        <summary>Об учреждении</summary>
                        <div>
                            <a href="./about.html" data-page="about">Обзор раздела</a>
                            <a href="./founder.html" data-page="founder">Информация об учредителе</a>
                            <a href="./charter.html" data-page="charter">Устав учреждения</a>
                            <a href="./structure.html" data-page="structure">Структура учреждения</a>
                            <a href="./finance.html" data-page="finance">Финансовая деятельность</a>
                            <a href="./oversight.html" data-page="oversight">Государственный контроль</a>
                            <a href="./quality.html" data-page="quality">Независимая оценка качества</a>
                            <a href="./vacancies.html" data-page="vacancies">Вакансии</a>
                        </div>
                    </details>
                    <details>
                        <summary>Направления работы</summary>
                        <div><a href="./directions.html" data-page="directions">Раздел направлений</a></div>
                    </details>
                    <details>
                        <summary>Правовая информация</summary>
                        <div><a href="./legal.html" data-page="legal">Правовые документы</a><a href="./news.html" data-page="news">Новости и сообщения</a></div>
                    </details>
                    <a href="./contacts.html" data-page="contacts">Контакты</a>
                </nav>
                <div class="mobile-menu__foot">
                    <button class="mobile-search" type="button"><span>⌕</span><span>Поиск</span></button>
                    <a href="tel:+70000000000">+7 000 000-00-00</a>
                    <a href="./contacts.html">Город, ул. Название 21, 3 этаж, офис 4</a>
                    <a href="#">Версия для слабовидящих</a>
                    <div class="footer__socials">
                        <a href="#" aria-label="Telegram"><img src="https://www.figma.com/api/mcp/asset/0660cceb-57d3-4c68-a7a0-ffa8b58c08e7" alt=""></a>
                        <a href="#" aria-label="VK"><img src="https://www.figma.com/api/mcp/asset/c3189118-aa8b-43d5-9a5e-13bf0b7e5387" alt=""></a>
                        <a href="#" aria-label="Rutube"><img src="https://www.figma.com/api/mcp/asset/2271162f-c7d3-4bbd-8bd8-65e020c4bcc8" alt=""></a>
                    </div>
                </div>
            </div>
        </div>
    `;

    body.insertAdjacentHTML('afterbegin', header);
    body.insertAdjacentHTML('beforeend', footer);
}

subpageLayout();

if (currentPage) {
    document.querySelectorAll(`[data-page="${currentPage}"]`).forEach((element) => {
        element.classList.add('is-active');
    });
}

if (currentGroup) {
    document.querySelectorAll(`[data-group="${currentGroup}"]`).forEach((element) => {
        element.classList.add('is-active');
    });
}

const burger = document.querySelector('.burger');
const menu = document.querySelector('#mobile-menu');
const closeButton = document.querySelector('.mobile-menu__close');
const mobileLinks = document.querySelectorAll('.nav--mobile a');
const mobileSearchButtons = document.querySelectorAll('.mobile-search');
let searchPanel = document.querySelector('#mobile-search-panel');
const searchPanelClose = () => searchPanel?.querySelector('.mobile-search-panel__close');

if (!searchPanel) {
    body.insertAdjacentHTML(
        'beforeend',
        `
        <div class="mobile-search-panel" id="mobile-search-panel" hidden>
            <div class="mobile-search-panel__dialog">
                <div class="mobile-search-panel__row">
                    <label class="mobile-search-panel__field">
                        <span class="visually-hidden">Поиск по сайту</span>
                        <input type="search" placeholder="Поиск по сайту">
                    </label>
                    <button class="mobile-search-panel__close" type="button" aria-label="Закрыть поиск">×</button>
                </div>
            </div>
        </div>
        `
    );
    searchPanel = document.querySelector('#mobile-search-panel');
}

function initSlider(selector, config) {
    if (typeof Swiper === 'undefined' || !document.querySelector(selector)) {
        return;
    }

    new Swiper(selector, config);
}

initSlider('.hero-slider', {
    loop: true,
    speed: 700,
    autoplay: {
        delay: 5000,
        disableOnInteraction: false,
    },
    pagination: {
        el: '.hero-slider .swiper-pagination',
        clickable: true,
    },
});

initSlider('.partner-slider', {
    speed: 600,
    spaceBetween: 13,
    navigation: {
        nextEl: '.partner-slider__next',
        prevEl: '.partner-slider__prev',
    },
    pagination: {
        el: '.partner-slider__pagination',
        clickable: true,
    },
    breakpoints: {
        0: { slidesPerView: 1 },
        760: { slidesPerView: 2 },
        1180: { slidesPerView: 4 },
    },
});

initSlider('.message-slider', {
    speed: 600,
    spaceBetween: 13,
    navigation: {
        nextEl: '.message-slider__next',
        prevEl: '.message-slider__prev',
    },
    pagination: {
        el: '.message-slider__pagination',
        clickable: true,
    },
    breakpoints: {
        0: { slidesPerView: 1 },
        760: { slidesPerView: 2 },
        1180: { slidesPerView: 4 },
    },
});

initSlider('.material-slider', {
    speed: 600,
    spaceBetween: 13,
    navigation: {
        nextEl: '.material-slider__next',
        prevEl: '.material-slider__prev',
    },
    pagination: {
        el: '.material-slider__pagination',
        clickable: true,
    },
    breakpoints: {
        0: { slidesPerView: 1 },
        760: { slidesPerView: 2 },
    },
});

initSlider('.site-slider', {
    speed: 600,
    spaceBetween: 13,
    navigation: {
        nextEl: '.site-slider__next',
        prevEl: '.site-slider__prev',
    },
    pagination: {
        el: '.site-slider__pagination',
        clickable: true,
    },
    breakpoints: {
        0: { slidesPerView: 1 },
        760: { slidesPerView: 2 },
        1180: { slidesPerView: 4 },
    },
});

function toggleMenu(open) {
    if (!burger || !menu) {
        return;
    }

    burger.setAttribute('aria-expanded', String(open));
    menu.hidden = !open;
    body.classList.toggle('menu-open', open);
}

function toggleSearch(open) {
    if (!searchPanel) {
        return;
    }

    searchPanel.hidden = !open;
    body.classList.toggle('search-open', open);

    if (open) {
        toggleMenu(false);
        searchPanel.querySelector('input')?.focus();
    }
}

burger?.addEventListener('click', () => {
    const isOpen = burger.getAttribute('aria-expanded') === 'true';
    toggleMenu(!isOpen);
});

closeButton?.addEventListener('click', () => {
    toggleMenu(false);
});

searchPanelClose()?.addEventListener('click', () => {
    toggleSearch(false);
});

menu?.addEventListener('click', (event) => {
    if (event.target === menu) {
        toggleMenu(false);
    }
});

searchPanel?.addEventListener('click', (event) => {
    if (event.target === searchPanel) {
        toggleSearch(false);
    }
});

mobileLinks.forEach((link) => {
    link.addEventListener('click', () => {
        toggleMenu(false);
    });
});

mobileSearchButtons.forEach((button) => {
    button.addEventListener('click', () => {
        toggleSearch(true);
    });
});

window.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
        toggleMenu(false);
        toggleSearch(false);
    }
});
