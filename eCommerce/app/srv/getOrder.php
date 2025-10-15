<?php
$ordersFile = __DIR__ . '/../../onlineOrders/onlineOrders.db';
$code = $_POST['code'] ?? '';

$allOrders = file_exists($ordersFile) ? unserialize(file_get_contents($ordersFile)) : [];

$orderFound = null;
foreach($allOrders as $order){
    if($order['code'] === $code){
        $orderFound = $order;
        break;
    }
}

header('Content-Type: application/json');
if($orderFound){
    echo json_encode($orderFound);
} else {
    echo json_encode(['error'=>'Order not found']);
}
?>
