<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
<title>Daraz Clone</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<!-- NAVBAR -->
<div class="navbar">
    <div class="logo">Daraz</div>

    <input class="search" placeholder="Search in Daraz">

    <div>
        <?php if(isset($_SESSION['user'])) { ?>
            <span><?php echo $_SESSION['user']; ?></span>
            <a href="logout.php">Logout</a>
        <?php } else { ?>
            <span onclick="openLogin()">Login</span>
            <span onclick="openSignup()">Sign Up</span>
        <?php } ?>
    </div>
</div>

<!-- BANNER -->
<div class="banner">BIG SALE 🔥</div>

<!-- PRODUCTS -->
<div class="products">
    <div class="product">
        <img src="https://via.placeholder.com/200">
        <p>Watch</p>
        <button onclick="addToCart()">Add</button>
    </div>
</div>

<!-- LOGIN MODAL -->
<div id="loginModal" class="modal">
<div class="modal-box">
<span class="close" onclick="closeModal()">✖</span>

<h2>Login</h2>

<form method="POST" action="login.php">
<input name="email" placeholder="Please enter your Phone or Email">
<input type="password" name="password" placeholder="Please enter your password">
<button name="login">LOGIN</button>
</form>

<p>Don't have account? <span onclick="switchToSignup()">Sign up</span></p>

</div>
</div>

<!-- SIGNUP MODAL -->
<div id="signupModal" class="modal">
<div class="modal-box">

<span class="close" onclick="closeModal()">✖</span>

<h2>Sign up</h2>

<form method="POST" action="signup.php">
<input name="name" placeholder="Name">
<input name="email" placeholder="Phone or Email">
<input type="password" name="password" placeholder="Password">

<select name="role">
<option value="customer">Customer</option>
<option value="seller">Seller</option>
</select>

<button name="signup">Send code via SMS</button>
</form>

<p>Already have account? <span onclick="switchToLogin()">Log in</span></p>

</div>
</div>

<script src="script.js"></script>
</body>
</html>