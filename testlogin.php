<?php
session_start();
$error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if ($_POST['username'] === 'test' && $_POST['password'] === 'secret') {
        $_SESSION['username'] = $_POST['username'];
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Login failed";
    }
}
?>
<form method="POST" action="">
    <input name="username">
    <input name="password" type="password">
    <button type="submit">Login</button>
</form>
<span><?php echo $error; ?></span>