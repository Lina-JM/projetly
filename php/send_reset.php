<?php
include('config.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Send Reset Link</title>
  <link rel="stylesheet" href="http://localhost/projetly/css/reset.css">
  <link rel="stylesheet" href="http://localhost/projetly/css/header.css">
    <!--Linkiing font awsome for icons-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>
<body>
<header>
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
    <h2>Send Reset Link</h2>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $token = bin2hex(random_bytes(16));
        $expire = date("Y-m-d H:i:s", strtotime("+1 hour"));

        $stmt = $conn->prepare("UPDATE users SET reset_token = ?, reset_expire = ? WHERE email = ?");
        $stmt->bind_param("sss", $token, $expire, $email);
        $stmt->execute();

        $reset_link = "http://localhost/projetly/php/reset_pass.php?token=$token";

        echo "<div class='reset-success'>
                Reset link generated successfully!<br>
                <a href='$reset_link'>$reset_link</a><br>
                <small>This link will expire in 1 hour.</small>
              </div>";
    } else {
        echo "<div class='reset-error'>Email not found. Please try again.</div>";
    }

    $stmt->close();
    $conn->close();
}
?>

    <a href="forgot_pass.php" style="display:block; text-align:center; margin-top:15px;">Go back</a>
  </div>
  </main>
</body>
</html>
