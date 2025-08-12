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
    <style>
        .card {
            width: 40%;
            display: flex;
            margin: 10px;
            border: 1px solid #ddd;
            border-radius: 8px;
            overflow: hidden;
            height: 300px;
            justify-content: space-between;
            align-items: center;
        }

        .card img {
            width: 60%;
            height: auto;
        }

        .name {
            font-weight: bold;
        }

        .price {
            color: green;
            font-weight: bold;
        }

        .flex {
            display: flex;
            justify-content: space-around;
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

   <h2>My Products</h2>
   </div>
   </div>
    <div class="flex">
        <?php

        $select = mysqli_query($GLOBALS['con'], "SELECT * FROM closed_bit WHERE buyer_name ='$varifyName'");
        while ($row = $select->fetch_assoc()) {

            ?>
            <div class="card">
                <img src="<?php echo $row['Img']; ?>" alt="Product Image">
                <div class="row">
                    <div class="name">
                        <p>Name :
                            <?php echo $row['Name']; ?>
                        </p>
                    </div>
                    <div class="category">
                        <p> Category :
                            <?php echo $row['Category']; ?>
                        </p>
                    </div>
                    <div class="seller">
                        <p> Seller Name :
                            <?php echo $row['Seller_Name']; ?>
                        </p>
                    </div>
                    <div class="price">
                        <p> Price :
                            <?php echo $row['Total_bit_price']; ?>
                        </p>
                    </div>
                </div>
                <div class="row">

                </div>
            </div>
            <?php
        }
        ?>
    </div>
</body>

</html>