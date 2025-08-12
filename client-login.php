<?php session_start() ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Auction Login</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
    font-family: Arial, sans-serif;
    margin: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    background-image:url("https://t4.ftcdn.net/jpg/05/83/46/91/240_F_583469172_HRrqEhgeMREyCkUfu4TGBdBlIdiYzkFw.jpg");
    background-size:cover; 
    background-position: center;
}

.container {
    background:lightgrey; ;
    padding: 20px;
    border-radius: 5px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}

form {
    display: flex;
    flex-direction: column;
}

label {
    margin-bottom: 8px;
}

input {
    padding: 8px;
    margin-bottom: 16px;
}

button {
    background-color: #333;
    color: #fff;
    padding: 10px;
    border: none;
    cursor: pointer;
    border-radius: 3px;
}

button:hover {
    background-color: #444;
}

.register {
    margin-top: 20px;
    text-align: center;
}

.register a {
    color: #3498db;
    text-decoration: none;
}

.register a:hover {
    text-decoration: underline;
}

    </style>
</head>
<body>
    <div class="container">
        <form action="" method="post">
            <h2>Login</h2>
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required>
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>
            <button name="submit" type="submit">Login</button>
        </form>

        <div class="register">
            <p>Don't have an account? <a href="client-register.php">Register now</a></p>
        </div>
    </div>
</body>
</html>
<?php
include 'connection.php';
if(isset($_POST['submit'])){
    $key=12345;
    $username = $_POST['username'];
    $_SESSION['user']=$username;
$password = openssl_encrypt($_POST['password'], 'AES-128-ECB', $key);

$sql = "SELECT * FROM client WHERE username='$username' AND password='$password'";
$result = $GLOBALS['con']->query($sql);

if ($result->num_rows > 0) {
    echo "<script>alert('login successfully')</script>";
    echo "<script>window.location.href='client-home.php'</script>";
} else {
    echo "<script>alert('Invalid username or password')</script>";
}

}
$GLOBALS['con']->close();
?>
