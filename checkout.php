<?php

include "includes/db.php";
include "includes/header.php";
include "includes/navigation.php";

require_once __DIR__ . '/admin/includes/ecommerce/Order.php';
require_once __DIR__ . '/admin/includes/ecommerce/OrderItem.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'vendor/autoload.php';

if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    die("The cart is empty");
}
if (!isset($_SESSION['user_id'])) {
    die("Missing customer ID. Please log in first.");
}

$user_id = $_SESSION['user_id'];
$cart = $_SESSION['cart'];

$query = "SELECT user_name, user_email FROM users WHERE user_id = {$user_id}";
$select_user = mysqli_query($connection, $query);
$user_data = mysqli_fetch_assoc($select_user);
$customer_name = $user_data['user_name'];
$customer_email = $user_data['user_email'];

$total_amount = 0;
foreach ($cart as $item) {
    $total_amount += ($item['price'] * $item['quantity']);
}

$order = new Order($connection);
$order->create($user_id, $total_amount);
$order_id = $order->getOrderId();

$order_items_html = ""; 

foreach ($cart as $item) {
    $orderItem = new OrderItem($connection);
    $orderItem->create(
        $order_id,
        $item['product_id'],
        $item['quantity'],
        $item['price']
    );

    $subtotal = $item['price'] * $item['quantity'];
    $order_items_html .= "
        <tr>
            <td style='padding: 8px; border: 1px solid #ddd;'>{$item['name']}</td>
            <td style='padding: 8px; border: 1px solid #ddd;'>{$item['quantity']}</td>
            <td style='padding: 8px; border: 1px solid #ddd;'>\${$item['price']}</td>
            <td style='padding: 8px; border: 1px solid #ddd;'>\${$subtotal}</td>
        </tr>";
}

$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host       = 'sandbox.smtp.mailtrap.io';
    $mail->SMTPAuth   = true;
    $mail->Port       = 2525;
    $mail->Username   = '6edb47054b3e47'; 
    $mail->Password   = 'c0c27f4e2fc04d';

    $mail->setFrom('no-reply@yourstore.com', 'PHP Store');
    $mail->addAddress($customer_email, $customer_name);

    $mail->isHTML(true);
    $mail->Subject = "Order Confirmation #{$order_id}";
    $mail->Body    = "
        <h2>Thank you, {$customer_name}!</h2>
        <p>Your order #{$order_id} has been placed.</p>
        <table style='width: 100%; border-collapse: collapse;'>
            <thead>
                <tr style='background: #eee;'>
                    <th>Product</th><th>Qty</th><th>Price</th><th>Subtotal</th>
                </tr>
            </thead>
            <tbody>{$order_items_html}</tbody>
        </table>
        <p><strong>Total: \${$total_amount}</strong></p>";

    $mail->send();
} catch (Exception $e) {
    error_log("Mailer Error: {$mail->ErrorInfo}");
}

unset($_SESSION['cart']);
?>

<div class="container text-center" style="margin-top: 50px;">
    <h1>Order Complete!</h1>
    <p>Check your Email inbox for the confirmation email.</p>
    <a href="index.php" class="btn btn-primary">Continue Shopping</a>
</div>