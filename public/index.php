<?php

declare(strict_types=1);

require dirname(__DIR__) . '/app/bootstrap.php';
require dirname(__DIR__) . '/app/views.php';

$page = (string) ($_GET['page'] ?? 'home');
$currentUser = currentUser();

if (isPost()) {
    verifyCsrf();

    if ($page === 'register') {
        rememberInput($_POST);
        $result = createUser($_POST);

        if (isset($result['errors'])) {
            foreach ($result['errors'] as $error) {
                flash('danger', $error);
            }
            redirectTo('register');
        }

        forgetInput();
        $_SESSION['user_id'] = $result['user_id'];
        flash('success', 'Пользователь создан. Теперь вы можете вести свой дневник путешествий.');
        redirectTo('dashboard');
    }

    if ($page === 'login') {
        rememberInput($_POST);
        $user = authenticateUser((string) ($_POST['email'] ?? ''), (string) ($_POST['password'] ?? ''));

        if ($user === null) {
            flash('danger', 'Неверный email или пароль.');
            redirectTo('login');
        }

        forgetInput();
        $_SESSION['user_id'] = $user['id'];
        flash('success', 'Вход выполнен.');
        redirectTo('dashboard');
    }

    if ($page === 'logout') {
        logoutUser();
        redirectTo('home');
    }

    if ($page === 'dashboard') {
        $currentUser = requireAuth();
        rememberInput($_POST);
        $result = createTrip($_POST, (int) $currentUser['id']);

        if (isset($result['errors'])) {
            foreach ($result['errors'] as $error) {
                flash('danger', $error);
            }
            redirectTo('dashboard');
        }

        forgetInput();
        flash('success', 'Запись о путешествии добавлена.');
        redirectTo('dashboard');
    }
}

$currentUser = currentUser();
$flashes = pullFlashes();

if ($page === 'dashboard' && $currentUser === null) {
    flash('warning', 'Сначала войдите в систему.');
    redirectTo('login');
}

switch ($page) {
    case 'home':
        $stats = appStats();
        $communityTrips = fetchCommunityTrips($currentUser['id'] ?? null, 6);
        renderHeader('Главная', $currentUser, 'home', $flashes);
        ?>
        <section class="hero rounded-5 overflow-hidden p-4 p-lg-5 mb-5 shadow-sm">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <h1 class="display-5 mt-3 mb-3">Фиксируйте путешествия, делитесь маршрутами и смотрите опыт других пользователей.</h1>
                    <p class="lead text-body-secondary mb-4">
                        Сервис позволяет зарегистрировать пользователя, сохранить запись о поездке и анализировать маршрут по геопозиции,
                        бюджету, культурному наследию, местам для посещения и оценкам удобства.
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        <a class="btn btn-dark btn-lg" href="<?= e($currentUser ? url('dashboard') : url('register')) ?>">
                            <?= $currentUser ? 'Перейти в дневник' : 'Создать пользователя' ?>
                        </a>
                        <a class="btn btn-outline-dark btn-lg" href="<?= e(url('community')) ?>">Смотреть путешествия</a>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="stats-panel p-4 rounded-4">
                        <div class="row g-3">
                            <div class="col-6">
                                <div class="metric">
                                    <span class="metric-value"><?= e($stats['users']) ?></span>
                                    <span class="metric-label">пользователя</span>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="metric">
                                    <span class="metric-value"><?= e($stats['trips']) ?></span>
                                    <span class="metric-label">записей</span>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="metric metric-wide">
                                    <span class="metric-value">$<?= e(number_format($stats['average_cost'], 0, '.', ' ')) ?></span>
                                    <span class="metric-label">средняя стоимость поездки</span>
                                </div>
                            </div>
                        </div>
                        <div class="feature-list mt-4">
                            <div class="feature-pill">Геопозиция места</div>
                            <div class="feature-pill">Изображения маршрута</div>
                            <div class="feature-pill">Стоимость путешествия</div>
                            <div class="feature-pill">Культурное наследие</div>
                            <div class="feature-pill">Места для посещения</div>
                            <div class="feature-pill">Оценка удобства и безопасности</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="mb-5">
            <div class="section-heading d-flex justify-content-between align-items-end gap-3 mb-4">
                <div>
                    <span class="eyebrow">Сообщество</span>
                    <h2 class="h1 mt-2">Последние записи путешественников</h2>
                </div>
                <a class="btn btn-outline-dark" href="<?= e(url('community')) ?>">Все записи</a>
            </div>
            <div class="row g-4">
                <?php if ($communityTrips === []): ?>
                    <div class="col-12">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body p-4">
                                Пока нет записей других пользователей. Создайте первую запись в личном дневнике.
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <?php foreach ($communityTrips as $trip): ?>
                        <div class="col-md-6 col-xl-4"><?php renderTripCard($trip); ?></div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </section>

        <section class="row g-4">
            <div class="col-lg-4">
                <div class="info-card h-100">
                    <h3>Регистрация пользователя</h3>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="info-card h-100">
                    <h3>Дневник поездки</h3>
                    <p>Каждая запись хранит дату, описание маршрута, геолокацию, фото, стоимость и дополнительные оценки.</p>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="info-card h-100">
                    <h3>Просмотр чужих путешествий</h3>
                    <p>Отдельная лента сообщества помогает анализировать опыт других пользователей и планировать собственные поездки.</p>
                </div>
            </div>
        </section>
        <?php
        renderFooter();
        break;

    case 'register':
        renderHeader('Регистрация', $currentUser, 'register', $flashes);
        ?>
        <section class="auth-shell mx-auto">
            <div class="card border-0 shadow-lg">
                <div class="card-body p-4 p-lg-5">
                    <span class="eyebrow">Шаг 1</span>
                    <h1 class="h2 mt-2 mb-3">Создание пользователя системы</h1>
                    <form method="post" action="<?= e(url('register')) ?>" class="row g-3">
                        <input type="hidden" name="_token" value="<?= e(csrfToken()) ?>">
                        <div class="col-12">
                            <label class="form-label" for="name">Имя</label>
                            <input class="form-control form-control-lg" id="name" name="name" value="<?= e(oldInput('name')) ?>" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="email">Email</label>
                            <input class="form-control form-control-lg" id="email" name="email" type="email" value="<?= e(oldInput('email')) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="password">Пароль</label>
                            <input class="form-control form-control-lg" id="password" name="password" type="password" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="password_confirmation">Подтверждение</label>
                            <input class="form-control form-control-lg" id="password_confirmation" name="password_confirmation" type="password" required>
                        </div>
                        <div class="col-12">
                            <button class="btn btn-dark btn-lg w-100" type="submit">Создать аккаунт</button>
                        </div>
                    </form>
                </div>
            </div>
        </section>
        <?php
        renderFooter();
        break;

    case 'login':
        renderHeader('Вход', $currentUser, 'login', $flashes);
        ?>
        <section class="auth-shell mx-auto">
            <div class="card border-0 shadow-lg">
                <div class="card-body p-4 p-lg-5">
                    <span class="eyebrow">Шаг 2</span>
                    <h1 class="h2 mt-2 mb-3">Вход в личный кабинет</h1>
                    <p class="text-body-secondary">Для проверки можно использовать демо-аккаунты: <code>anna@example.com</code> / <code>demo12345</code>.</p>
                    <form method="post" action="<?= e(url('login')) ?>" class="row g-3">
                        <input type="hidden" name="_token" value="<?= e(csrfToken()) ?>">
                        <div class="col-12">
                            <label class="form-label" for="login-email">Email</label>
                            <input class="form-control form-control-lg" id="login-email" name="email" type="email" value="<?= e(oldInput('email')) ?>" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="login-password">Пароль</label>
                            <input class="form-control form-control-lg" id="login-password" name="password" type="password" required>
                        </div>
                        <div class="col-12">
                            <button class="btn btn-dark btn-lg w-100" type="submit">Войти</button>
                        </div>
                    </form>
                </div>
            </div>
        </section>
        <?php
        renderFooter();
        break;

    case 'dashboard':
        $currentUser = requireAuth();
        $ownTrips = fetchUserTrips((int) $currentUser['id']);
        renderHeader('Мой дневник', $currentUser, 'dashboard', $flashes);
        ?>
        <section class="row g-4">
            <div class="col-xl-5">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body p-4 p-lg-5">
                        <span class="eyebrow">Шаг 3</span>
                        <h1 class="h2 mt-2 mb-3">Добавить запись о путешествии</h1>
                        <form method="post" action="<?= e(url('dashboard')) ?>" class="row g-3" id="trip-form">
                            <input type="hidden" name="_token" value="<?= e(csrfToken()) ?>">
                            <div class="col-12">
                                <label class="form-label" for="title">Название поездки</label>
                                <input class="form-control" id="title" name="title" value="<?= e(oldInput('title')) ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="country">Страна</label>
                                <input class="form-control" id="country" name="country" value="<?= e(oldInput('country')) ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="city">Город</label>
                                <input class="form-control" id="city" name="city" value="<?= e(oldInput('city')) ?>" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="travel_date">Дата путешествия</label>
                                <input class="form-control" id="travel_date" name="travel_date" type="date" value="<?= e(oldInput('travel_date')) ?>" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="description">Описание</label>
                                <textarea class="form-control" id="description" name="description" rows="4" required><?= e(oldInput('description')) ?></textarea>
                            </div>
                            <div class="col-12">
                                <div class="d-flex justify-content-between align-items-center gap-3">
                                    <label class="form-label mb-0" for="location_name">Местоположение</label>
                                    <button class="btn btn-outline-dark btn-sm" type="button" id="geo-button">Определить геопозицию</button>
                                </div>
                                <input class="form-control mt-2" id="location_name" name="location_name" placeholder="Например, Красная площадь" value="<?= e(oldInput('location_name')) ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="latitude">Широта</label>
                                <input class="form-control" id="latitude" name="latitude" value="<?= e(oldInput('latitude')) ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="longitude">Долгота</label>
                                <input class="form-control" id="longitude" name="longitude" value="<?= e(oldInput('longitude')) ?>" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="image_url">Изображение места (URL)</label>
                                <input class="form-control" id="image_url" name="image_url" type="url" value="<?= e(oldInput('image_url')) ?>" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="cost">Стоимость путешествия, USD</label>
                                <input class="form-control" id="cost" name="cost" type="number" min="0" step="0.01" value="<?= e(oldInput('cost')) ?>" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="heritage_sites">Места культурного наследия</label>
                                <textarea class="form-control" id="heritage_sites" name="heritage_sites" rows="2" required><?= e(oldInput('heritage_sites')) ?></textarea>
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="must_visit_places">Места для посещения</label>
                                <textarea class="form-control" id="must_visit_places" name="must_visit_places" rows="2" required><?= e(oldInput('must_visit_places')) ?></textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="transport_rating">Удобство передвижения (1-10)</label>
                                <input class="form-control" id="transport_rating" name="transport_rating" type="number" min="1" max="10" value="<?= e(oldInput('transport_rating', '7')) ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="safety_rating">Безопасность (1-10)</label>
                                <input class="form-control" id="safety_rating" name="safety_rating" type="number" min="1" max="10" value="<?= e(oldInput('safety_rating', '7')) ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="population_rating">Населённость (1-10)</label>
                                <input class="form-control" id="population_rating" name="population_rating" type="number" min="1" max="10" value="<?= e(oldInput('population_rating', '5')) ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="greenery_rating">Растительность (1-10)</label>
                                <input class="form-control" id="greenery_rating" name="greenery_rating" type="number" min="1" max="10" value="<?= e(oldInput('greenery_rating', '6')) ?>" required>
                            </div>
                            <div class="col-12">
                                <button class="btn btn-dark btn-lg w-100" type="submit">Сохранить путешествие</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-xl-7">
                <div class="section-heading mb-4">
                    <span class="eyebrow">Личный кабинет</span>
                    <h2 class="h1 mt-2">Мои путешествия</h2>
                </div>
                <div class="row g-4">
                    <?php if ($ownTrips === []): ?>
                        <div class="col-12">
                            <div class="card border-0 shadow-sm">
                                <div class="card-body p-4">
                                    У вас пока нет записей. Заполните форму слева, чтобы добавить первое путешествие.
                                </div>
                            </div>
                        </div>
                    <?php else: ?>
                        <?php foreach ($ownTrips as $trip): ?>
                            <div class="col-md-6"><?php renderTripCard($trip); ?></div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </section>
        <?php
        renderFooter();
        break;

    case 'community':
        $communityTrips = fetchCommunityTrips($currentUser['id'] ?? null, 18);
        renderHeader('Путешествия пользователей', $currentUser, 'community', $flashes);
        ?>
        <section class="section-heading mb-4">
            <h1 class="display-6 mt-2">Просмотр путешествий других пользователей</h1>
            <p class="text-body-secondary">Лента показывает записи сообщества с геопозицией, бюджетом и заметками о культурных объектах.</p>
        </section>
        <div class="row g-4">
            <?php if ($communityTrips === []): ?>
                <div class="col-12">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-4">
                            После добавления новых записей пользователей здесь появится общая лента путешествий.
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <?php foreach ($communityTrips as $trip): ?>
                    <div class="col-md-6 col-xl-4"><?php renderTripCard($trip); ?></div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        <?php
        renderFooter();
        break;

    case 'trip':
        $tripId = (int) ($_GET['id'] ?? 0);
        $trip = $tripId > 0 ? findTrip($tripId) : null;
        renderHeader('Карточка путешествия', $currentUser, 'community', $flashes);
        if ($trip === null): ?>
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">Запись не найдена.</div>
            </div>
        <?php else: ?>
            <section class="trip-details">
                <div class="row g-4 align-items-start">
                    <div class="col-lg-7">
                        <img class="detail-image rounded-5 shadow-sm" src="<?= e($trip['image_url']) ?>" alt="<?= e($trip['title']) ?>">
                    </div>
                    <div class="col-lg-5">
                        <span class="eyebrow"><?= e($trip['country']) ?>, <?= e($trip['city']) ?></span>
                        <h1 class="display-6 mt-2 mb-3"><?= e($trip['title']) ?></h1>
                        <p class="text-body-secondary">Автор: <?= e($trip['author_name']) ?> · Дата: <?= e($trip['travel_date']) ?></p>
                        <p class="lead"><?= e($trip['description']) ?></p>
                        <div class="detail-metrics">
                            <div class="detail-metric"><span>Стоимость</span><strong>$<?= e(number_format((float) $trip['cost'], 0, '.', ' ')) ?></strong></div>
                            <div class="detail-metric"><span>Удобство</span><strong><?= e($trip['transport_rating']) ?>/10</strong></div>
                            <div class="detail-metric"><span>Безопасность</span><strong><?= e($trip['safety_rating']) ?>/10</strong></div>
                            <div class="detail-metric"><span>Населённость</span><strong><?= e($trip['population_rating']) ?>/10</strong></div>
                            <div class="detail-metric"><span>Растительность</span><strong><?= e($trip['greenery_rating']) ?>/10</strong></div>
                        </div>
                        <a class="btn btn-dark mt-3" href="<?= e('https://www.google.com/maps?q=' . rawurlencode($trip['latitude'] . ',' . $trip['longitude'])) ?>" target="_blank" rel="noreferrer">
                            Открыть геопозицию
                        </a>
                    </div>
                </div>
                <div class="row g-4 mt-1">
                    <div class="col-lg-6">
                        <div class="info-card h-100">
                            <h3>Местоположение</h3>
                            <p class="mb-2"><?= e($trip['location_name']) ?></p>
                            <p class="text-body-secondary mb-0"><?= e($trip['latitude']) ?>, <?= e($trip['longitude']) ?></p>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="info-card h-100">
                            <h3>Места культурного наследия</h3>
                            <p class="mb-0"><?= nl2br(e($trip['heritage_sites'])) ?></p>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="info-card">
                            <h3>Места для посещения</h3>
                            <p class="mb-0"><?= nl2br(e($trip['must_visit_places'])) ?></p>
                        </div>
                    </div>
                </div>
            </section>
        <?php
        endif;
        renderFooter();
        break;

    default:
        http_response_code(404);
        renderHeader('Страница не найдена', $currentUser, '', $flashes);
        ?>
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                Такой страницы нет. Вернитесь на <a href="<?= e(url('home')) ?>">главную</a>.
            </div>
        </div>
        <?php
        renderFooter();
}
