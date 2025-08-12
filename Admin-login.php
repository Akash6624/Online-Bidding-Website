<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <link rel="stylesheet" href="../css/admin.css">
</head>

<body>

    <form id="login-form" action="" method="post">
        <h2>Admin Login</h2>
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="submit" name="wp-submit" id="wp-submit" value="Log In">
    </form>

</body>

</html>


<?php
include 'connection.php';

if (isset($_POST['wp-submit'])) {
    $key = 12345;
    $username = $_POST['username'];
   
    $password = $_POST['password'];
    $pass = "";
    $passwordhash = openssl_encrypt($password, 'AES-128-ECB', $key);
    $sql = "SELECT password FROM staff WHERE username ='$username'";
    $res = mysqli_query($GLOBALS['con'], $sql);
    while ($row = mysqli_fetch_assoc($res)) {
        $pass = $row['password'];
    }
    if ($pass == $passwordhash) {
        echo "<script>window.location.href='Admin-Dashboard.php'</script>";
    } else {
        echo "<script>alert('incorrect Email or Password')</script>";
    }
}

?>