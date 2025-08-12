<?php
session_start();
if (isset($_SESSION['edit-id'])) {
    $ID = $_SESSION['edit-id'];
}
$_SESSION['ver']=$ID;
    ?>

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
                <h2>Edit Product Form</h2>
            </div>
            <?php
            include 'connection.php';
            $sql = "SELECT * FROM category where id ='$ID'";
            $result = mysqli_query($GLOBALS['con'], $sql);
            

            while($row=mysqli_fetch_assoc($result)) {
                ?>
                <form action="Edit-category.php" method="post" enctype="multipart/form-data">
                    <div class="form-content">
                        <div class="form-group">
                            <label class="form-label" for="product-name">Product Name:</label>
                            <input value="<?php echo $row['Name'] ?>" class="form-input" type="text" id="product-name"
                                name="product-name" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="product-image">Product Image:</label>
                            <input value="<?php echo $row['Image'] ?>" class="form-image-upload" type="file" id="product-image"
                                name="image" accept="image/*" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="bidding-price">Bidding Price:</label>
                            <input value="<?php echo $row['Price'] ?>" class="form-input" type="number" id="bidding-price"
                                name="bidding-price" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="category">Category:</label>
                            <input value="<?php echo $row['Category'] ?>" class="form-input" type="text" id="bidding-price"
                                name="category" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="last-date">Last Date for Bids:</label>
                            <input value="<?php echo $row['Date'] ?>" class="form-input" type="date" id="last-date"
                                name="last-date" required>
                        </div>
                        <button value="<?php echo $ID ?>" name="update-submit" class="form-button">Submit Bid</button>
                    </div>
                </form>
                <?php
            }
            ?>
        </div>
    </div>
    <?php
    include 'connection.php';
    if (isset($_POST['update-submit'])) {
        $Ide=$_POST['update-submit'];


        $name = $_POST["product-name"];
        $date = $_POST["last-date"];
        $category = $_POST["category"];
        $price = $_POST["bidding-price"];

        $image_name = $_FILES["image"]["name"];
        $image_temp = $_FILES["image"]["tmp_name"];
        $image_path = "Img/" . $image_name;

        move_uploaded_file($image_temp, $image_path);

        $sql = "UPDATE `category` SET `Name`='$name',`Image`='$image_path',`Price`='$price',`Category`='$category',`Date`='$date' Where id ='$Ide'";

        if (mysqli_query($GLOBALS['con'],$sql)) {
            echo "<script>alert('Data Update')</script>";
            $_SESSION['editval']=1;
            echo "<script> window.location.href = 'Admin-Dashboard.php';</script>";
        } else {
            echo "Error: " . $sql . "<br>" . $GLOBALS['con']->error;
        }
    }
    $GLOBALS['con']->close();
    ?>
</body>

</html>