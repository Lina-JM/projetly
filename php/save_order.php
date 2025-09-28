<?php
session_start();
require_once 'database.php';

// ✅ Get the DB connection via singleton
$conn = Database::getInstance()->getConnection();

// ✅ Check user authentication
if (!isset($_SESSION['user_id'])) {
    if (isset($_POST['user_id'])) {
        $_SESSION['user_id'] = (int) $_POST['user_id'];
    } else {
        die("User not logged in.");
    }
}
$user_id = $_SESSION['user_id'];

// ✅ Check required POST fields
if (
    !isset($_POST['product_name'], $_POST['quantity'], $_POST['price']) ||
    !isset($_POST['full_address'], $_POST['postal_code'], $_POST['city'], $_POST['payment_method'])
) {
    die("Missing form data.");
}

// 🛒 Build order details
$products = [];
$total = 0;

for ($i = 0; $i < count($_POST['product_name']); $i++) {
    $name = htmlspecialchars(trim($_POST['product_name'][$i]));
    $quantity = (int) $_POST['quantity'][$i];
    $price = (float) $_POST['price'][$i];

    if ($quantity > 0) {
        $products[] = "$name x$quantity";
        $total += $price * $quantity;
    }
}
$products_text = implode(", ", $products);

// 🏡 Sanitize delivery details
$address = htmlspecialchars(trim($_POST['full_address']));
$postal_code = htmlspecialchars(trim($_POST['postal_code']));
$city = htmlspecialchars(trim($_POST['city']));
$payment_method = htmlspecialchars(trim($_POST['payment_method']));

// 💾 Save order
$stmt = $conn->prepare("
    INSERT INTO orders (user_id, products, address, postal_code, city, payment_method, total, order_date)
    VALUES (?, ?, ?, ?, ?, ?, ?, NOW())
");

if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

$stmt->bind_param(
    "isssssd",
    $user_id,
    $products_text,
    $address,
    $postal_code,
    $city,
    $payment_method,
    $total
);

if ($stmt->execute()) {
    header("Location: menu.php?order=success");
    exit;
} else {
    die("Error saving order: " . $stmt->error);
}
?>
