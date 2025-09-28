<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$isLoggedIn = isset($_SESSION['username']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="http://localhost/projetly/css/cart.css">
    <title></title>
</head>
<body>
<main>
<!-- Cart summary popup -->
<!-- FIRST POPUP: Cart Summary -->
<!-- Blur Background Overlay -->
<div id="overlay" class="overlay"></div>

<!-- FIRST POPUP: Cart Summary -->
<div id="popup-cart" class="popup">
  <div class="popup-content">
    <span class="close" onclick="closeCart()">&times;</span>
    <h2>Your Cart</h2>
    <ul id="cart-items"></ul>
    <p>Total: <span id="cart-total">0€</span></p>
    <button id="checkoutButton">Confirm Order</button>
  </div>
</div>

<!-- SECOND POPUP: Checkout Form -->
<div id="popup-checkout" class="popup">
  <div class="popup-content delivery-popup">
    <span class="close" onclick="closeCheckout()">&times;</span>
    <h3>Delivery Information</h3>
    <form action="save_order.php" method="post" id="checkoutForm">
    <input type="hidden" name="user_id" value="<?php echo isset($_SESSION['user_id']) ? $_SESSION['user_id'] : ''; ?>">
    
    <label>Full Address:</label>
    <input type="text" name="full_address" required>

    <label>Postal Code:</label>
    <input type="number" name="postal_code" required>

    <label>City:</label>
    <input type="text" name="city" required>

    <div class="payment-methods">
      <label>Payment Method:</label><br>
      <label> 
        <input type="radio" name="payment_method" value="credit_card" onclick="toggleCardInput()"> Credit Card
      </label>
      <label>
        <input type="radio" name="payment_method" value="cash" onclick="toggleCardInput()"> Cash
      </label>
    </div>

    <!-- Hidden by default -->
    <div id="credit-card-info" style="display: none;">
    <label>Card Number:</label>
    <input type="text" name="card_number" pattern="\d{16}" maxlength="16" placeholder="1234 5678 9012 3456" required>
    </div>

    <div id="cart-data-fields"></div> <!-- products will be dynamically inserted here by JS -->

    <button type="submit">Confirm Purchase</button>
</form>
  </div>
</div>


<!-- Cart count indicator -->
<span id="cart-count" style="display: none;">0</span>
</main>
<script>
    const isLoggedIn = <?= $isLoggedIn ? 'true' : 'false' ?>;
</script>
<script src="http://localhost/projetly/js/index.js"></script>
<script src="http://localhost/projetly/js/cart.js"></script>
<script src="http://localhost/projetly/js/popup.js"></script>

</body>
</html>
