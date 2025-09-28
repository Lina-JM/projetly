<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="http://localhost/projetly/css/reset.css">
<link rel="stylesheet" href="http://localhost/projetly/css/header.css">
<link rel="stylesheet" href="http://localhost/projetly/css/contact.css">
<link rel="stylesheet" href="http://localhost/projetly/css/footer.css">
<!--Linkiing font awsome for icons-->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <title>Forgot Password</title>
</head>
<body>
    <!--Header/Navbar-->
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
    <h2>Forgot Password</h2>
    <form action="send_reset.php" method="post">
        <label>Email:</label>
        <input type="email" name="email" required>
        <button type="submit">Send reset link</button>
    </form>
</div>
</main> 
</body>
</html>
