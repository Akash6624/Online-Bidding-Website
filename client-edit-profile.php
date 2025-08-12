<?php  session_start() ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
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
.head{
            display: flex;
            align-items: center;
            width: 100%;
            justify-content: space-between;
            background-color: #f4f4f4;
        }
        .head2{
            display: flex;
            align-items: center;
            width: 62%;
            justify-content: space-between;
        }
        .back{
            padding: 5px 10px;
            border-radius: 5px;
            border: none;
            background-color: #333;
            color: white;
            margin-left: 10px;
        }

    </style>
</head>
<?php
include 'connection.php';
$verify=$_SESSION['user'];
$select=mysqli_query($GLOBALS['con'],"SELECT * FROM client WHERE username='$verify'");
while ($row=$select->fetch_assoc()){
    $key=12345; 
    $td_username=$row['username'];
    $td_password=openssl_decrypt($row['password'], 'AES-128-ECB', $key);
    $td_email=$row['email'];
    $td_ph=$row['phone'];
      
}
?>
<body>

    <div class="container">
    <div class="head">
   <div class="head2">
    <a href="./client-home.php">   <button class='back'><i class="fa-solid fa-arrow-left"></i></button></a>

   <h2>Edit Profile</h2>
   </div>
   </div>
        <form action="" method="post">
            <label for="username">Username:</label>
            <input value="<?php echo $td_username ?>" type="text" id="username" name="username" required>
            <label  for="password">Password:</label>
            <input value="<?php echo $td_password ?>"  type="text" id="password" name="password" required>
            <label for="email">Email:</label>
            <input value="<?php echo $td_email ?>" type="email" id="email" name="email" required>
            <label for="phone">Phone:</label>
            <input value="<?php echo $td_ph ?>" type="tel" id="phone" name="phone" required>
            <button name="submit" type="submit">update</button>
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

$update = "UPDATE `client` SET `username`='$username',`password`='$password',`email`='$email',`phone`='$phone'";

if ($GLOBALS['con']->query($update) === TRUE) {
    echo "<script>alert('Update successfully')</script>";
    echo "<script>window.location.href='client-home.php'</script>";
} else {
    echo "Error: " . $sql . "<br>" . $GLOBALS['con']->error;
}
}
$GLOBALS['con']->close();
?>
