<?php session_start();
$varifyName = null;
include 'connection.php';
if (isset($_SESSION['usernam'])) {
    $varifyName = $_SESSION['usernam'];
} ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <title>Report Form</title>
    <style>
        body {
            /* font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh; */
        }

        form {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 300px;
            margin-left: 500px;
        }

        label {
            display: block;
            margin-bottom: 8px;
        }

        input,
        textarea {
            width: 100%;
            padding: 8px;
            margin-bottom: 16px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        button {
            background-color: #333;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        button:hover {
            background-color: #444;
        }
        .head {
      display: flex;
      align-items: center;
      width: 100%;
      justify-content: space-between;
      background-color: #666;
      margin-bottom: 20px;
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

<body>
<div class="head">
   <div class="head2">
    <a href="./user-index.php">   <button class='back'><i class="fa-solid fa-arrow-left"></i></button></a>

   <h2>Send Report</h2>
   </div>
   </div>
    <?php

    include 'connection.php';
    $select = mysqli_query($GLOBALS['con'], "SELECT * FROM users  WHERE username='$varifyName'");
    while ($row = $select->fetch_assoc()) {
        ?>

        <form  method="post">
            <label for="name">Name:</label>
            <p>
                <?php echo $row['username'] ?>
            </p>

            <label for="email">Email:</label>
            <p>
                <?php echo $row['email'] ?>
            </p>

            <label for="subject">Subject:</label>
            <input type="text" id="subject" name="subject" required>

            <label for="message">Message:</label>
            <textarea id="message" name="message" rows="4" required></textarea>

            <button name="submit" type="submit">Submit</button>
        </form>
        <?php
    }
    ?>

</body>

</html>
<?php
if (isset($_POST['submit'])) {
    include 'connection.php';
    $selectt = mysqli_query($GLOBALS['con'], "SELECT * FROM users  WHERE username='$varifyName'");
    while ($roww = $selectt->fetch_assoc()) {
        $username = $roww['username'];
        $email = $roww['email'];
        $sub = $_POST['subject'];
        $msg = $_POST['message'];
    }

    $insert = mysqli_query($GLOBALS['con'], "INSERT INTO `queries`(`username`, `email`, `subject`, `msg`) VALUES ('$username','$email','$sub','$msg')");
    if ($insert) {
        echo "<script>alert('report send successfully')</script>";
    }
}
?>