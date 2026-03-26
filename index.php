<?php
session_start();

if(isset($_POST['login'])) {
    $_SESSION['student'] = $_POST['username'];
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>E-Library Login</title>
    <style>
        body { font-family: sans-serif; background: #f4f4f4; text-align: center; padding-top: 80px; }
        .box { display: inline-block; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); width: 300px; text-align: left; }
        input, button { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 4px; }
        button { background: #2c3e50; color: white; cursor: pointer; font-weight: bold; border: none; }
    </style>
</head>
<body>
    <div class="box">
        <h2 style="text-align:center">E-Book Portal</h2>
        <form method="POST">
            <input type="text" name="username" placeholder="Enter Your Name" required>
            <button type="submit" name="login">Start Reading</button>
        </form>
    </div>
</body>
</html>