<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && $_POST['action'] === 'add_to_cart') {
        $p_id = intval($_POST['product_id']);
        $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;
        
        foreach ($products as $p) {
            if ($p['id'] === $p_id) {
                if (isset($_SESSION['cart'][$p_id])) {
                    $_SESSION['cart'][$p_id]['quantity'] += $quantity;
                } else {
                    $_SESSION['cart'][$p_id] = [
                        'name' => $p['name'],
                        'price' => $p['price'],
                        'image' => $p['image'],
                        'quantity' => $quantity
                    ];
                }
                $message = "Đã thêm <strong>{$p['name']}</strong> vào giỏ hàng!";
                $messageType = 'success';
                break;
            }
        }
    }
    
    if (isset($_POST['action']) && $_POST['action'] === 'remove_item') {
        $p_id = intval($_POST['product_id']);
        if (isset($_SESSION['cart'][$p_id])) {
            unset($_SESSION['cart'][$p_id]);
            $message = "Đã xóa sản phẩm khỏi giỏ hàng.";
            $messageType = 'info';
        }
    }

    if (isset($_POST['action']) && $_POST['action'] === 'clear_cart') {
        $_SESSION['cart'] = [];
        $message = "Đã làm trống giỏ hàng.";
        $messageType = 'info';
    }

    if (isset($_POST['action']) && $_POST['action'] === 'checkout') {
        $name = htmlspecialchars($_POST['customer_name'] ?? '');
        $phone = htmlspecialchars($_POST['customer_phone'] ?? '');
        $address = htmlspecialchars($_POST['customer_address'] ?? '');
        $note = htmlspecialchars($_POST['customer_note'] ?? '');
        
        if (!empty($name) && !empty($phone) && !empty($address) && !empty($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
            $message = "<strong>Đặt hàng thành công!</strong> Cảm ơn bạn {$name}. Chúng tôi sẽ giao hàng tới: {$address} trong ít phút.";
            $messageType = 'success';
        } else {
            $message = "Vui lòng điền đầy đủ thông tin giao hàng.";
            $messageType = 'error';
        }
    }
}

$cart_total = 0;
$cart_count = 0;
foreach ($_SESSION['cart'] as $item) {
    $cart_total += $item['price'] * $item['quantity'];
    $cart_count += $item['quantity'];
}