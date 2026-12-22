<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

// Ролі за зростанням прав. Вища роль має всі можливості нижчих.
const ROLE_RANK = [
    'user'            => 1,   // лише перегляд
    'content_manager' => 2,   // перегляд + редагування каталогу
    'admin'           => 3,   // повний доступ
];

const ROLE_LABELS = [
    'user'            => 'Користувач',
    'content_manager' => 'Контент-менеджер',
    'admin'           => 'Адміністратор',
];

function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function is_logged_in(): bool
{
    return current_user() !== null;
}

// Поточна роль має щонайменше рівень потрібної ролі?
function role_at_least(string $need): bool
{
    $u = current_user();
    if ($u === null) {
        return false;
    }
    $have = ROLE_RANK[$u['role']] ?? 0;
    $want = ROLE_RANK[$need] ?? 99;
    return $have >= $want;
}

function attempt_login(string $email, string $password): bool
{
    $st = db()->prepare('SELECT id, name, email, role, password_hash FROM users WHERE email = ?');
    $st->execute([$email]);
    $row = $st->fetch();
    if ($row && password_verify($password, $row['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id'   => (int) $row['id'],
            'name' => $row['name'],
            'role' => $row['role'],
        ];
        return true;
    }
    return false;
}

function logout(): void
{
    $_SESSION = [];
    session_regenerate_id(true);
}

// Сторінка доступна лише після входу.
function require_login(): void
{
    if (!is_logged_in()) {
        redirect('/login.php');
    }
}

// Сторінка доступна лише для ролі не нижче $need.
function require_role(string $need): void
{
    require_login();
    if (!role_at_least($need)) {
        http_response_code(403);
        page_header('Доступ заборонено');
        echo '<div class="alert err">У вас немає прав для цієї дії. Потрібна роль: '
            . h(ROLE_LABELS[$need] ?? $need) . '.</div>';
        page_footer();
        exit;
    }
}
