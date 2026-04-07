<?php

declare(strict_types=1);

function renderHeader(string $title, ?array $user, string $activePage, array $flashes): void
{
    ?>
    <!doctype html>
    <html lang="ru">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title><?= e($title) ?> | <?= e(APP_NAME) ?></title>
        <link rel="preconnect" href="https://cdn.jsdelivr.net">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="/styles.css" rel="stylesheet">
    </head>
    <body>
    <nav class="navbar navbar-expand-lg navbar-dark border-bottom border-light-subtle sticky-top">
        <div class="container">
            <a class="navbar-brand fw-semibold" href="<?= e(url('home')) ?>">Дневник путешествий</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#main-nav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="main-nav">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                    <li class="nav-item">
                        <a class="nav-link <?= $activePage === 'home' ? 'active' : '' ?>" href="<?= e(url('home')) ?>">Главная</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $activePage === 'community' ? 'active' : '' ?>" href="<?= e(url('community')) ?>">Путешествия пользователей</a>
                    </li>
                    <?php if ($user): ?>
                        <li class="nav-item">
                            <a class="nav-link <?= $activePage === 'dashboard' ? 'active' : '' ?>" href="<?= e(url('dashboard')) ?>">Мой дневник</a>
                        </li>
                        <li class="nav-item">
                            <span class="nav-link text-info-emphasis"><?= e($user['name']) ?></span>
                        </li>
                        <li class="nav-item">
                            <form method="post" action="<?= e(url('logout')) ?>">
                                <input type="hidden" name="_token" value="<?= e(csrfToken()) ?>">
                                <button class="btn btn-outline-light btn-sm" type="submit">Выйти</button>
                            </form>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="btn btn-outline-light btn-sm" href="<?= e(url('login')) ?>">Войти</a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-accent btn-sm" href="<?= e(url('register')) ?>">Регистрация</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
    <main class="pb-5">
        <div class="container py-4">
            <?php foreach ($flashes as $flash): ?>
                <div class="alert alert-<?= e($flash['type']) ?> shadow-sm"><?= e($flash['message']) ?></div>
            <?php endforeach; ?>
    <?php
}

function renderFooter(): void
{
    ?>
        </div>
    </main>
    <footer class="border-top border-light-subtle py-4">
        <div class="container d-flex flex-column flex-lg-row justify-content-between gap-2 text-body-secondary small">
            <span>PHP 8 + SQLite + Bootstrap 5</span>
            <span>Кейс-задача № 5: приложение «Дневник путешествий»</span>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/app.js"></script>
    </body>
    </html>
    <?php
}

function renderTripCard(array $trip): void
{
    $mapUrl = 'https://www.google.com/maps?q=' . rawurlencode($trip['latitude'] . ',' . $trip['longitude']);
    ?>
    <article class="card trip-card border-0 h-100 shadow-sm">
        <img class="trip-card-image" src="<?= e($trip['image_url']) ?>" alt="<?= e($trip['title']) ?>">
        <div class="card-body d-flex flex-column">
            <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
                <div>
                    <p class="text-uppercase small text-body-secondary mb-1"><?= e($trip['country']) ?>, <?= e($trip['city']) ?></p>
                    <h3 class="h5 mb-1"><?= e($trip['title']) ?></h3>
                    <p class="text-body-secondary mb-0">Автор: <?= e($trip['author_name']) ?></p>
                </div>
                <span class="badge text-bg-light"><?= e($trip['travel_date']) ?></span>
            </div>
            <p class="card-text text-body-secondary flex-grow-1"><?= e(mb_strimwidth($trip['description'], 0, 150, '...')) ?></p>
            <div class="d-flex flex-wrap gap-2 mb-3">
                <span class="badge rounded-pill text-bg-warning-subtle">Бюджет: $<?= e(number_format((float) $trip['cost'], 0, '.', ' ')) ?></span>
                <span class="badge rounded-pill text-bg-info-subtle">Транспорт: <?= e($trip['transport_rating']) ?>/10</span>
                <span class="badge rounded-pill text-bg-success-subtle">Безопасность: <?= e($trip['safety_rating']) ?>/10</span>
            </div>
            <div class="d-flex justify-content-between align-items-center mt-auto">
                <a class="btn btn-dark btn-sm" href="<?= e(url('trip', ['id' => $trip['id']])) ?>">Открыть запись</a>
                <a class="small text-decoration-none" href="<?= e($mapUrl) ?>" target="_blank" rel="noreferrer">Геопозиция</a>
            </div>
        </div>
    </article>
    <?php
}
