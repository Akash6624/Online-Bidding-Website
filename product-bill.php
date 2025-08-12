<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Purchase Form</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            height: 100%;
        }

        form {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 40%;
        }

        label {
            display: block;
            margin-bottom: 8px;
        }

        input, select {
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
        
        input, select {
            width: 100%;
            padding: 8px;
            margin-bottom: 16px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
    </style>
</head>
<body>
    <?php
if(isset($_POST['add'])){
    $ID=null;
    $ID=$_POST['add'];
    
}
include 'connection.php';

$sql = "SELECT * FROM category WHERE id='$ID'";
$result = $GLOBALS['con']->query($sql);

if ($result->num_rows > 0) {
     while ($row = $result->fetch_assoc()) {

?>

<form id="purchaseForm">
    <label for="productName">Product Name:</label>
    <p><?php echo $row['Name']?></p>

    <label for="charges">Charges:</label>
    <p><?php echo $row['Price']?></p>

    <label for="paymentType">Payment Type:</label>
    <select id="paymentType" name="paymentType" required>
        <option value="creditCard">Credit Card</option>
        <option value="debitCard">Debit Card</option>
    </select>
    <label for="cardHolderName">Card Holder Name:</label>
    <input type="text" id="cardHolderName" name="cardHolderName" required>

    <label for="cardNumber">Card Number:</label>
    <input type="text" id="cardNumber" name="cardNumber" required>

    <label for="expiryDate">Expiry Date:</label>
    <input type="text" id="expiryDate" name="expiryDate" placeholder="MM/YYYY" required>

    <label for="cvvNumber">CVV Number:</label>
    <input type="text" id="cvvNumber" name="cvvNumber" required>
    <button name='added'>Submit</button>

</form>
<?php

     }
    }
?>

</body>
</html>
<?php
if(isset($_POST['added'])){
    echo "<script>alert('work')</script>";
}
?>
