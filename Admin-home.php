<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <style>
     
    </style>
</head>
<body>
<header>
            <h1>Admin Dashboard</h1>
        </header>

        <div class="dashboard">
                <div class="card">
                    <?php
                    include 'connection.php';
                     $totaltwo = "SELECT COUNT(*) as row_count from auc_card";
                     $result = $con->query($totaltwo);
                     if ($result->num_rows > 0) {
                       $row = $result->fetch_assoc();
                       $rowCount = $row['row_count'];
                     }
                     ?>
                    <div class="icon">🛍️</div>
                    <div class="count"><?php echo $rowCount ?></div>
                    <div class="label">Bidding</div>
                </div>

                <div class="card">
                <?php
                    include 'connection.php';
                     $totaltwo = "SELECT COUNT(*) as row_count from staff";
                     $result = $con->query($totaltwo);
                     if ($result->num_rows > 0) {
                       $row = $result->fetch_assoc();
                       $rowCount2 = $row['row_count'];
                     }
                     ?>
                    <div class="icon">👥</div>
                    <div class="count"><?php echo $rowCount2 ?></div>
                    <div class="label">Staff</div>
                </div>

                <div class="card">
                <?php
                    include 'connection.php';
                     $totaltwo = "SELECT COUNT(*) as row_count from users";
                     $result = $con->query($totaltwo);
                     if ($result->num_rows > 0) {
                       $row = $result->fetch_assoc();
                       $rowCount3 = $row['row_count'];
                     }
                     ?>
                    <div class="icon">👤</div>
                    <div class="count"><?php echo $rowCount3 ?></div>
                    <div class="label">Users</div>
                </div>

                <div class="card">
                <?php
                    include 'connection.php';
                     $totaltwo = "SELECT COUNT(*) as row_count from queries";
                     $result = $con->query($totaltwo);
                     if ($result->num_rows > 0) {
                       $row = $result->fetch_assoc();
                       $rowCount4 = $row['row_count'];
                     }
                     ?>
                    <div class="icon">💬</div>
                    <div class="count"><?php echo $rowCount4 ?></div>
                    <div class="label">Messages</div>
                </div>
                <div class="card">
                <?php
                    include 'connection.php';
                     $totaltwo = "SELECT COUNT(*) as row_count from client";
                     $result = $con->query($totaltwo);
                     if ($result->num_rows > 0) {
                       $row = $result->fetch_assoc();
                       $rowCount6 = $row['row_count'];
                     }
                     ?>
                    <div class="icon">👤</div>
                    <div class="count"><?php echo $rowCount6 ?></div>
                    <div class="label">Clients</div>
                </div>
                <div class="card">
                <?php
                    include 'connection.php';
                     $totaltwo = "SELECT COUNT(*) as row_count from category";
                     $result = $con->query($totaltwo);
                     if ($result->num_rows > 0) {
                       $row = $result->fetch_assoc();
                       $rowCount5 = $row['row_count'];
                     }
                     ?>
                    <div class="icon">📦</div>
                    <div class="count"><?php echo $rowCount5 ?></div>
                    <div class="label">Products</div>
                </div>
            </div>
</body>
</html>
