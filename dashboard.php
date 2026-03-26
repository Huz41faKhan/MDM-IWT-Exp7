<?php
session_start();
if(!isset($_SESSION['student'])) { header("Location: index.php"); exit(); }

$user = $_SESSION['student'];
$cookie_name = "book_mark_" . $user;
$last_page = isset($_COOKIE[$cookie_name]) ? $_COOKIE[$cookie_name] : null;
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <style>
        body { font-family: sans-serif; background: #f4f4f4; text-align: center; padding-top: 80px; }
        .box { display: inline-block; background: white; padding: 30px; border-radius: 8px; width: 350px; text-align: left; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .btn { display: block; text-align: center; background: #2c3e50; color: white; padding: 10px; text-decoration: none; border-radius: 4px; margin-top: 20px; font-weight: bold; }
        .alert { background: #fff3cd; padding: 10px; font-size: 0.85em; border: 1px solid #ffeeba; margin-top: 10px; }
    </style>
</head>
<body>
    <div class="box">
        <h2>Welcome, <?php echo $user; ?>!</h2>
        <?php if($last_page): ?>
            <div class="alert">📚 <b>Resume:</b> You were last on <b>Page <?php echo $last_page; ?></b>.</div>
        <?php else: ?>
            <p style="color: #666; font-size: 0.85em;">You haven't started reading yet!</p>
        <?php endif; ?>
        
        <p>Current Book: <i>The Great Gatsby</i></p>
        <a href="reader.php" class="btn">Open E-Book</a>
        <br>
        <center><a href="logout.php" style="color:red; font-size:0.8em; text-decoration:none;">Logout</a></center>
    </div>
</body>
</html>