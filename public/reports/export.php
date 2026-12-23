<?php
require __DIR__ . '/../../src/crud.php';
require __DIR__ . '/../../src/reports.php';

require_login();

[$from, $to] = report_dates();
$report = $_GET['report'] ?? 'revenue';

if ($report === 'top') {
    $rows = report_top_products($from, $to);
    $header = ['Товар', 'Виробник', 'Продано, шт.', 'Виручка, грн'];
    $map = static fn($r) => [$r['component'], $r['manufacturer'], $r['items_sold'], $r['revenue']];
    $file = 'top_products';
} else {
    $rows = report_revenue_by_category($from, $to);
    $header = ['Категорія', 'Замовлень', 'Продано, шт.', 'Виручка, грн'];
    $map = static fn($r) => [$r['category'], $r['orders_count'], $r['items_sold'], $r['revenue']];
    $file = 'revenue_by_category';
}

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $file . '_' . date('Y-m-d') . '.csv"');

$out = fopen('php://output', 'w');
fwrite($out, "\xEF\xBB\xBF"); // BOM, щоб Excel правильно показав кирилицю
fputcsv($out, $header);
foreach ($rows as $r) {
    fputcsv($out, $map($r));
}
fclose($out);
