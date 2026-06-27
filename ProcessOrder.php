<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    $_SESSION['error_message'] = "Please login to place an order.";
    header("Location: Home.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $order_type = $_POST['order_type'];
    $user_id = $_SESSION['user_id'];
    
    // Create uploads directory if it doesn't exist
    $upload_dir = 'uploads/';
    if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    // Handle file upload
    $file_path = '';
    if (isset($_FILES['file']) && $_FILES['file']['error'] === 0) {
        $file_name = time() . '_' . basename($_FILES['file']['name']);
        $target_file = $upload_dir . $file_name;
        
        if (move_uploaded_file($_FILES['file']['tmp_name'], $target_file)) {
            $file_path = $target_file;
        } else {
            $_SESSION['error_message'] = "Failed to upload file.";
            header("Location: " . ucfirst($order_type) . ".php");
            exit();
        }
    }

    // Load or create orders.xml
     $xml_file = __DIR__ . '/Admin/uploads/orders.xml';
    
    if (file_exists($xml_file)) {
        $xml = simplexml_load_file($xml_file);
    } else {
        $xml = new SimpleXMLElement('<?xml version="1.0" encoding="UTF-8"?><orders></orders>');
    }

    // Generate unique order ID
    $order_id = 'ORD_' . strtoupper($order_type) . '_' . time() . '_' . rand(1000, 9999);

    // Create new order
    $order = $xml->addChild('order');
    $order->addChild('order_id', $order_id);
    $order->addChild('user_id', $user_id);
    $order->addChild('order_type', $order_type);
    $order->addChild('file_path', htmlspecialchars($file_path));
    
    // Add order-specific details based on type
    $details = $order->addChild('details');
    
    // Add total price
    $total_price = isset($_POST['total_price']) ? $_POST['total_price'] : '0';
    $order->addChild('total_price', htmlspecialchars($total_price));
    
    switch ($order_type) {
        case 'document':
            $details->addChild('paper_size', htmlspecialchars($_POST['paper_size']));
            $details->addChild('print_type', htmlspecialchars($_POST['print_type']));
            $details->addChild('print_side', htmlspecialchars($_POST['print_side']));
            $details->addChild('copies', htmlspecialchars($_POST['copies']));
            break;
            
        case 'tarpaulin':
            $size = $_POST['size'];
            if ($size === 'custom' && !empty($_POST['custom_size'])) {
                $size = 'Custom: ' . $_POST['custom_size'];
            }
            $details->addChild('size', htmlspecialchars($size));
            $details->addChild('material', htmlspecialchars($_POST['material']));
            $details->addChild('finishing', htmlspecialchars($_POST['finishing']));
            $details->addChild('quantity', htmlspecialchars($_POST['quantity']));
            break;
            
        case 'stickers':
            $size = $_POST['size'];
            if ($size === 'custom' && !empty($_POST['custom_size'])) {
                $size = 'Custom: ' . $_POST['custom_size'];
            }
            $details->addChild('sticker_type', htmlspecialchars($_POST['sticker_type']));
            $details->addChild('size', htmlspecialchars($size));
            $details->addChild('material', htmlspecialchars($_POST['material']));
            $details->addChild('quantity', htmlspecialchars($_POST['quantity']));
            break;
            
        case 'business_cards':
            $details->addChild('size', htmlspecialchars($_POST['size']));
            $details->addChild('paper_type', htmlspecialchars($_POST['paper_type']));
            $details->addChild('finish', htmlspecialchars($_POST['finish']));
            $details->addChild('print_side', htmlspecialchars($_POST['print_side']));
            $details->addChild('quantity', htmlspecialchars($_POST['quantity']));
            break;
    }
    
    // Add special instructions if provided
    if (!empty($_POST['instructions'])) {
        $details->addChild('instructions', htmlspecialchars($_POST['instructions']));
    }
    
    $order->addChild('status', 'Pending');
    $order->addChild('created_at', date('Y-m-d H:i:s'));

    // Save to file with proper formatting
    $dom = new DOMDocument('1.0');
    $dom->preserveWhiteSpace = false;
    $dom->formatOutput = true;
    $dom->loadXML($xml->asXML());
    $dom->save($xml_file);

    $_SESSION['success_message'] = "Order placed successfully! Order ID: " . $order_id;
    header("Location: Home.php");
    exit();
} else {
    header("Location: Home.php");
    exit();
}
?>