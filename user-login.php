<?php session_start() ?>

<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="UTF-8">
      <title>Login Form</title>
      <link rel="stylesheet" href="style.css">
      <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.6.3/css/all.css">
      <style>
        @import url('https://fonts.googleapis.com/css?family=Noto+Sans+TC&display=swap');
body{
 margin: 0;
 padding: 0;
 height: 100vh;
 overflow: hidden;
 font-family: 'Noto Sans TC', sans-serif;
 background-image:url("https://t3.ftcdn.net/jpg/04/94/12/28/240_F_494122817_WTkCh5YPQ2rGEGCAwgcQYS4ZAl0ELGGu.jpg");
 background-size:cover; 
 background-position: center;
}
.center{
 width: 430px;
 margin: 130px auto;
 position: relative;
}
.center .header{
 font-size: 28px;
 font-weight: bold;
 color: white;
 padding: 25px 0 30px 25px;
 background: #333;
 border-bottom: 1px solid #370e3f;
 border-radius: 5px 5px 0 0;
}
.center form{
 position: absolute;
 background: lightgrey;
 width: 100%;
 padding: 50px 10px 0 30px;
 box-sizing: border-box;
 border-radius: 0 0 5px 5px;
}
form input{
 height: 50px;
 width: 90%;
 padding: 0 10px;
 border-radius: 3px;
 border: 1px solid silver;
 font-size: 18px;
 outline: none;
}
form input[type="password"]{
 margin-top: 20px;
}
form i{
 position: absolute;
 font-size: 25px;
 color: grey;
 margin: 15px 0 0 -45px;
}
i.fa-lock{
 margin-top: 35px;
}
form input[type="submit"]{
 margin-top: 40px;
 margin-bottom: 40px;
 width: 96%;
 height: 45px;
 color: white;
 cursor: pointer;
 line-height: 45px;
 border-radius: 45px;
 border-radius: 5px;
 background: #333;
}
form input[type="submit"]:hover{
 background: #444;
 transition: .5s;
}
form a{
 text-decoration: none;
 font-size: 18px;
 color: #7f2092;
 padding: 0 0 0 20px;
}
      </style>
   </head>
   <body>
      <div class="center">
         <div class="header">
            Login Form
         </div>
         <form method="post">
            <input name="username" type="text" placeholder="Username">
            <i class="far fa-user"></i>
            <input name="password" id="pswrd" type="password" placeholder="Password">
            <i class="fas fa-lock" onclick="show()"></i>
            <input name="submit" type="submit" value="Sign in">
            <div>
            if you don't have any account<a href="./user-register.php   ">Register</a> &nbsp; Now!!
            </div>
         </form>
      </div>
      <script>
         function show(){
          var pswrd = document.getElementById('pswrd');
          var icon = document.querySelector('.fas');
          if (pswrd.type === "password") {
           pswrd.type = "text";
           pswrd.style.marginTop = "20px";
           icon.style.color = "#7f2092";
          }else{
           pswrd.type = "password";
           icon.style.color = "grey";
          }
         }
      </script>
   </body>
</html>
<?php
include 'connection.php';
if(isset($_POST['submit'])){
    $key=12345;
    $username = $_POST['username'];
    $_SESSION['usernam']=$username;
$password = openssl_encrypt($_POST['password'], 'AES-128-ECB', $key);

$sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
$result =mysqli_query($GLOBALS['con'],$sql);

if ($result->num_rows > 0) {
    echo "<script>alert('login successfully')</script>";
    echo "<script>window.location.href='user-index.php'</script>";
} else {
    echo "<script>alert('Invalid username or password')</script>";
}

}
$GLOBALS['con']->close();
?>