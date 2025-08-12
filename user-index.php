<?php
session_start();

if (isset($_SESSION['dummy'])) {
    $dummy_val = $_SESSION['dummy'];
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="refresh" content="10">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="../css/userindex.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css" />
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
        integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<style>
    a {
        text-decoration: none;
        color: white;
        background-color:black;
    }

    .flex {
        display: flex;
        background-color:black;
    }

    .btns1 {
        display: inline-block;
        padding: 5px 10px;
        font-size: 16px;
        font-weight: bold;
        text-align: center;
        text-decoration: none;
        border: 2px solid #333;
        color: #333;
        background-color: #ffffff;
        border-radius: 5px;
        transition: background-color 0.3s, color 0.3s;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }

    .btns1:hover {
        background-color: #333;
        color: #ffffff;
    }

    .content-div:sec-contant {
        width: 80%;
        background-color:black;
    }

    .btns2 {
        display: inline-block;
        padding: 5px 10px;
        font-size: 16px;
        font-weight: bold;
        text-align: center;
        text-decoration: none;
        border: 2px solid #333;
        color: #ffffff;
        background-color: #333;
        border-radius: 5px;
        transition: background-color 0.3s, color 0.3s;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }

    .btns2:hover {
        background-color: white;
        color: #333;
    }
    .msg-btn{
        display: inline-block;
        padding: 5px 10px;
        font-size: 16px;
        font-weight: bold;
        text-align: center;
        text-decoration: none;
        border: 2px solid #333;
        color: #ffffff;
        background-color: #333;
        border-radius: 5px;
        transition: background-color 0.3s, color 0.3s;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }
    }
</style>

<body>
    <div class="nav">
        <?php include 'Navbar.php' ?>
    </div>
    <div class="contant-div">
        <div class="sec-contant">
            <a href="#closed">Closed Auction</a>
            <a href="#latest">Latest Auction</a>
            <a href="#upcoming">Upcoming Auction</a>
            <form action="user-edit-profile.php" method='post'>
                <button name="userEdit" value="<?php echo $verifyUserid ?>" class="btns2">Edit profile</button>
            </form>
            <a href="./myproduct.php"><button class="btns2">My Products</button></a>
            <a href="./queries.php"><button class="btns2" > <i class="fa-regular fa-message"></i> Send Queries</button></a>
        </div>
        <p>Balance</p>
    </div>

    <div class="caro">
        <?php include 'carousel.php' ?>
    </div>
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
                            <?php echo $row['Current_bit'];
                            $validid = $row['id'];
                            ?>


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
                                ?>

                                <?php
                                $valid2 = $_SESSION['usernam'];
                                $get = mysqli_query($GLOBALS['con'], "SELECT * from bit WHERE id ='$validid'");
                                while ($col = $get->fetch_assoc()) {
                                    $valid1 = $col['buyer_name'];

                                }
                                ?>
                                <form action="view-product.php" method="post">
                                    <button type="submit" name="view" value="<?php echo $row['id'] ?>" class='view-button'>View
                                        Product</button>
                                </form>

                            </div>
                        </div>
                    </div>

                    <?php

                            } else {
                                $id = $row['id'];
                                $name = $row['Name'];
                                $category = $row['Category'];
                                $currentbit = $row['Current_bit'];
                                $username = $row['username'];
                                $img = $row['Img'];
                                $select = mysqli_query($GLOBALS['con'], "SELECT * from bit where id ='$id'");
                                while ($rowww = $select->fetch_assoc()) {
                                    $buyer = $rowww['buyer_name'];
                                }
                                $selectt = mysqli_query($GLOBALS['con'], "SELECT * from auc_card where id ='$id'");
                                while ($rrow = $selectt->fetch_assoc()) {
                                    $cur_bit = $rrow['Current_bit'];
                                }

                                $sellername = 'no one bit';
                                $insert = "INSERT INTO `closed_bit`(`id`, `Name`, `Category`, `Seller_Name`, `Buyer_Name`, `Total_bit_price`, `Img`) VALUES ('$id','$name','$category','$username','$buyer','$cur_bit','$img')";
                                $queryy = mysqli_query($GLOBALS['con'], $insert);
                                if ($queryy) {
                                    echo "<script>alert('$name Added in closed category')</script>";
                                    $delete = "DELETE FROM `auc_card` WHERE id=$id";
                                    $queryyy = mysqli_query($GLOBALS['con'], $delete);
                                    if ($queryyy) {
                                        $deletee = "DELETE FROM `bit` WHERE id=$id";
                                        $queryyyy = mysqli_query($GLOBALS['con'], $deletee);
                                    }
                                }
                            }

                            ?>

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
                                <?php echo $row['Total_bit_price']; ?>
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

    <footer id="con" class="footer">
        <div class="footer-content">
            <div class="footer-info">
                <div class="footer-logo">Online Auction</div>
                <p>© 2023 our company. All rights reserved.</p>
                <div class="footer-social">
                    <i class="fab fa-facebook"></i>
                    <i class="fab fa-twitter"></i>
                    <i class="fab fa-instagram"></i>
                </div>
            </div>
            <ul class="footer-menu">
                <li>Contact</li>
                <li>+91 9344508527</li>
                <li>E-mail:biddingzone@gmail.com</li>
                <li>Note:If you want to sell any items on our website you can directly contact us.</li> 
            </ul>
        </div>
    </footer>

</body>

</html>