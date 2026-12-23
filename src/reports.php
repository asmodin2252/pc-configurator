<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';

// Зчитує й перевіряє фільтр за датами з рядка запиту. Повертає [from, to] або '' якщо не задано.
function report_dates(): array
{
    $norm = static function (mixed $v): string {
        $v = is_string($v) ? trim($v) : '';
        return preg_match('/^\d{4}-\d{2}-\d{2}$/', $v) ? $v : '';
    };
    return [$norm($_GET['from'] ?? ''), $norm($_GET['to'] ?? '')];
}

// Умова WHERE за датою замовлення та відповідні параметри (поле — повна назва стовпця дати).
function date_where(string $dateCol, string $from, string $to): array
{
    $cond = [];
    $bind = [];
    if ($from !== '') {
        $cond[] = "$dateCol >= ?";
        $bind[] = $from . ' 00:00:00';
    }
    if ($to !== '') {
        $cond[] = "$dateCol <= ?";
        $bind[] = $to . ' 23:59:59';
    }
    return [$cond ? ' WHERE ' . implode(' AND ', $cond) : '', $bind];
}

// Звіт 1: виручка і кількість проданих товарів за категоріями.
function report_revenue_by_category(string $from, string $to): array
{
    [$where, $bind] = date_where('o.order_date', $from, $to);
    $sql = 'SELECT cat.name AS category,
                   COUNT(DISTINCT o.id)        AS orders_count,
                   SUM(oi.qty)                 AS items_sold,
                   SUM(oi.qty * oi.price_at_order) AS revenue
            FROM order_items oi
            JOIN orders o      ON o.id = oi.order_id
            JOIN components c  ON c.id = oi.component_id
            JOIN categories cat ON cat.id = c.category_id'
         . $where .
           ' GROUP BY cat.id, cat.name
            ORDER BY revenue DESC';
    $st = db()->prepare($sql);
    $st->execute($bind);
    return $st->fetchAll();
}

// Звіт 2: топ-10 товарів за кількістю продажів.
function report_top_products(string $from, string $to): array
{
    [$where, $bind] = date_where('o.order_date', $from, $to);
    $sql = 'SELECT c.name AS component, m.name AS manufacturer,
                   SUM(oi.qty)                 AS items_sold,
                   SUM(oi.qty * oi.price_at_order) AS revenue
            FROM order_items oi
            JOIN orders o       ON o.id = oi.order_id
            JOIN components c   ON c.id = oi.component_id
            JOIN manufacturers m ON m.id = c.manufacturer_id'
         . $where .
           ' GROUP BY c.id, c.name, m.name
            ORDER BY items_sold DESC, revenue DESC
            LIMIT 10';
    $st = db()->prepare($sql);
    $st->execute($bind);
    return $st->fetchAll();
}

// Звіт 3: замовлення за статусами.
function report_orders_by_status(string $from, string $to): array
{
    [$where, $bind] = date_where('o.order_date', $from, $to);
    $sql = 'SELECT o.status,
                   COUNT(*) AS orders_count,
                   COALESCE(SUM(t.total), 0) AS revenue
            FROM orders o
            LEFT JOIN (
                SELECT order_id, SUM(qty * price_at_order) AS total
                FROM order_items GROUP BY order_id
            ) t ON t.order_id = o.id'
         . $where .
           ' GROUP BY o.status
            ORDER BY orders_count DESC';
    $st = db()->prepare($sql);
    $st->execute($bind);
    return $st->fetchAll();
}

const ORDER_STATUS_LABELS = [
    'new'        => 'Нове',
    'processing' => 'В обробці',
    'shipped'    => 'Відправлено',
    'completed'  => 'Виконано',
    'cancelled'  => 'Скасовано',
];
