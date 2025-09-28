<?php
include 'config.php';

$username = $_POST['username'];
$email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

// Check if email or username exists
$check = $conn->prepare("SELECT * FROM users WHERE email = ? OR username = ?");
$check->bind_param("ss", $email, $username);
$check->execute();
$result = $check->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    if ($row['email'] == $email) {
        echo "<script>alert('Email already exists!'); window.location.href='login_register.php';</script>";
    } else {
        echo "<script>alert('Username already exists!'); window.location.href='login_register.php';</script>";
    }
} else {
    $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $email, $password);
    if ($stmt->execute()) {
        echo "<script>alert('Registration successful!'); window.location.href='login_register.php';</script>";
    } else {
        echo "<script>alert('Error during registration.'); window.location.href='login_register.php';</script>";
    }
}

$conn->close();
?>
