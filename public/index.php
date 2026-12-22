<?php
require __DIR__ . '/../src/crud.php';

require_login();

// Показуємо лише ті розділи, які доступні поточній ролі для перегляду.
$cards = [];
foreach (entities() as $key => $e) {
    $full = entity($key);
    if (!role_at_least($full['view_role'])) {
        continue;
    }
    $cards[$key] = [$full['title'], (int) db()->query('SELECT COUNT(*) FROM ' . $full['table'])->fetchColumn()];
}

page_header('Каталог та конфігуратор ПК');
echo '<p>Вебсистема з базою даних «Архітектура ПК»: комплектуючі, периферія, збірки та замовлення. '
   . 'Доступ до розділів залежить від вашої ролі.</p><div class="cards">';
foreach ($cards as $key => [$title, $n]) {
    echo '<a class="card" href="/' . h($key) . '/index.php"><b>' . $n . '</b>' . h($title) . '</a>';
}
echo '<a class="card" href="/reports/index.php"><b>&#9735;</b>Звіти й аналітика</a>';
echo '</div>';
page_footer();
