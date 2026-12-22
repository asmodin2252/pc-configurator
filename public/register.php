<?php
require __DIR__ . '/../src/crud.php';

if (is_logged_in()) {
    redirect('/index.php');
}

$data = ['name' => '', 'email' => ''];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $data['name']  = trim((string) ($_POST['name'] ?? ''));
    $data['email'] = trim((string) ($_POST['email'] ?? ''));
    $password      = (string) ($_POST['password'] ?? '');

    if (char_len($data['name']) < 2 || char_len($data['name']) > 100) {
        $errors['name'] = "Ім'я має бути від 2 до 100 символів.";
    }
    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL) || char_len($data['email']) > 150) {
        $errors['email'] = 'Введіть коректний email.';
    }
    if (char_len($password) < 6 || char_len($password) > 72) {
        $errors['password'] = 'Пароль має бути від 6 до 72 символів.';
    }

    if (!$errors) {
        try {
            // Нові користувачі завжди отримують роль user (лише перегляд).
            db()->prepare('INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, ?)')
                ->execute([$data['name'], $data['email'], password_hash($password, PASSWORD_DEFAULT), 'user']);
            flash('ok', 'Акаунт створено. Тепер увійдіть.');
            redirect('/login.php');
        } catch (PDOException $ex) {
            if ((int) ($ex->errorInfo[1] ?? 0) === 1062) {
                $errors['email'] = 'Користувач із таким email уже існує.';
            } else {
                error_log('register: ' . $ex->getMessage());
                $errors['_form'] = 'Не вдалося створити акаунт. Спробуйте пізніше.';
            }
        }
    }
}

page_header('Реєстрація');
if (isset($errors['_form'])) {
    echo '<div class="alert err">' . h($errors['_form']) . '</div>';
}
echo '<form method="post" novalidate>' . csrf_field();
foreach ([['name', "Ім'я", 'text'], ['email', 'Email', 'email'], ['password', 'Пароль', 'password']] as [$f, $label, $type]) {
    $val = $type === 'password' ? '' : h($data[$f]);
    echo '<div class="field"><label for="' . $f . '">' . h($label) . '</label>'
       . '<input id="' . $f . '" type="' . $type . '" name="' . $f . '" value="' . $val . '">';
    if (isset($errors[$f])) {
        echo '<div class="error">' . h($errors[$f]) . '</div>';
    }
    echo '</div>';
}
echo '<button type="submit">Зареєструватися</button> <a class="btn light" href="/login.php">Уже маю акаунт</a></form>';
page_footer();
