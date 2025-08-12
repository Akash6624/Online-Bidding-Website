<?php session_start() ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Staff Form</title>
    <style>


.container {
    background-color: #fff;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    width: 50%;
    height: 20%;
}

h2 {
    text-align: center;
    color: #333;
}

form {
  
}
.div{
    display: flex;
    flex-direction:column;
}

label {
    margin-top: 10px;
}

input {
    padding: 8px;
    margin-bottom: 15px;
}

.add {
    background-color: #333;
    color: white;
    cursor: pointer;
    border: none;
    border: 5px;
}

.add:hover {
    background-color: #444;
}
.whole{
    width: 100%;
    display: flex;
    justify-content: center;
}
.logout{
}
    </style>
</head>
<body>
   <div class="whole">
   <div class="container">
        <h2>Staff Form</h2>
        <form action="Add-staff.php" method="post">
           <div class="div">
           <label for="name">Name:</label>
            <input type="text" id="name" name="name" required>

            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>

            <label for="position">Position:</label>
            <input type="text" id="position" name="position" required>

            <input name="submit" class="add" type="submit" value="Submit">
           </div>
        </form>
    </div>
   </div>
</body>
</html>
<?php

include 'connection.php';
// Process form data
if (isset($_POST['submit'])) {
    $_SESSION['add-staff']=2;
    $key=12345;
    $name = $_POST["name"];
    $username = $_POST["username"];
    $password = openssl_encrypt($_POST['password'], 'AES-128-ECB', $key);
    $email = $_POST["email"];
    $position = $_POST["position"];

    // Insert data into the staff table
    $sql = "INSERT INTO staff (name,email,position,Username, Password) VALUES ('$name', '$email', '$position','$username', '$password')";

    if ($GLOBALS['con']->query($sql) === TRUE) {
        echo "<script>alert('Add Staff Successfully')</script>";
        echo '<script>';
        echo 'window.location.href = "Admin-Dashboard.php";';
        echo '</script>';
    } else {
        echo "Error: " . $sql . "<br>" . $GLOBALS['con']->error;
    }
}

$GLOBALS['con']->close();
?>
