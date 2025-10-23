<?php 
header('location:login.php');

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login Page</title>
<!-- Bootstrap CSS -->
<link href="bower_components/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Font Awesome -->
<link href="bower_components/font-awesome/css/font-awesome.min.css" rel="stylesheet">
<!-- Custom CSS -->
<style>
    body {
        background-color: #f0f2f5;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .login-container {
        background: #fff;
        padding: 40px;
        border-radius: 12px;
        box-shadow: 0 6px 20px rgba(0,0,0,0.1);
        width: 100%;
        max-width: 400px;
    }
    .login-container h2 {
        text-align: center;
        margin-bottom: 30px;
        color: #28a745;
        font-weight: 600;
    }
    .form-control {
        border-radius: 8px;
        margin-bottom: 20px;
    }
    .btn-login {
        width: 100%;
        background-color: #28a745;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        padding: 10px;
        transition: 0.3s;
    }
    .btn-login:hover {
        background-color: #218838;
    }
    .text-center a {
        color: #28a745;
        text-decoration: none;
    }
</style>
</head>
<body>
<div class="login-container">
    <h2>Login</h2>
    <form method="post" action="check-login.php">
        <input type="text" name="username" class="form-control" placeholder="Username" required>
        <input type="password" name="password" class="form-control" placeholder="Password" required>
        <button type="submit" class="btn btn-login">Login</button>
        <p class="text-center mt-3"><a href="#">Forgot Password?</a></p>
    </form>
</div>

<script src="bower_components/jquery/dist/jquery.min.js"></script>
<script src="bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login Page</title>
<!-- Bootstrap CSS -->
<link href="bower_components/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Font Awesome -->
<link href="bower_components/font-awesome/css/font-awesome.min.css" rel="stylesheet">
<!-- Custom CSS -->
<style>
    body {
        background-color: #f0f2f5;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .login-container {
        background: #fff;
        padding: 40px;
        border-radius: 12px;
        box-shadow: 0 6px 20px rgba(0,0,0,0.1);
        width: 100%;
        max-width: 400px;
    }
    .login-container h2 {
        text-align: center;
        margin-bottom: 30px;
        color: #28a745;
        font-weight: 600;
    }
    .form-control {
        border-radius: 8px;
        margin-bottom: 20px;
    }
    .btn-login {
        width: 100%;
        background-color: #28a745;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        padding: 10px;
        transition: 0.3s;
    }
    .btn-login:hover {
        background-color: #218838;
    }
    .text-center a {
        color: #28a745;
        text-decoration: none;
    }
</style>
</head>
<body>
<div class="login-container">
    <h2>Login</h2>
    <form method="post" action="check-login.php">
        <input type="text" name="username" class="form-control" placeholder="Username" required>
        <input type="password" name="password" class="form-control" placeholder="Password" required>
        <button type="submit" class="btn btn-login">Login</button>
        <p class="text-center mt-3"><a href="#">Forgot Password?</a></p>
    </form>
</div>

<script src="bower_components/jquery/dist/jquery.min.js"></script>
<script src="bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
</body>
</html>

