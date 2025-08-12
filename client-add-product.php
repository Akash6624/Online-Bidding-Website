<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <title>Product Table</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

        img {
            max-width: 100px;
            max-height: 100px;
        }
        .head{
            display: flex;
            align-items: center;
            width: 100%;
            justify-content: space-between;
            background-color: #f4f4f4;
        }
        .head2{
            display: flex;
            align-items: center;
            width: 55%;
            justify-content: space-between;
        }
        .back{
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

   <h2>Product Table</h2>
   </div>
   </div>

    <?php
 include 'connection.php';

    $sql = "SELECT * FROM category";
    $result = $GLOBALS['con']->query($sql);

    if ($result->num_rows > 0) {
        echo "<table>";
        echo "<tr>
                <th>Product Name</th>
                <th>Price</th>
                <th>Date</th>
                <th>Category</th>
                <th>Image</th>
                <th>Action</th>
              </tr>";

        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['Name']}</td>
                    <td>{$row['Price']}</td>
                    <td>{$row['Date']}</td>
                    <td>{$row['Category']}</td>
                    <td><img src='{$row['Image']}' alt='Product Image'></td>"
                  ?>
                   <td style='text-align:center'>
                   <form action="Add-product.php" method="post">
                    <button name="dlt" value="<?php echo $row['id'] ?>" class="delete-btn"><i class="fa-solid fa-plus"></i></button>
                  </form>
                   </td>
        </tr>
                  <?php
        }

        echo "</table>";
    } else {
        echo "No products found.";
    }

    $GLOBALS['con']->close();
    ?>
</body>
</html>

