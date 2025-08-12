<?php  session_start() ?>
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
    </style>
</head>
<body>
    <h2>Product Table</h2>

    <?php
 include 'connection.php';

    // Fetch data from the database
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
                   <td>
                   <form action="View-Category.php" method="post">
                    <button name="dlt" value="<?php echo $row['id'] ?>" class="delete-btn"><i
                        class="fas fa-trash-alt"></i></button>
                  </form>
              
                  <form action="View-Category.php" method="post">
                    <button value="<?php  echo $row['id'] ?>" style="margin-top:5px" name="edit"  class="delete-btn"><i
                        class="fa-solid fa-pen-to-square"></i></button>
                        <?php
                  if(isset($_POST['edit'])){
                    $_SESSION['edit']=8;
                    $editval=$_POST['edit'];
                    $_SESSION['edit-id']=$editval;
                    echo "<script> window.location.href = 'Admin-Dashboard.php';</script>";
                  }
                  ?>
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
<?php
 include 'connection.php';

  if (isset($_POST['dlt'])) {
    $_SESSION['cate-val']='1';

    $val=$_POST['dlt'];
    $_SESSION['val']=$val;
    $Id = $_POST['dlt'];
    $dlt = mysqli_query($GLOBALS['con'], "DELETE FROM `category` WHERE id='$Id'");
    if ($dlt) {
      echo "<script>alert('Data Deleted')</script>";
      echo "<script> window.location.href = 'Admin-Dashboard.php';</script>";
    }
  }
?>
