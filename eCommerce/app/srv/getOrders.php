<?php
$ordersFile = __DIR__ . '/../../onlineOrders/onlineOrders.db';
$allOrders = file_exists($ordersFile) ? unserialize(file_get_contents($ordersFile)) : [];
header('Content-Type: application/json');
echo json_encode($allOrders);
?>
