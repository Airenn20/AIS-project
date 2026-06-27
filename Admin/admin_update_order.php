<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit();
}

if (isset($_GET['order_id']) && isset($_GET['status'])) {
    $order_id = $_GET['order_id'];
    $new_status = $_GET['status'];
    
    // Try multiple path options
    $xml_file_options = [
        'uploads/orders.xml',
        './uploads/orders.xml',
        __DIR__ . '/uploads/orders.xml'
    ];
    
    foreach ($xml_file_options as $xml_file) {
        if (file_exists($xml_file)) {
            $xml = simplexml_load_file($xml_file);
            
            if ($xml && isset($xml->order)) {
                foreach ($xml->order as $order) {
                    if ((string)$order->order_id === $order_id) {
                        $order->status = $new_status;
                        break;
                    }
                }
                
                // Save updated XML
                $dom = new DOMDocument('1.0');
                $dom->preserveWhiteSpace = false;
                $dom->formatOutput = true;
                $dom->loadXML($xml->asXML());
                $dom->save($xml_file);
            }
            break;
        }
    }
}

header("Location: admin_dashboard.php?tab=orders");
exit();
?>