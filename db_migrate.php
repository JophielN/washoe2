<?php
require_once 'config/database.php';
$db = getDB();

$queries = [
    "ALTER TABLE promos ADD COLUMN code VARCHAR(20) UNIQUE AFTER title",
    "ALTER TABLE orders ADD COLUMN promo_id INT NULL AFTER service_id",
    "ALTER TABLE orders ADD COLUMN discount_amount DECIMAL(10,2) DEFAULT 0 AFTER total_price",
    "ALTER TABLE orders ADD COLUMN payment_method ENUM('COD', 'Online') DEFAULT 'Online' AFTER status",
    "ALTER TABLE orders ADD COLUMN payment_status ENUM('Pending', 'Paid', 'Failed', 'Cancelled') DEFAULT 'Pending' AFTER payment_method",
    "ALTER TABLE orders ADD COLUMN snap_token VARCHAR(255) NULL AFTER payment_status",
    "ALTER TABLE orders ADD COLUMN is_locked TINYINT(1) DEFAULT 0 AFTER snap_token",
    "ALTER TABLE deliveries ADD COLUMN courier_id INT NULL AFTER order_id",
    "UPDATE promos SET code = 'AKHIRTAHUN' WHERE id = 1",
    "UPDATE promos SET code = 'FREEPICKUP' WHERE id = 2",
    "UPDATE promos SET code = 'BUY3GET1' WHERE id = 3"
];

foreach ($queries as $q) {
    try {
        $db->exec($q);
        echo "Executed: $q\n";
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage() . " on $q\n";
    }
}
echo "Migration complete.\n";
