<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login and Register</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="http://localhost/projetly/css/login.css">
</head>    
<body>
    <header>
        <?php include('header.php'); ?>
    </header>
    <main>
        <?php include('cart.php'); ?>
        <div class="container">
            <!-- Login Form -->
            <div class="form-box login">
                <form id="loginForm" action="login.php" method="POST">
                    <h1>Login</h1>
                    <div class="input-box">
                        <input type="text" id="loginEmail" name="email" placeholder="Email" required>
                        <i class="fa-solid fa-user"></i>
                    </div>
                    <div class="input-box">
                        <input type="password" id="loginPassword" name="password" placeholder="Password" required>
                        <i class="fa-solid fa-lock"></i>
                    </div>
                    <div class="forgot-link">
                        <a href="forgot_pass.php">Forget Password ?</a>
                    </div>
                    <button type="submit" class="btn">Login</button>
                    <p>Or login with social platforms</p>
                    <div class="social-icons">
                        <a href="#"><i class="fa-brands fa-google"></i></a>
                        <a href="#"><i class="fa-brands fa-facebook"></i></a>
                        <a href="#"><i class="fa-brands fa-instagram"></i></a>
                        <a href="#"><i class="fa-brands fa-tiktok"></i></a>
                    </div>
                </form>
            </div>
            <!-- Registration Form -->
            <div class="form-box register">
                <form id="registerForm" action="register.php" method="POST">
                    <h1>Registration</h1>
                    <div class="input-box">
                        <input type="text" id="registerUsername" name="username" placeholder="Username" required>
                        <i class="fa-solid fa-user"></i>
                    </div>
                    <div class="input-box">
                        <input type="email" id="registerEmail" name="email" placeholder="Email" required>
                        <i class="fa-solid fa-envelope"></i>
                    </div>
                    <div class="input-box">
                        <input type="password" id="registerPassword" name="password" placeholder="Password" required>
                        <i class="fa-solid fa-lock"></i>
                    </div>
                    <button type="submit" class="btn">Register</button>
                    <p>Or register with social platforms</p>
                    <div class="social-icons">
                        <a href="#"><i class="fa-brands fa-google"></i></a>
                        <a href="#"><i class="fa-brands fa-facebook"></i></a>
                        <a href="#"><i class="fa-brands fa-instagram"></i></a>
                        <a href="#"><i class="fa-brands fa-tiktok"></i></a>
                    </div>
                </form>
            </div> 

            <div class="toggle-box">
                <div class="toggle-panel toggle-left">
                    <h1>Hello, Welcome !</h1>
                    <p>Don't have an account?</p>
                    <button class="btn register-btn">Register</button>
                </div>
                <div class="toggle-panel toggle-right">
                    <h1>Welcome Back!</h1>
                    <p>Already have an account</p>
                    <button class="btn login-btn">Login</button>
                </div>
            </div>
        </div>
    </main>
    <!--//footer Section-->    
    <?php 
        include('footer.php'); 
    ?>
    <script src="http://localhost/projetly/js/login_register.js"></script>
    <script src="http://localhost/projetly/js/index.js"></script>
    <script src="http://localhost/projetly/js/cart.js"></script>
</body>
</html>

