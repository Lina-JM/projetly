<?php
if (isset($_GET['order']) && $_GET['order'] === 'success') {
    echo "<script>document.addEventListener('DOMContentLoaded', function() {
        showOrderSuccessPopup();
    });</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="http://localhost/projetly/fontawesome-free-6.7.2-web">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="http://localhost/projetly/css/menu.css">
    <link rel="stylesheet" href="http://localhost/projetly/css/contact.css">
    <link rel="stylesheet" href="http://localhost/projetly/css/footer.css">
    <!-- Swiper CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css"/>
    <title>Menu</title>
</head>
<body>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  <header>
      <?php
        include('header.php');
      ?>
  </header>
  <main>
      <?php
          include('cart.php');
      ?>
    <!--//Crousel-->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <div id="carouselExampleAutoplaying" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">
          <div class="carousel-item active">
            <img src="http://localhost/projetly/photo/new.jpg" class="d-block w-100" alt="coffee">
          </div>
          <div class="carousel-item">
            <img src="http://localhost/projetly/photo/olla.jpg" class="d-block w-100" alt="Tiramisuu">
          </div>
          <div class="carousel-item">
            <img src="http://localhost/projetly/photo/bluee.jpg" class="d-block w-100" alt="our coffee">
          </div>
          <div class="carousel-item">
            <img src="http://localhost/projetly/photo/yep.jpg" class="d-block w-100" alt="Tiramisu">
          </div>
          <div class="carousel-item">
            <img src="http://localhost/projetly/photo/cakeee.jpg" class="d-block w-100" alt="coffe">
          </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="prev">
          <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="next">
          <span class="carousel-control-next-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Next</span>
        </button>
    </div>
    <!--//Drinks-->
    <section class="boissons">
      <h2 class="titlee" id=menu-title >OUR DRINKS</h2>
      <div class="categories">
        <div class="expresso">
          <div class="category active">
            <a href="#expresso_section" >
              <img src="http://localhost/projetly/photo/expresso.png" alt="Espressos">
              <p>Espressos</p>
              <span class="underline"></span>
            </a>
          </div>
        </div>
        <div class="category">
          <a href="#classiques">
            <img src="http://localhost/projetly/photo/iced_coffee.png" alt="Classiques">
            <p>Classics</p>
          </a>
        </div>
        <div class="category">
          <a href="#specialites">
            <img src="http://localhost/projetly/photo/special.png" alt="Spécialités">
            <p>Speciality</p>
          </a>
        </div>
        <div class="category">
          <a href="#fruites">
            <img src="http://localhost/projetly/photo/matcha.jpg" alt="Fruités">
            <p>Fruity</p>
          </a>
        </div>
      </div>
      <div class="info-box">
        <span class="leaf">🌱</span>
        <p>For your information, a plant-based alternative is available for all milk-based drinks.</p>
      </div>
    </section>
    <!--//Espresso-->
    <section  id="expresso_section"  class="menu">
      <h2 class="titlee">OUR ESPRESSOS</h2>
      <div class="grid-container">
        <div class="item">
          <div class="image-container"><a href="espresso.php">
            <img src="http://localhost/projetly/photo/expresso.png" alt="Espresso">
            <div class="arrow">➜</div>
          </div>
          <p class="name">Esspressos</p>
          <p class="desc">Esspresso</p>
          <p class="price">1,50€</p></a>
          <button class="acheter"onclick="addToCart('Espresso', 1.5)">Add to cart</button>
        </div>
        <div class="item">
          <div class="image-container"><a href="doubleEs.php">
              <img src="http://localhost/projetly/photo/double_shot.png" alt="Double Espresso">
              <div class="arrow">➜</div>
          </div>
          <p class="name">Double Espresso </p>
          <p class="desc"> Double Espresso</p>
          <p class="price">3,50€</p></a>
          <button class="acheter"onclick="addToCart('Double Esspresso', 3.5)">Add to cart</button>
        </div>
        <div class="item">
          <div class="image-container">
            <img src="http://localhost/projetly/photo/iced_coffee.png" alt="Allongé">
              <div class="arrow">➜</div>
          </div>
          <p class="name">One shot</p>
          <p class="desc">One shot espresso</p>
          <p class="price">2,50€</p>
          <button class="acheter"onclick="addToCart('Allongé', 2.5)">Add to cart</button>
        </div>
        <div class="item">
          <div class="image-container">
            <img src="http://localhost/projetly/photo/allo.jpg" alt="Allongé">
            <div class="arrow">➜</div>
          </div>
          <p class="name">Americano</p>
          <p class="desc">Americano Coffe</p>
          <p class="price">4,50€</p>
          <button class="acheter"onclick="addToCart('Americain', 4.5)">Add to cart</button>
        </div>
      </div>
    </section>
    <section  id="classiques"  class="menu">
      <h2 class="titlee">Our Classics</h2>
      <div class="grid-container">
        <div class="item">
          <div class="image-container">
            <img src="http://localhost/projetly/photo/choco.png" alt="Chocolat">
            <div class="arrow">➜</div>
          </div>
          <p class="name">Chocolate</p>
          <p class="desc">Cocoa with milk and a hint of cream </p>
          <p class="price">3,50€</p>
          <button class="acheter"onclick="addToCart('Chocolat', 3.5)">Add to cart</button>
        </div>
      <div class="item">
        <div class="image-container">
          <img src="http://localhost/projetly/photo/iced_coffee.png" alt="Double Espresso">
          <div class="arrow">➜</div>
        </div>
        <p class="name">Café latte</p>
        <p class="desc">Espresso with milk and a hint of cream </p>
        <p class="price">4,50€</p>
        <button class="acheter"onclick="addToCart('Latté', 4.5)">Add to cart</button>
      </div>
      <div class="item">
        <div class="image-container">
          <img src="http://localhost/projetly/photo/cappuccino.png" alt="Cappucino">
          <div class="arrow">➜</div>
        </div>
        <p class="name">Cappucino</p>
        <p class="desc">Espresso with milk and a hint of cream </p>
        <p class="price">2,50€</p>
        <button class="acheter"onclick="addToCart('Cappucino', 2.5)">Add to cart</button>
      </div>
      <div class="item">
        <div class="image-container">
          <img src="http://localhost/projetly/photo/chay.jpg" alt="Tea">
          <div class="arrow">➜</div>
        </div>
        <p class="name">Tea</p>
        <p class="desc">Green tea that is made whith love</p>
        <p class="price">3,50€</p>
        <button class="acheter"onclick="addToCart('Thé', 3.5)">Add to cart</button>
      </div>
    </section>
    <section  id="specialites"  class="menu">
      <h2 class="titlee">Our Speciality</h2>
      <div class="carousell">
        <div class="carousel-trackk">
          <div class="carousel-itemm">
            <img src="http://localhost/projetly/photo/LATTE.jpg" alt="Base Latte Arôme Bueno">
            <div class="text">Base Latte<br>Arôme Bueno</div>
          </div>
          <div class="carousel-itemm">
            <img src="http://localhost/projetly/photo/cof.jpg" alt="Base Mocha Arôme Nutella">
            <div class="text">Base Mocha<br>Arôme Nutella</div>
          </div>
          <div class="carousel-itemm">
            <img src="http://localhost/projetly/photo/matcha.jpg" alt="Base Café Arôme Spéculoos">
            <div class="text">Base Café<br>Arôme Spéculoos</div>
          </div>
          <div class="carousel-itemm">
            <img src="http://localhost/projetly/photo/speci_shot.png" alt="Base Latte Arôme Caramel">
              <div class="text">Base Latte<br>Arôme Caramel</div>
          </div>
          <div class="carousel-itemm">
            <img src="http://localhost/projetly/photo/LATTE.jpg" alt="Base Latte Arôme Caramel">
            <div class="text">Base Latte<br>Arôme Caramel</div>
          </div>
            <div class="carousel-itemm">
            <img src="http://localhost/projetly/photo/g5.jpg" alt="Base Latte Arôme Caramel">
            <div class="text">Base Latte<br>Arôme Caramel</div>
          </div>
          <div class="carousel-itemm">
            <img src="http://localhost/projetly/photo/g4.jpg" alt="Base Latte Arôme Caramel">
            <div class="text">Base Latte<br>Arôme Caramel</div>
          </div>
          <div class="carousel-itemm">
            <img src="http://localhost/projetly/photo/iced_coffee.png" alt="Base Latte Arôme Caramel">
            <div class="text">Base Latte<br>Arôme Caramel</div>
          </div>
          <div class="carousel-itemm">
            <img src="http://localhost/projetly/photo/g2.jpg" alt="Base Latte Arôme Caramel">
            <div class="text">Base Latte<br>Arôme Caramel</div>
          </div>
          <div class="carousel-itemm">
            <img src="http://localhost/projetly/photo/oreo.jpg" alt="Base Latte Arôme Caramel">
            <div class="text">Base Latte<br>Arôme Caramel</div>
          </div>
          <div class="carousel-itemm">
            <img src="http://localhost/projetly/photo/g6.jpg" alt="Base Latte Arôme Caramel">
            <div class="text">Base Latte<br>Arôme Caramel</div>
          </div>
          <div class="carousel-itemm">
            <img src="http://localhost/projetly/photo/g3.jpg" alt="Base Latte Arôme Caramel">
            <div class="text">Base Latte<br>Arôme Caramel</div>
          </div>
        </div>
    <section  id="fruites"  class="menu">
      <h2 class="titlee">Our Fruity Selections</h2>
      <div class="grid-container">
      <div class="item">
      <div class="image-container">
        <img src="http://localhost/projetly/photo/matcha.jpg" alt="matcha">
        <div class="arrow">➜</div>
      </div>
        <p class="name">Matcha</p>
        <p class="desc">matcha</p>
        <p class="price">7,50€</p>
        <button class="acheter" onclick="addToCart('Matcha', 7.5)">Add to cart</button>
      </div>
      <div class="item">
        <div class="image-container">
          <img src="http://localhost/projetly/photo/mojito.jpg" alt="mojito">
          <div class="arrow">➜</div>
        </div>
        <p class="name">Mojito </p>
        <p class="desc">Mojitoo</p>
        <p class="price">5,50€</p>
        <button class="acheter" onclick="addToCart('Mojito', 5.5)">Add to cart</button>
      </div>
      <div class="item">
        <div class="image-container">
          <img src="http://localhost/projetly/photo/red.png" alt="Red">
          <div class="arrow">➜</div>
        </div>
        <p class="name">Red Mojito</p>
        <p class="desc">Red Mojito</p>
        <p class="price">5,50€</p>
        <button class="acheter" onclick="addToCart('Red Mojito', 5.5)">Add to cart</button>
      </div>
      <div class="item">
        <div class="image-container">
          <img src="http://localhost/projetly/photo/fruit.png" alt="Orange Juice">
          <div class="arrow">➜</div>
        </div>
        <p class="name">Orange Juice</p>
        <p class="desc">Orange Juice </p>
        <p class="price">4,50€</p>
        <button class="acheter" onclick="addToCart('Orange Juice ', 3.0)">Add to cart</button>
      </div>
    
    </section>
  </main>
<!--//Contact Section-->
  <?php
    include('contact.php')
  ?>
<!--//Footer Section-->
  <?php
    include('footer.php');
  ?>
<script src="http://localhost/projetly/js/cart.js"></script>
<script src="http://localhost/projetly/js/popup.js"></script>
<script src="http://localhost/projetly/js/index.js"></script>
</body>
</html>

