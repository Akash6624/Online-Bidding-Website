<?php session_start();
if (isset($_SESSION['user'])) {
    $user = $_SESSION['user'];
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            min-height: 100vh;
            background-color: #f4f4f4;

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

        .head {
            display: flex;
            align-items: center;
            width: 100%;
            justify-content: space-between;
            background-color: #fff;
            margin-bottom: 20px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
        }

        .head2 {
            display: flex;
            align-items: center;
            width: 55%;
            justify-content: space-between;
        }

        .back {
            padding: 5px 10px;
            border-radius: 5px;
            border: none;
            background-color: #333;
            color: white;
            margin-left: 10px;
        }

        .sort-div {
            display: flex;
            width: 100%;
            justify-content:right;
        }


        .sort button:hover {
            background-color: #1e8449;
            opacity: 1;
            transform: translateY(0);
            transition-duration: .35s;
        }
        .sort button {
            appearance: none;
            backface-visibility: hidden;
            background-color: #27ae60;
            border-radius: 8px;
            border-style: none;
            box-shadow: rgba(39, 174, 96, .15) 0 4px 9px;
            box-sizing: border-box;
            color: #fff;
            cursor: pointer;
            display: inline-block;
            font-family: Inter, -apple-system, system-ui, "Segoe UI", Helvetica, Arial, sans-serif;
            font-size: 16px;
            font-weight: 600;
            letter-spacing: normal;
            line-height: 1.5;
            outline: none;
            overflow: hidden;
            padding: 5px 10px;
            position: relative;
            text-align: center;
            text-decoration: none;
            transform: translate3d(0, 0, 0);
            transition: all .3s;
            user-select: none;
            -webkit-user-select: none;
            touch-action: manipulation;
            vertical-align: top;
            white-space: nowrap;
            margin-bottom: 20px;
        }
    </style>
</head>

<body>
    <div class="body">
        <div class="head">
            <div class="head2">
                <a href="./client-home.php"> <button class='back'><i class="fa-solid fa-arrow-left"></i></button></a>

                <h2>Your Ended Bid</h2>
            </div>
        </div>
        <div class="sort-div">
            <div class="sort">
                <form method="post" action="">
                    <button name='win'> <i class="fa-solid fa-arrow-up"></i> Win</button>
                    <button class="lose" name='lose'><i class="fa-solid fa-arrow-down"></i> Lose</button>
                </form>
            </div>
        </div>
        <?php
        include 'connection.php';
        $user = $_SESSION['user'];
        $query = mysqli_query($con, "SELECT * from closed_bit where Seller_Name ='$user'");
        if (isset($_POST['win'])) {
            $query = mysqli_query($con, "SELECT * from closed_bit where Seller_Name ='$user' And Total_bit_price >= 1");
        }
        if (isset($_POST['lose'])) {
            $query = mysqli_query($con, "SELECT * from closed_bit where Seller_Name ='$user' And Total_bit_price='0'");

        }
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
</body>

</html>