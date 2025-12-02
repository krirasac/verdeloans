<?php
session_start();
include 'config.php';
$error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if ($_POST['username'] === 'blueberry' && $_POST['password'] === '4Berries') {
        $_SESSION['username'] = $_POST['username'];
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Login failed";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WebDev</title>
    <!-- CSS -->
    <link rel="stylesheet" href="css/general.css"/>
    <link rel="stylesheet" href="css/index.css"/>
    <link rel="stylesheet" href="https://cdn-uicons.flaticon.com/uicons-solid-rounded/css/uicons-solid-rounded.css">

</head>
<body>
    <h1 id="slogan">Lend Light, Live Lightly.</h1>
    <div class="login">
        <img src="images/loan_company.png" alt="">
        <div class="client">
        <form id="loginForm" method="POST" action="">
            <div>
                <i class="fi fi-sr-user"></i>
                <input id="username" name="username" type="text" autocomplete="on" placeholder="Username">
            </div>
            <div>
                <i class="fi fi-sr-lock"></i>
                <input id="password" name="password" type="password" placeholder="Password">
            </div>
            <button id="loginBtn" type="submit">Login</button>
        </form>
        <div class="actions">
            <a href="#">Sign up</a>
            <a href="#">Recover Access</a>
        </div>
        </div>
    </div>
</body>
</html>