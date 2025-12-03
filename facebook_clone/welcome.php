<?php
session_start();
if(!isset($_SESSION['user'])){
    header('Location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Welcome</title>
</head>
<body>
    <h2>Welcome, <?php echo $SESSION['user']; ?>!</h2>
    <a href="logout.php">Logout</a>
</body>
</html>