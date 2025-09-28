<?php
session_start();
include 'config.php';

$email = $_POST['email'];
$password = $_POST['password'];

$stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo "<script>alert('Invalid account'); window.location.href='login_register.php';</script>";
} else {
    $row = $result->fetch_assoc();
    if (password_verify($password, $row['password'])) {
        // ✅ Set session
        $_SESSION['username'] = $row['username'];
        $_SESSION['user_id'] = $row['id']; 

        echo "<script>alert('Login successful'); window.location.href='index.php';</script>";
    } else {
        echo "<script>alert('Password invalid'); window.location.href='login_register.php';</script>";
    }
}

$conn->close();
?>
