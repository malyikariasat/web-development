<?php
session_start();

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$menu_id = $_POST['menu_id'];
$qty = $_POST['qty'];

// If item already in cart → increase quantity
if (isset($_SESSION['cart'][$menu_id])) {
    $_SESSION['cart'][$menu_id] += $qty;
} else {
    $_SESSION['cart'][$menu_id] = $qty;
}

// Redirect back to menu page
header("Location: menu.php");
exit;
