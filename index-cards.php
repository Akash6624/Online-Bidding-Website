<!DOCTYPE html>
<html lang="en">

<head>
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
            width: 300px;
            text-align: center;
            padding: 20px;

        }

        .product-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .product-info {
            padding: 20px;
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
    </style>
</head>

<body>
    <div class="body">
        <h3 id="latest">Latest Auction</h3>
        <?php
        include 'connection.php';
        $query = mysqli_query($con, "SELECT * from auc_card");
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
                            <div class="product-price">
                                <?php echo $row['Price'] ?>
                            </div>
                            <button class="view-button">Log-in to bit</button>
                        </div>
                    </div>
                </div>
                <?php
            }
            ?>
        </div>
        <?php
        include 'connection.php';
        $query = mysqli_query($con, "SELECT * from category");
        ?>
        <div id="upcoming" class="sec">
            <h3>Upcoming Auction </h3>
            <div class="flex">
                <?php
                while ($row = $query->fetch_assoc()) {
                    ?>
                    <div class="whole">

                        <div class="product-card">
                            <img class="product-image" src="./<?php echo $row['Image'] ?>" alt="Product Image">
                            <div class="product-info">
                                <div class="product-name">
                                    <?php echo $row['Name'] ?>
                                </div>
                                <div class="product-category">
                                    <?php echo $row['Category'] ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php
                }
                ?>
            </div>
        </div>

</body>

</html>