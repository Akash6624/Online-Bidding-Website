<?php session_start();
if (isset($_SESSION['user'])) {
  $user = $_SESSION['user'];
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Product Card</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      min-height: 100vh;
      background-color: #f4f4f4;

    }

    .product-card {
      background-color: #fff;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
      border-radius: 8px;
      overflow: hidden;
      width: 250px;
      text-align: center;
      padding: 20px;
      height: 240px;
      width: 99%;

    }

    .product-image {
      height: 100px;
      object-fit: cover;
    }

    .product-info {
      padding: 0px;
    }

    .product-name {
      font-size: 18px;
      font-weight: bold;
      margin-bottom: 10px;
    }

    .product-category {
      font-size: 14px;
      color: #777;
      margin-bottom: 10px;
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

    }

    .head {
      display: flex;
      align-items: center;
      width: 100%;
      justify-content: space-between;
      background-color: #fff;
      margin-bottom: 20px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
      border-radius:10px;
    }

    .head2 {
      display: flex;
      align-items: center;
      width: 55%;
      justify-content: space-between;
      color: black;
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
    <a href="./client-home.php">   <button class='back'><i class="fa-solid fa-arrow-left"></i></button></a>

   <h2>Your Bit</h2>
   </div>
   </div>
  <?php
  include 'connection.php';
  $user = $_SESSION['user'];

  $query = mysqli_query($GLOBALS['con'], "SELECT * from auc_card where username='$user'");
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
              <form action="Admin-view-product.php" method="post">
                <button name="client-view-product" value="<?php echo $row['id'] ?>" class="view-button">View Product</button>
              </form>
            </div>
          </div>
        </div>
      </div>
      <?php
    }
    ?>
  </div>

</body>

</html>