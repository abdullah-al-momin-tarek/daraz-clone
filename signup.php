<?php
include 'db.php';

if(isset($_POST['signup'])){
$name=$_POST['name'];
$email=$_POST['email'];
$pass=password_hash($_POST['password'],PASSWORD_DEFAULT);
$role=$_POST['role'];

$conn->query("INSERT INTO users(name,email,password,role)
VALUES('$name','$email','$pass','$role')");

header("Location: login.php");
}
?>

<link rel="stylesheet" href="style.css">

<div class="auth-box">
<h2>Sign Up</h2>

<form method="POST">
<input name="name" placeholder="Name">
<input name="email" placeholder="Email">
<input type="password" name="password" placeholder="Password">

<select name="role">
<option value="customer">Customer</option>
<option value="seller">Seller</option>
</select>

<button name="signup">Sign Up</button>
</form>
</div>