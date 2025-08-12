<?php session_start();
if (isset($_SESSION['user'])) {
    $user = $_SESSION['user'];
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Auction Form</title>
    <style>
        body {

            display: flex;
            justify-content: center;
            height: 100%;
        }

        form {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 400px;
        }

        label {
            display: block;
            margin-bottom: 8px;
        }

        select,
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
            color: #fff;
            padding: 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        button:hover {
            background-color: #444;
        }
    </style>
</head>

<body>
    <?php
    if (isset($_POST['dlt'])) {
        $ID = $_POST['dlt'];
    }
    include 'connection.php';

    $sql = "SELECT * FROM category WHERE id='$ID'";
    $result = $GLOBALS['con']->query($sql);

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {

            $_SESSION['charge']=$row['Price'];

            ?>
            <form method="post" id="auctionForm">
                <label for="category">Category:</label>
                <p>
                    <?php echo $row['Category'] ?>
                </p>

                <label for="productName">Product Name:</label>
                <p>
                    <?php echo $row['Name'] ?>
                </p>
                <label for="productName">Charges:</label>
                <p>
                    <?php echo $row['Price'] ?>
                </p>

                <label for="description">Description:</label>
                <textarea id="description" name="description" rows="4" required></textarea>

                <label for="startingBid">Starting Bid:</label>
                <input type="number" id="startingBid" name="startingBid" min="0" step="0.01" >

                <label for="actualCost">Actual Cost:</label>
                <input type="number" id="actualCost" name="actualCost" min="0" step="0.01" >

                <label for="startDate">Start Date:</label>
                <input type="date" id="startDate" name="startDate" >

                <label for="endTime">Time:</label>
                <input type="datetime-local" id="expire_time" name="expire_time" required>

                <label for="paymentType">Payment Type:</label>
                <select id="paymentType" name="paymentType" >
                    <option value="creditCard">Credit Card</option>
                    <option value="debitCard">Debit Card</option>
                </select>
                <label for="cardHolderName">Card Holder Name:</label>
                <input type="text" id="cardHolderName" name="cardHolderName" >

                <label for="cardNumber">Card Number:</label>
                <input type="text" id="cardNumber" name="cardNumber" >

                <label for="expiryDate">Expiry Date:</label>
                <input type="text" id="expiryDate" name="expiryDate" placeholder="MM/YYYY">

                <label for="cvvNumber">CVV Number:</label>
                <input type="text" id="cvvNumber" name="cvvNumber" >

                <button name="add" value="<?php echo $row['id'] ?>" type="submit">Submit</button>
            </form>
            <?php
        }
    }
    if (isset($_POST['add'])) {
        $user = $_SESSION['user'];
        $val = $_POST['add'];
        $start_bit = $_POST['startingBid'];
        $current_bit = 0;
        
        $date = $_POST['startDate'];
        $expire_time = $_POST["expire_time"];
        $des = $_POST['description'];
        $price = $_POST['actualCost'];
        include 'connection.php';

        $sql = "SELECT * FROM category WHERE id='$val'";
        $result = $GLOBALS['con']->query($sql);

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $product_name = $row['Name'];
                $category = $row['Category'];
                $product_id = $row['id'];
                $product_img = $row['Image'];
            }
        }

        $sel = "SELECT * FROM client WHERE username='$user'";
        $resultt = $GLOBALS['con']->query($sel);

        if ($resultt->num_rows > 0) {
            while ($roww = $resultt->fetch_assoc()) {
                $client = $roww['username'];
                $clientemail = $roww['email'];
                $clientph = $roww['phone'];

            }
        }
        $insert = "INSERT INTO `auc_card`(`Name`, `Category`, `Price`, `Start_bit`, `Current_bit`, `Date`, `Description`, `username`, `email`, `ph`,`Img`,`current_date`) VALUES ('$product_name','$category','$price','$start_bit','$current_bit','$date','$des','$client','$clientemail','$clientph','$product_img','$expire_time')";
        $amount=$_SESSION['charge'];

        $amount=mysqli_query($GLOBALS['con'],"INSERT INTO `admin-profit`(`buyer_name`, `Amount`) VALUES ('$client','$amount')");

        if ($GLOBALS['con']->query($insert)) {
            echo "<script>alert('$na')</script>";
            $dlt = "DELETE FROM `category` WHERE id='$product_id'";
            if ($GLOBALS['con']->query($dlt)) {
                echo '<script>';
                echo 'window.location.href = "client-add-product.php";';
                echo '</script>';
            }
        }

    }

    ?>

</body>

</html>