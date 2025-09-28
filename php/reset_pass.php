<?php
include('config.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Reset Password</title>
  <link rel="stylesheet" href="http://localhost/projetly/css/reset.css">
  <link rel="stylesheet" href="http://localhost/projetly/css/header.css">
  <!--Linkiing font awsome for icons-->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>
<body>
<?php
        include('header.php');
        ?>
    </header>
    <main>
        <!-- Cart summary popup -->
        <?php
        include('cart.php');
        ?>
  <div class="reset-container">
    <h2>Reset Your Password</h2>

<?php
if (isset($_GET['token'])) {
    $token = $_GET['token'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE reset_token = ? AND reset_expire > NOW()");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $new_password = password_hash($_POST["new_password"], PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE users SET password = ?, reset_token = NULL, reset_expire = NULL WHERE reset_token = ?");
            $stmt->bind_param("ss", $new_password, $token);
            $stmt->execute();

            echo "<div class='reset-success'>Password updated successfully. <a href='login_register.php'>Login now</a>.</div>";
            exit;
        }

        // Show password reset form
        echo '<form method="post">
                <input type="password" name="new_password" placeholder="Enter new password" required>
                <button type="submit">Reset Password</button>
              </form>';
    } else {
        echo "<div class='reset-error'>Invalid or expired token. Please request a new reset link.</div>";
    }

    $stmt->close();
    $conn->close();
} else {
    echo "<div class='reset-error'>No token provided.</div>";
}
?>

  </div>
</body>
</html>
