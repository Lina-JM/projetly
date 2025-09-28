<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Espresso</title>
  <link rel="stylesheet" href="http://localhost/projetly/css/espresso.css">
  <link rel="stylesheet" href="http://localhost/projetly/css/contact.css">
  <link rel="stylesheet" href="http://localhost/projetly/css/footer.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>
<body>
<header>
    <?php
        include('header.php');
    ?>        
</header>
    <main>
  <section class="divider">
  <div class="divider-box">
  <h1>Double ESPRESSO</h1>
  <h2>Did you know that coffee was the second favorite drink in France? And the third most consumed drink in the world?</h2>
  </div>
  </section>
  <div class="container">
      <div class="image-section">
          <img src="http://localhost/projetly/photo/double_shot.png" alt="Double Espresso" >
      </div>
      <div class="text-section">
          <h3>OUR CAFFE</h3>
          <p>At Coffe&GO, the coffee in our grinders is unique and personalized. It's a perfect balance between Arabica (70%) and Robusta (30%), 100% Mexican origin.</p>
          <p>From the tangy and fragrant taste of Arabica to the strength of Robusta, this coffee will seduce you with its intense flavor and perfect crema.</p>
          <p>We also offer “grands cru” coffees, 100% Arabica, so that coffee lovers can vary their pleasures by (re)discovering different origins.</p>
      </div>
  </div>
  <div class="sweet-wrapper">
  <div class="sweet">
    <h1>You can enjoy our coffe with these special treats</h1>
      <div class="item">
        <div class="image-container">
            <img src="http://localhost/projetly/photo/tir.png" alt="Allongé">
            <div class="arrow">➜</div>
        </div>
        <p class="name">Tiramisu</p>
        <p class="desc">Tiramisu</p>
        <p class="price">10,50€</p>
        <button class="acheter">Add to Cart</button>
    </div>
    <div class="item">
      <div class="image-container">
          <img src="http://localhost/projetly/photo/outb.png" alt="Allongé">
          <div class="arrow">➜</div>
      </div>
      <p class="name">C&G Speciality</p>
      <p class="desc">C&G Speciality</p>
      <p class="price">10,50€</p>
      <button class="acheter">Add to Cart</button>
  </div>
  </div>
</main>
<!--//Contact Section-->
    <?php
        include('contact.php')
    ?>
<!--//Footer Section-->
    <?php
      include('footer.php');
    ?> 
</body>
</html>