<!DOCTYPE html>
<!-- Created By CodingLab - www.codinglabweb.com -->
<html lang="en" dir="ltr">
  <head>
    <meta charset="UTF-8">
    <title> Responsive Registration Form | CodingLab </title>
    <link rel="stylesheet" href="style.css">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@200;300;400;500;600;700&display=swap');
*{
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: 'Poppins',sans-serif;
}
body{
  height: 100vh;
  display: flex;
  justify-content: center;
  align-items: center;
  padding: 10px;
  background:#f4f4f4;
}
.container{
  max-width: 700px;
  width: 100%;
  background-color: #fff;
  padding: 25px 30px;
  border-radius: 5px;
  box-shadow: 0 5px 10px rgba(0,0,0,0.15);
  scale: 0.8;
  
}
.container .title{
  font-size: 25px;
  font-weight: 500;
  position: relative;
}
.container .title::before{
  content: "";
  position: absolute;
  left: 0;
  bottom: 0;
  height: 3px;
  width: 30px;
  border-radius: 5px;
  background: linear-gradient(135deg, #71b7e6, #9b59b6);
}
.content form .user-details {
  display: flex;
  flex-wrap: wrap;
  justify-content: space-between;
  margin: 20px 0 12px 0;
}
.payment {
  display: flex;
  flex-wrap: wrap;
  justify-content: space-between;
  margin: 20px 0 12px 0;
}
form .user-details .input-box{
  margin-bottom: 15px;
  width: calc(100% / 2 - 20px);
}
.input-bo{
  margin-bottom: 15px;
  width: calc(100% / 2 - 20px);
  display: block;
  font-weight: 500;
  margin-bottom: 5px;
}

.input-bo input,select{
  height: 45px;
  width: 100%;
  outline: none;
  font-size: 16px;
  border-radius: 5px;
  padding-left: 15px;
  border: 1px solid #ccc;
  border-bottom-width: 2px;
  transition: all 0.3s ease;
}
select{
  width: 50%;
}
form .input-box span.details{
  display: block;
  font-weight: 500;
  margin-bottom: 5px;
}
.user-details .input-box input{
  height: 45px;
  width: 100%;
  outline: none;
  font-size: 16px;
  border-radius: 5px;
  padding-left: 15px;
  border: 1px solid #ccc;
  border-bottom-width: 2px;
  transition: all 0.3s ease;
}
.user-details .input-box input:focus,
.user-details .input-box input:valid{
  border-color: #9b59b6;
}
 form .gender-details .gender-title{
  font-size: 20px;
  font-weight: 500;
 }
 form .category{
   display: flex;
   width: 80%;
   margin: 14px 0 ;
   justify-content: space-between;
 }
 form .category label{
   display: flex;
   align-items: center;
   cursor: pointer;
 }
 form .category label .dot{
  height: 18px;
  width: 18px;
  border-radius: 50%;
  margin-right: 10px;
  background: #d9d9d9;
  border: 5px solid transparent;
  transition: all 0.3s ease;
}
 #dot-1:checked ~ .category label .one,
 #dot-2:checked ~ .category label .two,
 #dot-3:checked ~ .category label .three{
   background: #9b59b6;
   border-color: #d9d9d9;
 }
 form input[type="radio"]{
   display: none;
 }
 form .button{
   height: 45px;
   margin: 35px 0
 }
 form .button input{
   height: 100%;
   width: 100%;
   border-radius: 5px;
   border: none;
   color: #fff;
   font-size: 18px;
   font-weight: 500;
   letter-spacing: 1px;
   cursor: pointer;
   transition: all 0.3s ease;
   background:#333;
 }
 form .button input:hover{
  transform: scale(0.99);
  background: #444;
  }
 @media(max-width: 584px){
 .container{
  max-width: 100%;
}
form .user-details .input-box{
    margin-bottom: 15px;
    width: 100%;
  }
  form .category{
    width: 100%;
  }
  .content form .user-details{
    max-height: 300px;
    overflow-y: scroll;
  }
  .user-details::-webkit-scrollbar{
    width: 5px;
  }
  }
  @media(max-width: 459px){
  .container .content .category{
    flex-direction: column;
  }
}
     </style>
   </head>
<body>
  <div class="container">
    <div class="title">Registration</div>
    <div class="content">
      <form method="post">
        <div class="user-details">
          <div class="input-box">
            <span class="details">Full Name</span>
            <input name="fullname" type="text" placeholder="Enter your name" required>
          </div>
          <div class="input-box">
            <span class="details">Username</span>
            <input name="username" type="text" placeholder="Enter your username" required>
          </div>
          <div class="input-box">
            <span class="details">Email</span>
            <input name="email" type="text" placeholder="Enter your email" required>
          </div>
          <div class="input-box">
            <span class="details">Phone Number</span>
            <input name="phone" type="text" placeholder="Enter your number" required>
          </div>
          <div class="input-box">
            <span class="details">Password</span>
            <input name="password" type="password" placeholder="Enter your password" required>
          </div>
      
          
        </div>
        <h4 class='title'>Payment Details</h4>
      <div class="payment">
    <div class="input-bo">
            <span class="details">Payment Type</span>
            <select id="paymentType" name="type" >
                    <option value="creditCard">Credit Card</option>
                    <option value="debitCard">Debit Card</option>
                </select>
          </div>
      <div class="input-bo">
            <span class="details">Card Number</span>
            <input name="cno" type="text" id="cardNumber" placeholder="1234 5678 9012 3456" minlength="10" required>
          </div>
          <div class="input-bo">
            <span class="details">Expire Date</span>
            <input name="ex" type="text" id="expiryDate" placeholder="MM/YY" required>
          </div>
            <div class="input-bo">
            <span class="details">CCV number</span>
            <input name="ccv" type="text" id="cvv" placeholder="123" required>
          </div>
      </div>
        <div class="button">
          <input name="submit" type="submit" value="Register">
        </div>
      </form>
    </div>
  </div>

</body>
</html>
<?php
include 'connection.php';
if(isset($_POST['submit'])){
    $key=12345;
    $fullname=$_POST['fullname'];
    $username=$_POST['username'];
    $email=$_POST['email'];
    $phone=$_POST['phone'];
    $type=$_POST['type'];
    $ex=$_POST['ex'];
    $cno=$_POST['cno'];
    $ccv=$_POST['ccv'];
    $password=openssl_encrypt($_POST['password'], 'AES-128-ECB', $key);
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
      echo "WARNING:Invalid email format.Please enter your valid email address and do not forget this is the email is going to receive the order confirmation:";
  } else {
    $in="INSERT INTO `users`(`full_name`, `username`, `email`, `phone`, `password`, `type`, `c_num`, `ex`, `ccv`) VALUES ('$fullname','$username','$email','$phone','$password','$type','$cno','$ex','$ccv')";
    $query=mysqli_query($GLOBALS['con'],$in);
    if($query){
        echo "<script>alert('register successfully')</script>";
        echo "<script>window.location.href='user-login.php'</script>";
    }else{
        echo "<script>alert('enter the data properly')</script>";
    }
}
}
?>