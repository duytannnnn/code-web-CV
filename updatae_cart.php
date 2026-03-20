<?php
session_start();

$id = $_POST['id'] ?? null;
$action = $_POST['action'] ?? null;

if ($id && isset($_SESSION['cart'][$id])) {
    if ($action === 'increase') {
        $_SESSION['cart'][$id]['quantity']++;
    }

    if ($action === 'decrease') {
        $_SESSION['cart'][$id]['quantity']--;
        if ($_SESSION['cart'][$id]['quantity'] < 1) {
            $_SESSION['cart'][$id]['quantity'] = 1;
        }
    }
}

header("Location: ../cart.php");
exit();
