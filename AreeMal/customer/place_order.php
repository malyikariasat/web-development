<?php
session_start();
include("../config/db.php");

// 1. Check if cart is empty
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    echo "Your cart is empty!";
    exit;
}

// 2. Order Type (Default: Online)
$order_type = 'Online';

// 3. Capture customer details from checkout form
$customer_name = mysqli_real_escape_string($conn, $_POST['name']);
$customer_phone = mysqli_real_escape_string($conn, $_POST['phone']);
$customer_email = mysqli_real_escape_string($conn, $_POST['email']);
$customer_address = mysqli_real_escape_string($conn, $_POST['address']);

// 4. Insert customer into customers table
mysqli_query($conn, "
    INSERT INTO customers (name, phone, email, address)
    VALUES ('$customer_name', '$customer_phone', '$customer_email', '$customer_address')
");
$customer_id = mysqli_insert_id($conn);

// 5. Insert order into orders table
mysqli_query($conn, "
    INSERT INTO orders (payment_method, user_id)
    VALUES ('$order_type', $customer_id)
");
$order_id = mysqli_insert_id($conn);

// 6. Insert order items and calculate total
$total = 0;
foreach($_SESSION['cart'] as $menu_id => $qty) {

    $item_res = mysqli_query($conn, "SELECT * FROM menu WHERE id=$menu_id");
    $item = mysqli_fetch_assoc($item_res);

    if (!$item) continue; 

    $price = $item['price'];
    $subtotal = $price * $qty;
    $total += $subtotal;

    mysqli_query($conn, "
        INSERT INTO order_items (order_id, menu_id, quantity, price)
        VALUES ($order_id, $menu_id, $qty, $price)
    ");
}

// 7. Update total in orders table
mysqli_query($conn, "UPDATE orders SET total_amount=$total WHERE id=$order_id");

// 8. Clear cart
unset($_SESSION['cart']);

// 9. Redirect to payment page
header("Location: payment.php?order_id=$order_id");
exit;
?>