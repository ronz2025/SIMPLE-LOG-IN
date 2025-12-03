<?php
include 'config.php';
$message = '';

if(isset($_POST['register'])){
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "INSERT INTO users (fullname, email, password) VALUES ('$fullname','$email','$password')";
    if ($conn->query($sql)){
        $message = "REGISTRATION SUCCESSFUL! <a href='index.php'>Login Here</a>";
    } else {
        $message = "ERROR: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register - Facebook Clone</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class = "container">
    <h2>CREATE ACCOUNT<h2>
    <form method="POST">
        <input type="text" name="fullname" placeholder="Full Name" required><br>
        <input type="email" name="email" placeholder="Email" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <button type="submit" name="register">Sign Up</button>
</form>
<p><?php echo $message; ?></p>
<p>Already Have An Acount? <a href="index.php">Login</a></p>
</div>
</body>
</html>
