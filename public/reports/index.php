<?php
require __DIR__ . '/../../src/crud.php';
require __DIR__ . '/../../src/reports.php';

require_login();

[$from, $to] = report_dates();
$revenue = report_revenue_by_category($from, $to);
$top     = report_top_products($from, $to);
$status  = report_orders_by_status($from, $to);

$money = static fn($v) => number_format((float) $v, 2, ',', ' ');
$qs = http_build_query(array_filter(['from' => $from, 'to' => $to]));

page_header('Звіти й аналітика');

echo '<form method="get" class="toolbar">'
   . '<label>Період з <input type="date" name="from" value="' . h($from) . '"></label> '
   . '<label>по <input type="date" name="to" value="' . h($to) . '"></label> '
   . '<button type="submit">Застосувати</button> '
   . '<a class="btn light" href="/reports/index.php">Скинути</a></form>';

// Звіт 1
echo '<h2>Виручка за категоріями</h2>';
echo '<p><a class="btn" href="/reports/export.php?report=revenue&amp;' . h($qs) . '">⤓ Експорт у CSV</a></p>';
echo '<table><tr><th>Категорія</th><th>Замовлень</th><th>Продано, шт.</th><th>Виручка, грн</th></tr>';
$sum = 0;
foreach ($revenue as $r) {
    $sum += (float) $r['revenue'];
    echo '<tr><td>' . h($r['category']) . '</td><td>' . h($r['orders_count']) . '</td><td>'
       . h($r['items_sold']) . '</td><td>' . $money($r['revenue']) . '</td></tr>';
}
if (!$revenue) {
    echo '<tr><td colspan="4">За обраний період продажів немає.</td></tr>';
} else {
    echo '<tr><td colspan="3"><b>Разом</b></td><td><b>' . $money($sum) . '</b></td></tr>';
}
echo '</table>';

// Звіт 2
echo '<h2>Топ-10 товарів за продажами</h2>';
echo '<p><a class="btn" href="/reports/export.php?report=top&amp;' . h($qs) . '">⤓ Експорт у CSV</a></p>';
echo '<table><tr><th>Товар</th><th>Виробник</th><th>Продано, шт.</th><th>Виручка, грн</th></tr>';
foreach ($top as $r) {
    echo '<tr><td>' . h($r['component']) . '</td><td>' . h($r['manufacturer']) . '</td><td>'
       . h($r['items_sold']) . '</td><td>' . $money($r['revenue']) . '</td></tr>';
}
if (!$top) {
    echo '<tr><td colspan="4">Немає даних.</td></tr>';
}
echo '</table>';

// Звіт 3
echo '<h2>Замовлення за статусами</h2>';
echo '<table><tr><th>Статус</th><th>Замовлень</th><th>Сума, грн</th></tr>';
foreach ($status as $r) {
    $label = ORDER_STATUS_LABELS[$r['status']] ?? $r['status'];
    echo '<tr><td>' . h($label) . '</td><td>' . h($r['orders_count']) . '</td><td>'
       . $money($r['revenue']) . '</td></tr>';
}
if (!$status) {
    echo '<tr><td colspan="3">Немає даних.</td></tr>';
}
echo '</table>';

echo '<p class="note">Друкована квитанція на замовлення: /reports/invoice.php?id=&lt;номер замовлення&gt;</p>';
page_footer();
