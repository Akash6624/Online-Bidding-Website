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
    <h2>No of Clients</h2>

    <?php
 include 'connection.php';

    // Fetch data from the database
    $sql = "SELECT * FROM client";
    $result = $GLOBALS['con']->query($sql);

    if ($result->num_rows > 0) {
        echo "<table>";
        echo "<tr>
                <th>Username</th>
                <th>Email</th>
                <th>Phone Number</th>
                <th>Password</th>
                <th>Action</th>
              </tr>";

        while ($row = $result->fetch_assoc()) {
            $key=12345;
            $pass=openssl_decrypt($row['password'], 'AES-128-ECB', $key);
            echo "<tr>
                    
                    <td>{$row['username']}</td>
                    <td>{$row['email']}</td>
                    <td>{$row['phone']}</td>
                    <td>{$pass}</td>"
                  ?>
                   <td>
                   <form action="View-clients.php" method="post">
                    <button name="dltt" value="<?php echo $row['id'] ?>" class="delete-btn"><i
                        class="fas fa-trash-alt"></i></button>
                  </form>
                   </td>
        </tr>
                  <?php
        }

        echo "</table>";
    } else {
        echo "No clients found.";
    }

    $GLOBALS['con']->close();
    ?>
</body>
</html>
<?php
 include 'connection.php';

  if (isset($_POST['dltt'])) {
    $_SESSION['view-client']=5;
    $Id = $_POST['dltt'];
    $dlt = mysqli_query($GLOBALS['con'], "DELETE FROM `client` WHERE id='$Id'");
    if ($dlt) {
      echo "<script>alert('Data Deleted')</script>";
      echo "<script> window.location.href = 'Admin-Dashboard.php';</script>";
    }
  }
?>
