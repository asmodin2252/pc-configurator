<?php
require __DIR__ . '/../../src/crud.php';

require_role('admin');

$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 20;

$total = (int) db()->query('SELECT COUNT(*) FROM audit_log')->fetchColumn();
$pages = max(1, (int) ceil($total / $perPage));
$page = min($page, $pages);

$st = db()->prepare(
    'SELECT created_at, username, action, entity, record_id
     FROM audit_log ORDER BY id DESC LIMIT :lim OFFSET :off'
);
$st->bindValue(':lim', $perPage, PDO::PARAM_INT);
$st->bindValue(':off', ($page - 1) * $perPage, PDO::PARAM_INT);
$st->execute();
$rows = $st->fetchAll();

$actionLabels = ['create' => 'Створення', 'update' => 'Зміна', 'delete' => 'Видалення'];

page_header('Журнал змін (аудит)');
echo '<p>Хто, коли і що змінив у системі. Записів: ' . $total . '.</p>';
echo '<table><tr><th>Час</th><th>Користувач</th><th>Дія</th><th>Розділ</th><th>Запис (ключ)</th></tr>';
foreach ($rows as $r) {
    echo '<tr><td>' . h($r['created_at']) . '</td><td>' . h($r['username']) . '</td><td>'
       . h($actionLabels[$r['action']] ?? $r['action']) . '</td><td>' . h($r['entity']) . '</td><td>'
       . h($r['record_id']) . '</td></tr>';
}
if (!$rows) {
    echo '<tr><td colspan="5">Журнал порожній.</td></tr>';
}
echo '</table>';

if ($pages > 1) {
    echo '<div class="pager">';
    for ($p = 1; $p <= $pages; $p++) {
        echo $p === $page
            ? '<span class="cur">' . $p . '</span>'
            : '<a href="?page=' . $p . '">' . $p . '</a>';
    }
    echo '</div>';
}
page_footer();
