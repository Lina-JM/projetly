<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coffe&Go</title>
    <link rel="stylesheet" href="http://localhost/projetly/fontawesome-free-6.7.2-web">
    <link rel="stylesheet" href="http://localhost/projetly/css/index.css">
    <link rel="stylesheet" href="http://localhost/projetly/css/contact.css">
    <link rel="stylesheet" href="http://localhost/projetly/css/footer.css">
    <!--Linkiing font awsome for icons-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
     <!--//Linkiing swiper for css-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
    <!-- Include Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    
</head>
<body>
    <!--Header/Navbar-->
    <header>
    <?php
        include('header.php');
        ?>
    </header>
    <main>
    <?php
        include('cart.php');
        ?>
    </header>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
       <!-- //Home section-->
        <section class="home-section" id="home">
            <div class="section-content">
                <div class="home-details">
                    <h2 class="title">Coffe&Go</h2>
                    <h3 class="subtitle">The Art of Coffe </h3>
                    <p class="description">Coffe&Go is where aesthetic charm and rich flavor come together for the perfect coffee moment.</p>
                    <div class="buttons">
                        <a href="#" class="button order-now">Order Now</a>
                        <a href="index.php#contact" class="button contact-us">Contact Us</a>
                    </div>
                </div>
                <div class="home-image-wrapper">
                    <div class="coffee-board">
                        <img src="http://localhost/projetly/photo/a1.jpg" alt="Coffee 1" class="tile tile-large">
                        <img src="http://localhost/projetly/photo/a2.jpg" alt="Coffee 2" class="tile">
                        <img src="http://localhost/projetly/photo/a3.jpg" alt="Coffee 3" class="tile tile-tall">
                        <img src="http://localhost/projetly/photo/a4.jpg" alt="Coffee 4" class="tile">
                        <img src="http://localhost/projetly/photo/a5.jpg" alt="Coffee 5" class="tile tile-wide">
                        <img src="http://localhost/projetly/photo/a6.jpg" alt="Coffee 6" class="tile">
                        <img src="http://localhost/projetly/photo/a7.jpg" alt="Coffee 7" class="tile">
                    </div>
                </div>
            </div>
        </section>
         <!--//About us section-->
         <section class="about-section" id="about">
            <div class="section-content">
                <div class="about-image-wrapper">
                    <img src="http://localhost/projetly/photo/about2.jpg" alt="" class="about-image">
                </div>
                <div class="about-details">
                    <h2 class="section-title">About Us</h2>
                    <p class="text">Founded in 2025, C&G is the very first coffee shop with a drive way concept in Tunisia. 
                        Since then, we have worked tirelessly to offer our customers a unique experience, a distinctive style, 
                        and superior quality coffee. Today, our goal is to accelerate our growth and become the leading coffee 
                        shop chain in the country. At Coffe&Go, we are much more than just a coffee shop. 
                        As "The Coffee Specialist," we provide a diverse and unique range of sweet and savory products. 
                        Whether you are a  coffee lover or you have a sweet tooth, our diverse menu will satisfy all tastes.</p>
                        <div class="social-link-list">
                            <a href="#" class="social-link"><i class="fa-brands fa-bars fa-facebook"></i></a>
                            <a href="#" class="social-link"><i class="fa-brands fa-bars fa-instagram"></i></a>
                            <a href="#" class="social-link"><i class="fa-brands fa-bars fa-x-twitter"></i></a>

                        </div>
                </div>
            </div>
         </section>
         <!--//Testimonials section-->
         <section class="testimonials-sections" id="testimonials">
            <h2 class="section-title">Testimonials</h2>
            <div class="section-content">
                <div class="slider-container swiper">
                    <div class="slider-wrapper">
                        <ul class="testimonials-list swiper-wrapper">
                            <li class="testimonial swiper-slide">
                                <img src="http://localhost/projetly/photo/user1.jpg" alt="User" class="user-image">
                                <h3 class="name">Sarah James</h3>
                                <i class="feedback">"I just tried the brownies at Coffe&Go , and they are absolutely divine! I’ll definitely be coming back for more, and I highly recommend these to anyone with a sweet tooth!"</i>
                            </li>
                            <li class="testimonial swiper-slide">
                                <img src="http://localhost/projetly/photo/user2.jpg" alt="User" class="user-image">
                                <h3 class="name">Tom Cruise</h3>
                                <i class="feedback">"I can't stop raving about the coffee at Coffe&Go! I highly recommend it to anyone who appreciates a great cup of coffee!"</i>
                            </li>
                            <li class="testimonial swiper-slide">
                                <img src="http://localhost/projetly/photo/user3.jpg" alt="User" class="user-image">
                                <h3 class="name">Karen Gray</h3>
                                <i class="feedback">"I recently tried the Espresso at Coffe&Go, and I’m absolutely hooked! The baristas are so skilled, and the coffee is always brewed to perfection.I can't wait to come back and try more of their specialty drinks!"</i>
                            </li>
                            <li class="testimonial swiper-slide">
                                <img src="http://localhost/projetly/photo/user4.jpg" alt="User" class="user-image">
                                <h3 class="name">Andrew Lincoln</h3>
                                <i class="feedback">"I had the French toast at Coffe&Go today,I’ll definitely be coming back to enjoy this again!"</i>
                            </li>
                            <li class="testimonial swiper-slide">
                                <img src="http://localhost/projetly/photo/user5.jpg" alt="User" class="user-image">
                                <h3 class="name">Dakota Johnson</h3>
                                <i class="feedback">"The cheesecake at Coffe&Go is a slice of heaven! I can’t wait to come back for more!"</i>
                            </li>
                        </ul>

                        <div class="swiper-pagination"></div>
                        <div class="swiper-slide-button swiper-button-prev"></div>
                        <div class="swiper-slide-button swiper-button-next"></div>
                    </div>
                </div>
            </div>
         </section>
         <!--//Gallery Section-->
         <section class="gallery-section" id="gallery">
            <h2 class="section-title">Gallery</h2>
            <div class="section-content">
                <ul class="gallery-list">
                    <li class="gallery-item">
                        <img src="http://localhost/projetly/photo/g1.jpg" alt="Gallery" class="gallery-image">
                    </li>
                    <li class="gallery-item">
                        <img src="http://localhost/projetly/photo/g2.jpg" alt="Gallery" class="gallery-image">
                    </li>
                    <li class="gallery-item">
                        <img src="http://localhost/projetly/photo/g3.jpg" alt="Gallery" class="gallery-image">
                    </li>
                    <li class="gallery-item">
                        <img src="http://localhost/projetly/photo/g4.jpg" alt="Gallery" class="gallery-image">
                    </li>
                    <li class="gallery-item">
                        <img src="http://localhost/projetly/photo/g5.jpg" alt="Gallery" class="gallery-image">
                    </li>
                    <li class="gallery-item">
                        <img src="http://localhost/projetly/photo/g6.jpg" alt="Gallery" class="gallery-image">
                    </li>
                </ul>
            </div>
         </section>
         <!--//Contact Section-->

        <?php
        include('contact.php');
        ?>
         <!--//Footer Section-->
         <?php
         include('footer.php');
         ?>
    </main>
    <!--//Linking swiper script -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="http://localhost/projetly/js/index.js"></script>
  
</body>
</html>
