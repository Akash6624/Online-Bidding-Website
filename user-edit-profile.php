<?php
session_start();
$verifyId = null;
if (isset($_SESSION['usernam'])) {
  $verifyId = $_SESSION['usernam'];
}
?>

<!DOCTYPE html>
<!-- Created By CodingLab - www.codinglabweb.com -->
<html lang="en" dir="ltr">

<head>
  <meta charset="UTF-8">
  <title> Responsive Registration Form | CodingLab </title>
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@200;300;400;500;600;700&display=swap');

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }

    body {
      height: 100vh;
      /* display: flex; */
      justify-content: center;
      align-items: center;
      padding: 10px;
      background: #f4f4f4;
      overflow-y: hidden;
    }

    .container {
      max-width: 700px;
      width: 100%;
      background-color: #fff;
      padding: 25px 30px;
      border-radius: 5px;
      box-shadow: 0 5px 10px rgba(0, 0, 0, 0.15);
      scale: 0.8;
      margin-left: 330px;
      margin-top: -70px;

    }

    .container .title {
      font-size: 25px;
      font-weight: 500;
      position: relative;
    }

    .container .title::before {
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

    form .user-details .input-box {
      margin-bottom: 15px;
      width: calc(100% / 2 - 20px);
    }

    .input-bo {
      margin-bottom: 15px;
      width: calc(100% / 2 - 20px);
      display: block;
      font-weight: 500;
      margin-bottom: 5px;
    }

    .input-bo input,
    select {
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

    select {
      width: 50%;
    }

    form .input-box span.details {
      display: block;
      font-weight: 500;
      margin-bottom: 5px;
    }

    .user-details .input-box input {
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
    .user-details .input-box input:valid {
      border-color: #9b59b6;
    }

    form .gender-details .gender-title {
      font-size: 20px;
      font-weight: 500;
    }

    form .category {
      display: flex;
      width: 80%;
      margin: 14px 0;
      justify-content: space-between;
    }

    form .category label {
      display: flex;
      align-items: center;
      cursor: pointer;
    }

    form .category label .dot {
      height: 18px;
      width: 18px;
      border-radius: 50%;
      margin-right: 10px;
      background: #d9d9d9;
      border: 5px solid transparent;
      transition: all 0.3s ease;
    }

    #dot-1:checked~.category label .one,
    #dot-2:checked~.category label .two,
    #dot-3:checked~.category label .three {
      background: #9b59b6;
      border-color: #d9d9d9;
    }

    form input[type="radio"] {
      display: none;
    }

    form .button {
      height: 45px;
      margin: 35px 0
    }

    form .button input {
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
      background: #333;
    }

    form .button input:hover {
      transform: scale(0.99);
      background: #444;
    }

    @media(max-width: 584px) {
      .container {
        max-width: 100%;
      }

      form .user-details .input-box {
        margin-bottom: 15px;
        width: 100%;
      }

      form .category {
        width: 100%;
      }

      .content form .user-details {
        max-height: 300px;
        overflow-y: scroll;
      }

      .user-details::-webkit-scrollbar {
        width: 5px;
      }
    }

    @media(max-width: 459px) {
      .container .content .category {
        flex-direction: column;
      }
    }

    .head {
      display: flex;
      align-items: center;
      width: 100%;
      justify-content: space-between;
      background-color: #666;
      margin-bottom: 20px;
      height: 65px
    }

    .head2 {
      display: flex;
      align-items: center;
      width: 55%;
      justify-content: space-between;
      color: white;
    }

    .back {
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

$select = mysqli_query($GLOBALS['con'], "SELECT * FROM users WHERE username='$verifyId'");
while ($row = $select->fetch_assoc()) {
  $key = 12345;
  $edpassword = openssl_decrypt($row['password'], 'AES-128-ECB', $key);
  $edfullname = $row['full_name'];
  $edusername = $row['username'];
  $edemail = $row['email'];
  $edphone = $row['phone'];
  $edc_num = $row['c_num'];
  $edex = $row['ex'];
  $edccv = $row['ccv'];

}
?>

<body>
  <div class="head">
    <div class="head2">
      <a href="./user-index.php"> <button class='back'><i class="fa-solid fa-arrow-left"></i></button></a>

      <h2>Edit Profile</h2>
    </div>
  </div>
  <div class="container">
    <div class="content">
      <form method="post">
        <div class="user-details">
          <div class="input-box">
            <span class="details">Full Name</span>
            <p>
              <?php echo $edfullname ?>
            </p>
          </div>
          <div class="input-box">
            <span class="details">Username</span>
            <input value="<?php echo $edusername ?>" name="username" type="text" placeholder="Enter your username"
              required>
          </div>
          <div class="input-box">
            <span class="details">Email</span>
            <input value="<?php echo $edemail ?>" name="email" type="text" placeholder="Enter your email" required>
          </div>
          <div class="input-box">
            <span class="details">Phone Number</span>
            <input value="<?php echo $edphone ?>" name="phone" type="text" placeholder="Enter your number" required>
          </div>
          <div class="input-box">
            <span class="details">Password</span>
            <input value="<?php echo $edpassword ?>" name="password" type="text" placeholder="Enter your password"
              required>
          </div>


        </div>
        <h4 class='title'>Payment Details</h4>
        <div class="payment">
          <div class="input-bo">
            <span class="details">Payment Type</span>
            <select id="paymentType" name="type">
              <option value="creditCard">Credit Card</option>
              <option value="debitCard">Debit Card</option>
            </select>
          </div>
          <div class="input-bo">
            <span class="details">Card Number</span>
            <input value="<?php echo $edc_num ?>" name="cno" type="text" id="cardNumber"
              placeholder="1234 5678 9012 3456" minlength="10" required>
          </div>
          <div class="input-bo">
            <span class="details">Expire Date</span>
            <input value="<?php echo $edex ?>" name="ex" type="text" id="expiryDate" placeholder="MM/YY" required>
          </div>
          <div class="input-bo">
            <span class="details">CCV number</span>
            <input value="<?php echo $edccv ?>" name="ccv" type="text" id="cvv" placeholder="123" required>
          </div>
        </div>
        <div class="button">
          <input name="submit" type="submit" value="Update">
        </div>
      </form>
    </div>
  </div>

</body>

</html>
<?php
include 'connection.php';
if (isset($_POST['submit'])) {
  $key = 12345;
  $username = $_POST['username'];
  $email = $_POST['email'];
  $phone = $_POST['phone'];
  $type = $_POST['type'];
  $ex = $_POST['ex'];
  $cno = $_POST['cno'];
  $ccv = $_POST['ccv'];
  $password = openssl_encrypt($_POST['password'], 'AES-128-ECB', $key);

  $in = "UPDATE `users` SET `username`='$username',`email`='$email',`phone`='$phone',`password`='$password',`type`='$type',`c_num`='$cno',`ex`='$ex',`ccv`='$ccv' WHERE username='$verifyId'";
  $query = mysqli_query($GLOBALS['con'], $in);
  if ($query) {
    echo "<script>alert('update successfully')</script>";
    echo "<script>window.location.href='user-index.php'</script>";
  } else {
    echo "<script>alert('enter the data properly')</script>";
  }
}
?>