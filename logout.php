<?php
session_start();
session_unset();
session_destroy();
header('location:login.php');

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Logged Out</title>
<!-- Bootstrap CSS -->
<link href="bower_components/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Custom Styles -->
<style>
    body {
        background: linear-gradient(to right, #6a11cb, #2575fc);
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
    }
    .logout-box {
        text-align: center;
        background-color: #fff;
        padding: 40px 30px;
        border-radius: 15px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.2);
    }
    .logout-box h2 {
        color: #28a745;
        margin-bottom: 20px;
        font-weight: bold;
    }
    .logout-box p {
        font-size: 1.1em;
        margin-bottom: 30px;
    }
    .logout-box a {
        text-decoration: none;
        color: #fff;
        background-color: #28a745;
        padding: 12px 25px;
        border-radius: 8px;
        font-weight: 600;
        transition: 0.3s;
    }
    .logout-box a:hover {
        background-color: #218838;
    }
</style>
</head>
<body>

<div class="logout-box">
    <h2>Logged Out</h2>
    <p>You have successfully logged out of the system.</p>
    <a href="login.php">Go to Login</a>
</div>

</body>
</html>
