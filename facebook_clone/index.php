<?php
include 'config.php';
session_start();
$message = '';

if (isset($_POST['login'])){
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($sql);
    if ($result->num_rows > 0){
        $row = $result->fetch_assoc();
        if(password_verify($password, $row['password'])){
            $_SESSION['user'] = $row['fullname'];
            header('Location: welcome.php');
            exit();
        } else {
            $message = "Incorrect Password!";
        }
    } else {
        $message = "Email Not Registered!";
    }
}
?>

<!DOCTYPE>
<html>
<head>
    <title>Login - Facebook Clone</title>
    <link rel="stylesheet" href="style.css">
</head>
</body>
<div class="container">
    <h2>Login</h2>
    <form method="POST">
        <input type="email" name="email" placeholder="Email" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <button type="submit" name="login">Login</button>
</form>
<p><?php echo $message; ?></p>
<p>Don't Have An Acount? <a href="register.php">Sign Up</a></p>
</div>
</body>
</html>

        