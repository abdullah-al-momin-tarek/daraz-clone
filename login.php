<?php
session_start();
ob_start();
include 'db.php';

if(isset($_POST['login'])){
    $email=$_POST['email'];
    $password=$_POST['password'];

    $res=$conn->query("SELECT * FROM users WHERE email='$email'");
    if($res->num_rows>0){
        $u=$res->fetch_assoc();
        if(password_verify($password,$u['password'])){
            $_SESSION['user']=$u['name'];
            header("Location: index.php");
            exit();
        } else $error="Wrong Password";
    } else $error="User not found";
}
?>

<link rel="stylesheet" href="style.css">

<div class="auth-box">
<h2>Login</h2>
<?php if(isset($error)) echo $error; ?>

<form method="POST">
<input name="email" placeholder="Email">
<input type="password" name="password" placeholder="Password">
<button name="login">Login</button>
</form>

<a href="signup.php">Create account</a>
</div>