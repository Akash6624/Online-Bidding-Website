
<?php session_start() ?>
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
    <h2>Staff</h2>

    <?php
 include 'connection.php';

    // Fetch data from the database
    $sql = "SELECT * FROM staff";
    $result = $GLOBALS['con']->query($sql);

    if ($result->num_rows > 0) {
        echo "<table>";
        echo "<tr>
                <th>Name</th>
                <th>Email</th>
                <th>Username</th>
                <th>Position</th>
                <th>Action</th>
              </tr>";

        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['name']}</td>
                    <td>{$row['email']}</td>
                    <td>{$row['Username']}</td>
                    <td>{$row['position']}</td>"
                  ?>
                   <td>
                   <form action="View-Staff.php" method="post">
                    <button name="dlt" value="<?php echo $row['id'] ?>" class="delete-btn"><i
                        class="fas fa-trash-alt"></i></button>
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
    $_SESSION['view-staff']=3;
    $Id = $_POST['dlt'];
    $dlt = mysqli_query($GLOBALS['con'], "DELETE FROM `staff` WHERE id='$Id'");
    if ($dlt) {
      echo "<script>alert('Data Deleted')</script>";
      echo '<script>';
      echo 'window.location.href = "Admin-Dashboard.php";';
      echo '</script>';
    }
  }
?>
