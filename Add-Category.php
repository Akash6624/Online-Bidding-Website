<?php session_start() ?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="../css/Add-Category.css">
</head>

<body>

  <div class="whole">
    <div class="auction-form">
      <div class="form-header">
        <h2>Online Auction Form</h2>
      </div>
      <form action="Add-Category.php" method="post" enctype="multipart/form-data">
        <div class="form-content">
          <div class="form-group">
            <label class="form-label" for="product-name">Product Name:</label>
            <input class="form-input" type="text" id="product-name" name="product-name" required>
          </div>
          <div class="form-group">
            <label class="form-label" for="product-image">Product Image:</label>
            <input class="form-image-upload" type="file" id="product-image" name="image" accept="image/*" required>
          </div>
          <div class="form-group">
            <label class="form-label" for="bidding-price">Charge:</label>
            <input class="form-input" type="number" id="bidding-price" name="bidding-price" required>
          </div>
          <div class="form-group">
            <label class="form-label" for="category">Category:</label>
            <select class="form-select" id="category" name="category" required>
              <option value="" disabled selected>Select Category</option>
              <option value="electronics">Electronics</option>
              <option value="furniture">Furniture</option>
              <option value="clothing">Clothing</option>
              <option value="Old items">Old items</option>
              <option value="Sport items">Sport items</option>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label" for="last-date">Last Date:</label>
            <input class="form-input" type="date" id="last-date" name="last-date" required>
          </div>
          <button value="0" name="submit" class="form-button">Submit Bid</button>
        </div>
      </form>
    </div>
  </div>
  <?php
  include 'connection.php';
  if (isset($_POST['submit'])) {
    $value = $_POST['submit'];
    $_SESSION['value'] = $value;
    echo "<script>alert('Product Add Successfully')</script>";
    $name = $_POST["product-name"];
    $date = $_POST["last-date"];
    $category = $_POST["category"];
    $price = $_POST["bidding-price"];

    $image_name = $_FILES["image"]["name"];
    $image_temp = $_FILES["image"]["tmp_name"];
    $image_path = "Img/" . $image_name;

    move_uploaded_file($image_temp, $image_path);

    $sql = "INSERT INTO category (`Name`, `Image`, `Date`, `Category`, `Price`) VALUES ('$name', '$image_path', '$date', '$category', '$price')";

    if ($GLOBALS['con']->query($sql) === TRUE) {

      echo "<script> window.location.href = 'Admin-Dashboard.php';</script>";
    } else {
      echo "Error: " . $sql . "<br>" . $GLOBALS['con']->error;
    }
  }

  $GLOBALS['con']->close();
  ?>
</body>

</html>