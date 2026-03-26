<?php
session_start();
if(!isset($_SESSION['student'])) { header("Location: index.php"); exit(); }

$user = $_SESSION['student'];
$cookie_name = "book_mark_" . $user;


if(isset($_GET['set_pg'])) {
    setcookie($cookie_name, $_GET['set_pg'], time() + (86400 * 30), "/");
    header("Location: reader.php");
    exit();
}


if(!isset($_COOKIE[$cookie_name])) {
    setcookie($cookie_name, "1", time() + (86400 * 30), "/");

    $current_pg = "1";
} else {
    $current_pg = $_COOKIE[$cookie_name];
}

$book_content = [
    "1" => "In my younger and more vulnerable years my father gave me some advice...",
    "2" => "Whenever you feel like criticizing any one, just remember their advantages.",
    "3" => "He didn't say any more, but we've always been unusually communicative."
];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Reading Room</title>
    <style>
        body { font-family: serif; line-height: 1.8; padding: 50px; background: #fff; max-width: 500px; margin: auto; border: 1px solid #ddd; }
        .status { font-family: sans-serif; font-size: 0.8em; color: gray; border-bottom: 1px solid #eee; padding-bottom: 5px; margin-bottom: 20px;}
        .nav { font-family: sans-serif; margin-top: 30px; display: flex; justify-content: space-between; }
        .nav a { background: #2c3e50; color: white; padding: 8px 15px; text-decoration: none; border-radius: 3px; font-size: 0.8em; }
    </style>
</head>
<body>
    <div class="status">Reader: <?php echo $user; ?> | <a href="dashboard.php" style="color:#2c3e50">Back to Dashboard</a></div>
    
    <h3>Page <?php echo $current_pg; ?></h3>
    <p><?php echo $book_content[$current_pg]; ?></p>

    <div class="nav">
        <?php if($current_pg > 1): ?>
            <a href="?set_pg=<?php echo $current_pg - 1; ?>">⬅ Previous</a>
        <?php else: ?> <span></span> <?php endif; ?>

        <?php if($current_pg < 3): ?>
            <a href="?set_pg=<?php echo $current_pg + 1; ?>">Next ➡</a>
        <?php endif; ?>
    </div>
</body>
</html>