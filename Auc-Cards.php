<?php session_start() ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="refresh" content="5">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Card</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            min-height: 100vh;
            background-color: #f4f44;

        }

        h4 {
            color: red;
        }

        .product-card {
            background-color: #fff;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            overflow: hidden;
            width: 270px;
            text-align: center;
            padding: 20px;

        }

        .product-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .product-info {
            padding: 20px;
        }

        .product-name {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .product-category {
            font-size: 14px;
            color: #777;
        }

        .product-price {
            font-size: 16px;
            color: #e44d26;
            margin-bottom: 20px;
        }

        .view-button {
            background-color: #e44d26;
            color: #fff;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-transform: uppercase;
            font-weight: bold;
            transition: background-color 0.3s;
        }

        .view-button:hover {
            background-color: #c03519;
        }

        .flex {
            display: flex;
            flex-wrap: wrap;
            flex-direction: row;
            gap: 80px;
            justify-content: start;
            align-items: start;
            margin-left: 20px;

        }
    </style>
</head>

<body>
    <div class="body">
        <h3 id="latest">Latest Auction</h3>
        <?php
        include 'connection.php';
        $query = mysqli_query($con, "SELECT * from auc_card");
        ?>
        <div class="flex">
            <?php
            while ($row = $query->fetch_assoc()) {
                ?>
                <div class="whole">
                    <div class="product-card">
                        <img class="product-image" src="./<?php echo $row['Img'] ?>" alt="Product Image">
                        <div class="product-info">
                            <div class="product-name">
                                <?php echo $row['Name'] ?>
                            </div>
                            <div class="product-category">
                                <?php echo $row['Category'] ?>
                            </div>
                            <br> <span>current bit</span>:
                            &#x20b9;
                            <?php echo $row['Current_bit'] ?>
                            <div class="product-price">
                                <?php
                                $givenTime = $row['current_date'];
                                $real = date('Y-m-d H:i:s', strtotime($givenTime));
                                ?>
                                <div>
                                    <label for="">Valid time</label>:
                                    <?php echo $real ?>
                                    
                                </div>
                                <?php

                                date_default_timezone_set('Asia/Kolkata');
                                $currentTimePHP = date('Y-m-d H:i:s', strtotime('-1 hour -30 minutes'));
                                if ($real > $currentTimePHP) {
                                    echo "<a href='./user-login.php'><button class='view-button'>Login to bid</button></a> ;";
                                 

                                } else {

                                    $ide = $row['id'];
                                    $_SESSION['idd'] = $ide;
                                    $id = $_SESSION['idd'];
                                    $name = $row['Name'];
                                    $category = $row['Category'];
                                    $currentbit = $row['Current_bit'];
                                    $username = $row['username'];
                                    $img = $row['Img'];
                                    $sellername = 'no one bit';

                                    if ($currentbit == 0) {
                                        $insert = "INSERT INTO `closed_bit`(`id`, `Name`, `Category`, `Seller_Name`, `Buyer_Name`, `Total_bit_price`, `Img`) VALUES ('$id','$name','$category','$username','$buyer','$currentbit','$img')";
                                        $queryy = mysqli_query($GLOBALS['con'], $insert);
                                        if ($queryy) {
                                            echo "<script>alert('$name was added in closed category')</script>";
                                            $delete = "DELETE FROM `auc_card` WHERE id=$id";
                                            $queryyy = mysqli_query($GLOBALS['con'], $delete);
                                            header("refresh:0;url=Auc-Cards.php");
                                        }
                                    } else {

                                        $fetch = mysqli_query($GLOBALS['con'], "SELECT * from bit WHERE id='$id'");
                                        while ($roww = $fetch->fetch_assoc()) {

                                            $bit_name = $roww['name'];
                                            $bit_category = $roww['category'];
                                            $bit_buyer = $roww['buyer_name'];
                                            $bit_seller = $roww['seller_name'];
                                            $bit_current = $roww['bit'];
                                            $bit_insert = mysqli_query($GLOBALS['con'], "INSERT INTO `closed_bit`(`id`, `Name`, `Category`, `Seller_Name`, `Buyer_Name`, `Total_bit_price`, `Img`) VALUES ('$id','$bit_name','$bit_category','$bit_seller','$bit_buyer','$bit_current','$img')");
                                            if ($bit_insert) {
                                                echo "<script>alert('$bit_name was added in closed category')</script>";
                                                $delete = "DELETE FROM `auc_card` WHERE id=$id";
                                                $queryyy = mysqli_query($GLOBALS['con'], $delete);
                                                $delt = mysqli_query($GLOBALS['con'], "DELETE FROM `bit` WHERE id=$id");
                                                header("refresh:0;url=Auc-Cards.php");
                                            }
                                        }
                                    }
                                }
                                ?>
                            </div>


                        </div>
                    </div>
                </div>
                <?php
            }
            ?>
        </div>
    </div>
    <?php
    include 'connection.php';
    $query = mysqli_query($con, "SELECT * from category");
    ?>
    <div id="upcoming" class="sec">
        <h3>Upcoming Auction </h3>
        <div class="flex">
            <?php
            while ($row = $query->fetch_assoc()) {
                ?>
                <div class="whole">

                    <div class="product-card">
                        <img class="product-image" src="./<?php echo $row['Image'] ?>" alt="Product Image">
                        <div class="product-info">
                            <div class="product-name">

                                <?php echo $row['Name'] ?>
                            </div>
                            <div class="product-category">
                                <?php echo $row['Category'] ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
            }
            ?>
        </div>
    </div>
    <div class="body">
        <h3 id="latest">Closed Auction</h3>
        <?php
        include 'connection.php';
        $query = mysqli_query($con, "SELECT * from closed_bit");
        ?>

        <div class="flex">

            <?php
            while ($row = $query->fetch_assoc()) {
                ?>
                <div class="whole">

                    <div class="product-card">
                        <img class="product-image" src="./<?php echo $row['Img'] ?>" alt="Product Image">
                        <div class="product-info">
                            <div class="product-name">
                                <?php echo $row['Name'] ?>
                            </div>
                            <div class="product-category">
                                <?php echo $row['Category'] ?>
                            </div>
                            <div class="product-price">
                             Current Bit:   <?php echo $row['Total_bit_price']; ?>
                            </div>
                            <h4>Closed</h4>
                        </div>
                    </div>
                </div>
                <?php
            }
            ?>
        </div>
    </div>
</body>

</html>