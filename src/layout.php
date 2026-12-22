<?php
declare(strict_types=1);

// Пункти меню з потрібною роллю для перегляду. Нижче вони фільтруються за роллю користувача.
function nav_items(): array
{
    return [
        ['/index.php',                  'Головна',            'user'],
        ['/manufacturers/index.php',    'Виробники',          'user'],
        ['/categories/index.php',       'Категорії',          'user'],
        ['/components/index.php',       'Товари',             'user'],
        ['/specs/index.php',            'Характеристики',     'user'],
        ['/builds/index.php',           'Збірки',             'user'],
        ['/build_components/index.php', 'Склад збірок',       'user'],
        ['/orders/index.php',           'Замовлення',         'user'],
        ['/order_items/index.php',      'Позиції замовлень',  'user'],
        ['/orders/from_build.php',      'Замовлення зі збірки', 'admin'],
        ['/reports/index.php',          'Звіти',              'user'],
        ['/users/index.php',            'Користувачі',        'admin'],
        ['/audit/index.php',            'Журнал змін',        'admin'],
    ];
}

function page_header(string $title): void
{
    $current = $_SERVER['SCRIPT_NAME'] ?? '';
    $user = function_exists('current_user') ? current_user() : null;

    echo '<!doctype html><html lang="uk"><head><meta charset="utf-8">';
    echo '<meta name="viewport" content="width=device-width, initial-scale=1">';
    echo '<title>' . h($title) . ' — Архітектура ПК</title>';
    echo '<link rel="stylesheet" href="/assets/style.css"></head><body>';

    echo '<div class="authbar">';
    if ($user) {
        $roleLabel = ROLE_LABELS[$user['role']] ?? $user['role'];
        echo '<span>' . h($user['name']) . ' · <b>' . h($roleLabel) . '</b></span>';
        echo '<a href="/logout.php">Вийти</a>';
    } else {
        echo '<span>Ви не увійшли</span><a href="/login.php">Вхід</a> <a href="/register.php">Реєстрація</a>';
    }
    echo '</div>';

    echo '<nav>';
    if ($user) {
        foreach (nav_items() as [$url, $label, $need]) {
            if (!role_at_least($need)) {
                continue;
            }
            $class = $url === $current ? ' class="active"' : '';
            echo '<a href="' . h($url) . '"' . $class . '>' . h($label) . '</a>';
        }
    }
    echo '</nav><main><h1>' . h($title) . '</h1>';
    foreach (flash_pull() as [$type, $message]) {
        echo '<div class="alert ' . h($type) . '">' . h($message) . '</div>';
    }
}

function page_footer(): void
{
    echo '</main><footer>РГР · Організація баз даних · Каталог і конфігуратор ПК «Архітектура ПК»</footer></body></html>';
}
