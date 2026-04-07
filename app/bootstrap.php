<?php

declare(strict_types=1);

session_start();

const APP_NAME = 'Дневник путешествий';

function database(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $databasePath = dirname(__DIR__) . '/storage/travel_diary.sqlite';
    $storageDir = dirname($databasePath);

    if (!is_dir($storageDir)) {
        mkdir($storageDir, 0777, true);
    }

    $pdo = new PDO('sqlite:' . $databasePath);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->exec('PRAGMA foreign_keys = ON');

    initializeDatabase($pdo);

    return $pdo;
}

function initializeDatabase(PDO $pdo): void
{
    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS users (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            email TEXT NOT NULL UNIQUE,
            password TEXT NOT NULL,
            created_at TEXT NOT NULL
        )'
    );

    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS trips (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            user_id INTEGER NOT NULL,
            title TEXT NOT NULL,
            country TEXT NOT NULL,
            city TEXT NOT NULL,
            travel_date TEXT NOT NULL,
            description TEXT NOT NULL,
            location_name TEXT NOT NULL,
            latitude REAL NOT NULL,
            longitude REAL NOT NULL,
            image_url TEXT NOT NULL,
            cost REAL NOT NULL,
            heritage_sites TEXT NOT NULL,
            must_visit_places TEXT NOT NULL,
            transport_rating INTEGER NOT NULL,
            safety_rating INTEGER NOT NULL,
            population_rating INTEGER NOT NULL,
            greenery_rating INTEGER NOT NULL,
            created_at TEXT NOT NULL,
            FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
        )'
    );

    seedDemoData($pdo);
}

function seedDemoData(PDO $pdo): void
{
    $usersCount = (int) $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();

    if ($usersCount > 0) {
        return;
    }

    $createdAt = date('c');

    $users = [
        [
            'name' => 'Анна Морозова',
            'email' => 'anna@example.com',
            'password' => password_hash('demo12345', PASSWORD_DEFAULT),
        ],
        [
            'name' => 'Иван Соколов',
            'email' => 'ivan@example.com',
            'password' => password_hash('demo12345', PASSWORD_DEFAULT),
        ],
    ];

    $userStatement = $pdo->prepare(
        'INSERT INTO users (name, email, password, created_at) VALUES (:name, :email, :password, :created_at)'
    );

    foreach ($users as $user) {
        $userStatement->execute([
            'name' => $user['name'],
            'email' => $user['email'],
            'password' => $user['password'],
            'created_at' => $createdAt,
        ]);
    }

    $trips = [
        [
            'user_id' => 1,
            'title' => 'Осенний Стамбул',
            'country' => 'Турция',
            'city' => 'Стамбул',
            'travel_date' => '2025-10-03',
            'description' => 'Путешествие по историческим кварталам города с акцентом на музеи, рынки и прогулки вдоль Босфора.',
            'location_name' => 'Султанахмет',
            'latitude' => 41.0054,
            'longitude' => 28.9768,
            'image_url' => 'https://images.unsplash.com/photo-1524231757912-21f4fe3a7200?auto=format&fit=crop&w=1200&q=80',
            'cost' => 1480.00,
            'heritage_sites' => 'Собор Святой Софии, дворец Топкапы, цистерна Базилика',
            'must_visit_places' => 'Галатская башня, рынок специй, паром на Кадыкёй',
            'transport_rating' => 8,
            'safety_rating' => 7,
            'population_rating' => 9,
            'greenery_rating' => 5,
            'created_at' => $createdAt,
        ],
        [
            'user_id' => 2,
            'title' => 'Уикенд в Калининграде',
            'country' => 'Россия',
            'city' => 'Калининград',
            'travel_date' => '2026-01-14',
            'description' => 'Короткая поездка с упором на архитектуру, янтарные музеи и выезд к Балтийскому побережью.',
            'location_name' => 'Остров Канта',
            'latitude' => 54.7065,
            'longitude' => 20.5127,
            'image_url' => 'https://images.unsplash.com/photo-1505761671935-60b3a7427bad?auto=format&fit=crop&w=1200&q=80',
            'cost' => 620.00,
            'heritage_sites' => 'Кафедральный собор, Фридландские ворота',
            'must_visit_places' => 'Рыбная деревня, Светлогорск, музей янтаря',
            'transport_rating' => 7,
            'safety_rating' => 8,
            'population_rating' => 6,
            'greenery_rating' => 7,
            'created_at' => $createdAt,
        ],
    ];

    $tripStatement = $pdo->prepare(
        'INSERT INTO trips (
            user_id,
            title,
            country,
            city,
            travel_date,
            description,
            location_name,
            latitude,
            longitude,
            image_url,
            cost,
            heritage_sites,
            must_visit_places,
            transport_rating,
            safety_rating,
            population_rating,
            greenery_rating,
            created_at
        ) VALUES (
            :user_id,
            :title,
            :country,
            :city,
            :travel_date,
            :description,
            :location_name,
            :latitude,
            :longitude,
            :image_url,
            :cost,
            :heritage_sites,
            :must_visit_places,
            :transport_rating,
            :safety_rating,
            :population_rating,
            :greenery_rating,
            :created_at
        )'
    );

    foreach ($trips as $trip) {
        $tripStatement->execute($trip);
    }
}

function currentUser(): ?array
{
    if (!isset($_SESSION['user_id'])) {
        return null;
    }

    $statement = database()->prepare('SELECT id, name, email, created_at FROM users WHERE id = :id');
    $statement->execute(['id' => $_SESSION['user_id']]);

    return $statement->fetch() ?: null;
}

function isPost(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

function url(string $page = 'home', array $params = []): string
{
    $query = array_merge(['page' => $page], $params);

    return '/?' . http_build_query($query);
}

function redirectTo(string $page, array $params = []): never
{
    header('Location: ' . url($page, $params));
    exit;
}

function e(null|string|int|float $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function flash(string $type, string $message): void
{
    $_SESSION['flashes'][] = [
        'type' => $type,
        'message' => $message,
    ];
}

function pullFlashes(): array
{
    $flashes = $_SESSION['flashes'] ?? [];
    unset($_SESSION['flashes']);

    return $flashes;
}

function csrfToken(): string
{
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function verifyCsrf(): void
{
    $token = $_POST['_token'] ?? '';

    if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        flash('danger', 'Сессия формы устарела. Повторите попытку.');
        redirectTo('home');
    }
}

function rememberInput(array $input): void
{
    $_SESSION['old_input'] = $input;
}

function oldInput(string $key, string $default = ''): string
{
    return (string) ($_SESSION['old_input'][$key] ?? $default);
}

function forgetInput(): void
{
    unset($_SESSION['old_input']);
}

function requireAuth(): array
{
    $user = currentUser();

    if ($user === null) {
        flash('warning', 'Для этого действия нужен вход в систему.');
        redirectTo('login');
    }

    return $user;
}

function authenticateUser(string $email, string $password): ?array
{
    $statement = database()->prepare('SELECT * FROM users WHERE email = :email');
    $statement->execute(['email' => mb_strtolower(trim($email))]);
    $user = $statement->fetch();

    if (!$user || !password_verify($password, $user['password'])) {
        return null;
    }

    return $user;
}

function createUser(array $data): array
{
    $errors = [];
    $name = trim($data['name'] ?? '');
    $email = mb_strtolower(trim($data['email'] ?? ''));
    $password = (string) ($data['password'] ?? '');
    $passwordConfirmation = (string) ($data['password_confirmation'] ?? '');

    if ($name === '' || mb_strlen($name) < 2) {
        $errors[] = 'Имя должно содержать минимум 2 символа.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Укажите корректный email.';
    }

    if (mb_strlen($password) < 6) {
        $errors[] = 'Пароль должен содержать минимум 6 символов.';
    }

    if ($password !== $passwordConfirmation) {
        $errors[] = 'Подтверждение пароля не совпадает.';
    }

    $statement = database()->prepare('SELECT COUNT(*) FROM users WHERE email = :email');
    $statement->execute(['email' => $email]);

    if ((int) $statement->fetchColumn() > 0) {
        $errors[] = 'Пользователь с таким email уже существует.';
    }

    if ($errors !== []) {
        return ['errors' => $errors];
    }

    $insert = database()->prepare(
        'INSERT INTO users (name, email, password, created_at) VALUES (:name, :email, :password, :created_at)'
    );
    $insert->execute([
        'name' => $name,
        'email' => $email,
        'password' => password_hash($password, PASSWORD_DEFAULT),
        'created_at' => date('c'),
    ]);

    return ['user_id' => (int) database()->lastInsertId()];
}

function createTrip(array $data, int $userId): array
{
    $requiredFields = [
        'title' => 'Название поездки',
        'country' => 'Страна',
        'city' => 'Город',
        'travel_date' => 'Дата путешествия',
        'description' => 'Описание путешествия',
        'location_name' => 'Местоположение',
        'latitude' => 'Широта',
        'longitude' => 'Долгота',
        'image_url' => 'Изображение',
        'cost' => 'Стоимость',
        'heritage_sites' => 'Культурное наследие',
        'must_visit_places' => 'Места для посещения',
    ];

    $errors = [];

    foreach ($requiredFields as $field => $label) {
        if (trim((string) ($data[$field] ?? '')) === '') {
            $errors[] = "Поле «{$label}» обязательно.";
        }
    }

    $travelDate = trim((string) ($data['travel_date'] ?? ''));
    if ($travelDate !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $travelDate)) {
        $errors[] = 'Дата путешествия должна быть в формате YYYY-MM-DD.';
    }

    $imageUrl = trim((string) ($data['image_url'] ?? ''));
    if ($imageUrl !== '' && !filter_var($imageUrl, FILTER_VALIDATE_URL)) {
        $errors[] = 'Укажите корректную ссылку на изображение.';
    }

    $latitude = filter_var($data['latitude'] ?? null, FILTER_VALIDATE_FLOAT);
    $longitude = filter_var($data['longitude'] ?? null, FILTER_VALIDATE_FLOAT);

    if ($latitude === false || $latitude < -90 || $latitude > 90) {
        $errors[] = 'Широта должна быть числом от -90 до 90.';
    }

    if ($longitude === false || $longitude < -180 || $longitude > 180) {
        $errors[] = 'Долгота должна быть числом от -180 до 180.';
    }

    $cost = filter_var($data['cost'] ?? null, FILTER_VALIDATE_FLOAT);
    if ($cost === false || $cost < 0) {
        $errors[] = 'Стоимость должна быть числом не меньше 0.';
    }

    $ratings = [
        'transport_rating' => 'Удобство передвижения',
        'safety_rating' => 'Безопасность',
        'population_rating' => 'Населённость',
        'greenery_rating' => 'Растительность',
    ];

    foreach ($ratings as $field => $label) {
        $value = filter_var($data[$field] ?? null, FILTER_VALIDATE_INT);
        if ($value === false || $value < 1 || $value > 10) {
            $errors[] = "Оценка «{$label}» должна быть от 1 до 10.";
        }
    }

    if ($errors !== []) {
        return ['errors' => $errors];
    }

    $statement = database()->prepare(
        'INSERT INTO trips (
            user_id,
            title,
            country,
            city,
            travel_date,
            description,
            location_name,
            latitude,
            longitude,
            image_url,
            cost,
            heritage_sites,
            must_visit_places,
            transport_rating,
            safety_rating,
            population_rating,
            greenery_rating,
            created_at
        ) VALUES (
            :user_id,
            :title,
            :country,
            :city,
            :travel_date,
            :description,
            :location_name,
            :latitude,
            :longitude,
            :image_url,
            :cost,
            :heritage_sites,
            :must_visit_places,
            :transport_rating,
            :safety_rating,
            :population_rating,
            :greenery_rating,
            :created_at
        )'
    );

    $statement->execute([
        'user_id' => $userId,
        'title' => trim((string) $data['title']),
        'country' => trim((string) $data['country']),
        'city' => trim((string) $data['city']),
        'travel_date' => $travelDate,
        'description' => trim((string) $data['description']),
        'location_name' => trim((string) $data['location_name']),
        'latitude' => (float) $latitude,
        'longitude' => (float) $longitude,
        'image_url' => $imageUrl,
        'cost' => (float) $cost,
        'heritage_sites' => trim((string) $data['heritage_sites']),
        'must_visit_places' => trim((string) $data['must_visit_places']),
        'transport_rating' => (int) $data['transport_rating'],
        'safety_rating' => (int) $data['safety_rating'],
        'population_rating' => (int) $data['population_rating'],
        'greenery_rating' => (int) $data['greenery_rating'],
        'created_at' => date('c'),
    ]);

    return ['trip_id' => (int) database()->lastInsertId()];
}

function fetchUserTrips(int $userId): array
{
    $statement = database()->prepare(
        'SELECT trips.*, users.name AS author_name
         FROM trips
         INNER JOIN users ON users.id = trips.user_id
         WHERE trips.user_id = :user_id
         ORDER BY travel_date DESC, trips.id DESC'
    );
    $statement->execute(['user_id' => $userId]);

    return $statement->fetchAll();
}

function fetchCommunityTrips(?int $excludeUserId = null, int $limit = 12): array
{
    $sql = 'SELECT trips.*, users.name AS author_name
            FROM trips
            INNER JOIN users ON users.id = trips.user_id';
    $params = [];

    if ($excludeUserId !== null) {
        $sql .= ' WHERE trips.user_id != :exclude_user_id';
        $params['exclude_user_id'] = $excludeUserId;
    }

    $sql .= ' ORDER BY travel_date DESC, trips.id DESC LIMIT :limit';

    $statement = database()->prepare($sql);

    foreach ($params as $name => $value) {
        $statement->bindValue(':' . $name, $value, PDO::PARAM_INT);
    }

    $statement->bindValue(':limit', $limit, PDO::PARAM_INT);
    $statement->execute();

    return $statement->fetchAll();
}

function findTrip(int $id): ?array
{
    $statement = database()->prepare(
        'SELECT trips.*, users.name AS author_name, users.email AS author_email
         FROM trips
         INNER JOIN users ON users.id = trips.user_id
         WHERE trips.id = :id'
    );
    $statement->execute(['id' => $id]);

    return $statement->fetch() ?: null;
}

function appStats(): array
{
    $users = (int) database()->query('SELECT COUNT(*) FROM users')->fetchColumn();
    $trips = (int) database()->query('SELECT COUNT(*) FROM trips')->fetchColumn();
    $averageCost = (float) database()->query('SELECT AVG(cost) FROM trips')->fetchColumn();

    return [
        'users' => $users,
        'trips' => $trips,
        'average_cost' => $averageCost,
    ];
}

function logoutUser(): void
{
    unset($_SESSION['user_id']);
    flash('success', 'Вы вышли из системы.');
}
