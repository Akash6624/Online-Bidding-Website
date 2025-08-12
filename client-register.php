<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Client Registration Form</title>
    <style>
        body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    height: 100vh;
    background-color: #f0f0f0;
}

.container {
    background-color: #fff;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 5px 10px rgba(0,0,0,0.15);
    width: 40%;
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
    border-radius: 4px;
    cursor: pointer;
}

button:hover {
    background-color: #444;
}

    </style>
</head>
<body>
    <div class="container">
        <form action="" method="post">
            <h2>Register as a Client</h2>
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required>
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>
            <label for="phone">Phone:</label>
            <input type="tel" id="phone" name="phone" required>
            <button name="submit" type="submit">Register</button>
        </form>
    </div>
</body>
</html>
<?php
include 'connection.php';
if(isset($_POST['submit'])){
    $key=12345;
$username = $_POST['username'];
$password = openssl_encrypt($_POST['password'], 'AES-128-ECB', $key);
$email = $_POST['email'];
$phone = $_POST['phone'];

$sql = "INSERT INTO client (username, password, email, phone) VALUES ('$username', '$password', '$email', '$phone')";

if ($GLOBALS['con']->query($sql) === TRUE) {
    echo "<script>alert('Register successfully')</script>";
    echo "<script>window.location.href='client-login.php'</script>";
} else {
    echo "Error: " . $sql . "<br>" . $GLOBALS['con']->error;
}
}
$GLOBALS['con']->close();
?>
