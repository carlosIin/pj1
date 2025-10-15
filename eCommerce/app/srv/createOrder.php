<?php
$ordersFile = __DIR__ . '/../../onlineOrders/onlineOrders.db';

$code = $_POST['code'] ?? '';
$clientName = $_POST['clientName'] ?? '';
$address = $_POST['address'] ?? '';
$email = $_POST['email'] ?? '';
$phone = $_POST['phone'] ?? '';
$products = $_POST['products'] ?? [];

$allProducts = [
    ['name' => 'Lego City', 'price' => 50],
    ['name' => 'Lego Harry Potter', 'price' => 75],
    ['name' => 'Lego Marvel', 'price' => 100],
    ['name' => 'Lego Star Wars', 'price' => 75],
];

$total = 0;
$orderProducts = [];
foreach($products as $idx => $prod) {
    if(isset($prod['selected']) && $prod['selected']==1){
        $qty = max(1,(int)$prod['quantity']);
        $price = $allProducts[$idx]['price'];
        $total += $price * $qty;
        $orderProducts[] = ['name'=>$allProducts[$idx]['name'],'quantity'=>$qty,'price'=>$price];
    }
}
$totalIVA = round($total*1.21,2);

$order = [
    'code'=>$code,
    'clientName'=>$clientName,
    'address'=>$address,
    'email'=>$email,
    'phone'=>$phone,
    'products'=>$orderProducts,
    'total'=>$totalIVA
];

$allOrders = file_exists($ordersFile) ? unserialize(file_get_contents($ordersFile)) : [];
$allOrders[] = $order;
file_put_contents($ordersFile, serialize($allOrders));

header('Content-Type: application/json');
echo json_encode(['total'=>$totalIVA]);
?>
