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
            background-color: #f4f4f4;
        }

        .product-card {
            margin: 20px auto;
            background-color: #fff;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            display: flex;
            width: 90%;
            justify-content: space-around;
            align-items: center;
            margin-top: 100px;
        }

        .product-image {
            width: 30%;
            object-fit: cover;
            border-radius: 8px;
            height: 300px;
            scale: 1.1;
            margin-top: 50px;
        }

        .product-details {
            margin-top: 20px;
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
    if(isset($_POST['client-view-product'])){
        $IDEE=$_POST['client-view-product'];
    }
    if (isset($_SESSION['view-product-id'])) {
       $IDEE=$_SESSION['view-product-id'];
       $_SESSION['verify-id']=$IDEE;
    }
    $ID=$IDEE;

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

              
            </div>
        </div>
        <?php
    }
    ?>
</body>

</html>
