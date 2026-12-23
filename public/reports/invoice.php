<?php
require __DIR__ . '/../../src/crud.php';
require __DIR__ . '/../../src/reports.php';

require_login();

$id = (isset($_GET['id']) && ctype_digit((string) $_GET['id'])) ? (int) $_GET['id'] : 0;

$st = db()->prepare(
    'SELECT o.id, o.order_date, o.status, u.name AS customer, u.email
     FROM orders o JOIN users u ON u.id = o.user_id WHERE o.id = ?'
);
$st->execute([$id]);
$order = $st->fetch();

$items = [];
$total = 0.0;
if ($order) {
    $st = db()->prepare(
        'SELECT c.name AS component, oi.qty, oi.price_at_order
         FROM order_items oi JOIN components c ON c.id = oi.component_id
         WHERE oi.order_id = ? ORDER BY c.name'
    );
    $st->execute([$id]);
    $items = $st->fetchAll();
    foreach ($items as $it) {
        $total += (float) $it['qty'] * (float) $it['price_at_order'];
    }
}

$money = static fn($v) => number_format((float) $v, 2, ',', ' ');

if (!$order) {
    page_header('Квитанція');
    echo '<div class="alert err">Замовлення не знайдено.</div>';
    page_footer();
    exit;
}

$statusLabel = ORDER_STATUS_LABELS[$order['status']] ?? $order['status'];
?>
<!doctype html>
<html lang="uk"><head><meta charset="utf-8">
<title>Квитанція №<?= h($order['id']) ?></title>
<style>
 body { font-family: Arial, sans-serif; max-width: 720px; margin: 24px auto; color: #222; }
 h1 { font-size: 22px; }
 table { border-collapse: collapse; width: 100%; margin-top: 12px; }
 th, td { border: 1px solid #ccc; padding: 6px 10px; text-align: left; }
 th { background: #eee; }
 .right { text-align: right; }
 .meta { color: #555; }
 .noprint { margin-top: 16px; }
 @media print { .noprint { display: none; } body { margin: 0; } }
</style></head><body>
<h1>Квитанція на замовлення №<?= h($order['id']) ?></h1>
<p class="meta">
  Дата: <?= h($order['order_date']) ?><br>
  Замовник: <?= h($order['customer']) ?> (<?= h($order['email']) ?>)<br>
  Статус: <?= h($statusLabel) ?>
</p>
<table>
  <tr><th>Товар</th><th>К-сть</th><th>Ціна, грн</th><th>Сума, грн</th></tr>
  <?php foreach ($items as $it): $line = (float) $it['qty'] * (float) $it['price_at_order']; ?>
  <tr>
    <td><?= h($it['component']) ?></td>
    <td><?= h($it['qty']) ?></td>
    <td class="right"><?= $money($it['price_at_order']) ?></td>
    <td class="right"><?= $money($line) ?></td>
  </tr>
  <?php endforeach; ?>
  <tr><td colspan="3" class="right"><b>Разом до сплати</b></td><td class="right"><b><?= $money($total) ?></b></td></tr>
</table>
<div class="noprint">
  <button onclick="window.print()">Друк</button>
  <a href="/orders/index.php">← До замовлень</a>
</div>
</body></html>
