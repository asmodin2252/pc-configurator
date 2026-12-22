<?php
require __DIR__ . '/../src/crud.php';

if (is_logged_in()) {
    redirect('/index.php');
}

$email = '';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $email = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    if ($email === '' || $password === '') {
        $error = 'Введіть email і пароль.';
    } elseif (attempt_login($email, $password)) {
        flash('ok', 'Вітаємо, ' . current_user()['name'] . '!');
        redirect('/index.php');
    } else {
        $error = 'Невірний email або пароль.';
    }
}

page_header('Вхід у систему');
if ($error !== '') {
    echo '<div class="alert err">' . h($error) . '</div>';
}
echo '<form method="post" novalidate>' . csrf_field();
echo '<div class="field"><label for="email">Email</label>'
   . '<input id="email" type="email" name="email" value="' . h($email) . '" maxlength="150"></div>';
echo '<div class="field"><label for="password">Пароль</label>'
   . '<input id="password" type="password" name="password" maxlength="72"></div>';
echo '<button type="submit">Увійти</button> <a class="btn light" href="/register.php">Реєстрація</a></form>';
echo '<p class="note">Демо-акаунти: admin@pcshop.test / admin123 (адміністратор), '
   . 'manager@pcshop.test / manager123 (контент-менеджер), andriy@pcshop.test / user123 (користувач).</p>';
page_footer();
