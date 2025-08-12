<?php session_start() ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Card</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: black;
        }

        .product-card {
            margin: 20px auto;
            background-color: black;
            padding: 50px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            display: flex;
            width: 90%;
            justify-content: space-around;
            align-items: center;
            margin-top: 100px;
            box-shadow: rgba(72, 135, 202, 0.8) 0 0 90px 33px;
        }

        .product-image {
            width: 30%;
            object-fit: cover;
            border-radius: 8px;
            height: 300px;
            scale: 1.7;
            margin-top: 50px;
        }

        .product-details {
            margin-top: 20px;
            font-size:25px;
            color:white
        }

        input[type="number"] {
            width: 100%;
            padding: 10px;
            margin-top: 10px;
            box-sizing: border-box;
            border-radius: 5px;
            margin-bottom: 10px;
        }

        .bit-now-btn {
            display: block;
            width: 100%;
            padding: 10px;
            background-color: #333;
            color: #fff;
            text-align: center;
            text-decoration: none;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
    </style>
</head>

<body>
    <?php
    if (isset($_POST['view'])) {
        $IDE = $_POST['view'];
        $_SESSION['ide'] = $IDE;
    }

    if (isset($_SESSION['usernam'])) {
        $varifyName = $_SESSION['usernam'];
    }

    $ID = $_SESSION['ide'];
    include 'connection.php';
    $sel = "SELECT * FROM auc_card WHERE id='$ID'";
    $query = mysqli_query($GLOBALS['con'], $sel);
    while ($row = $query->fetch_assoc()) {
        $givenTime = $row['current_date'];
        $real = date('Y-m-d , H:i:s', strtotime($givenTime));
        $_SESSION['id'] = $row['id'];
        $_SESSION['name'] = $row['Name'];
        $_SESSION['cate'] = $row['Category'];
        $_SESSION['user'] = $row['username'];
        $_SESSION['Current'] = $row['Current_bit'];
        $_SESSION['start'] = $row['Start_bit'];

        ?>
        <div class="product-card">
            <img class="product-image" src="<?php echo $row['Img'] ?>" alt="Product Image">

            <div class="product-details">
                <p><strong>Category:</strong>
                    <?php echo $row['Category'] ?>
                </p>
                <p><strong>Actual Price:</strong>
                    <?php echo $row['Price'] ?>
                </p>
                <p><strong>Starting Bid:</strong>
                    <?php echo $row['Start_bit'] ?>
                </p>
                <p><strong>Current Bid:</strong>
                    <?php echo $row['Current_bit'] ?>
                </p>
                <p><strong>Description:</strong>
                    <?php echo $row['Description'] ?>
                </p>
                <p><strong>Expire Time:</strong>
                    <?php echo $real ?>
                </p>
                <div class="seller-details">
                    <p><strong>Seller Name:</strong>
                        <?php echo $row['username'] ?>
                    </p>
                    <p><strong>Seller Email:</strong>
                        <?php echo $row['email'] ?>
                    </p>
                    <p><strong>Seller Phone:</strong>
                        <?php echo $row['ph'] ?>
                    </p>
                </div>
                <?php
                $validTable = mysqli_query($GLOBALS['con'], "SELECT * from bit WHERE id='$ID'");
                while ($validName = $validTable->fetch_assoc()) {
                    $validVerifyName = $validName['buyer_name'];
                }
                if ($validVerifyName == $varifyName) {
                    ?>
                    <button type="button" class="bit-now-btn">Wait</button>
                <?php
                } else {
                    ?>
                    <form action="" method="post">
                        <input name="bit" type="number" id="bidAmount" placeholder="Enter higher bid amount"
                            min="<?php $start ?>" step="0.01">
                        <button name="bitnow" class="bit-now-btn">Bid Now</button>
                    </form>
                    <?php
                }
                ?>

            </div>
        </div>
        <?php
    }
    ?>
</body>

</html>
<?php
include 'connection.php';
if (isset($_POST['bitnow'])) {
    $bit = $_POST['bit'];
    $buyer = $_SESSION['usernam'];
    $id = $_SESSION['id'];
    $name = $_SESSION['name'];
    $cate = $_SESSION['cate'];
    $user = $_SESSION['user'];
    $current = $_SESSION['Current'];
    $start = $_SESSION['start'];
    if ($bit > $start) {
        if ($current == 0) {
            $ins = "INSERT INTO `bit`(`id`, `name`, `category`, `buyer_name`, `seller_name`, `current_bit`) VALUES ('$id','$name','$cate','$buyer','$user','$bit')";

            $sql = mysqli_query($GLOBALS['con'], $ins);
            if ($sql) {
                $update = mysqli_query($GLOBALS['con'], "UPDATE `auc_card` SET `Current_bit`='$bit'");
                if ($update) {
                    echo "<script>alert('your bit added successfully')</script>";
                    header("refresh:0;url=view-product.php");

                }
            }


        } else if ($bit > $current) {
            $up = mysqli_query($GLOBALS['con'], "UPDATE `bit` SET `buyer_name`='$buyer',`current_bit`='$bit' WHERE id ='$id'");
            $upd = mysqli_query($GLOBALS['con'], "UPDATE `auc_card` SET `Current_bit`='$bit' WHERE id ='$id'");
            if ($up) {
                if ($upd) {
                    echo "<script>alert('your bit added successfully')</script>";
                    header("refresh:0;url=view-product.php");
                }
            }


        } else {
            echo "<script>alert(' bit higher than current bit')</script>";
        }
    } else {
        echo "<script>alert('starting bit amount was $start bit higher than that')</script>";
    }

}
?>