<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            overflow: hidden;
        }
        .container {
            width: 100%;
            padding: 20px;
            box-sizing: border-box;
        }
        .header {
            background-color: transparent;
            color: black;
            padding: 0px;
            text-align: center;
            font-size: 24px;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .content {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            grid-gap: 30px;
            padding: 30px;
            margin-left: 30px;
        }
        .card {
            background-color: #f9f9f9;
            padding: 30px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            text-align: center;
        }
        .card a {
            text-decoration: none;
            color: black;
        }
        .card img {
            width: 32px;
            height: 32px;
        }
    </style>
</head>
<body>
    <?php include 'Navbar.php' ?>
    <div class="container">
        <div class="header">
            <h3>📲 Client Dashboard </h3>
        </div>
        <div class="content">
            <div class="card">
                📲 My Bids 
                <br>
                <a href="./client-mybit.php">View All</a>
            </div>
            <div class="card">
                🏆 Closed Bids 
                <br>
                <a href="./winning-bit.php">View All</a>
            </div>
            <div class="card">
                📖 View Product 
                <br>
                <a href="./client-view-bid.php">Browse Now</a>
            </div>
           <div class="card">
                👥 Edit Profile 
                <br>
                <a href="client-edit-profile.php">Update Now</a>
            </div>
         <div class="card">
                ➕ Add Product 
                <br>
                <a href="./client-add-product.php">Add Now</a>
            </div>
        </div>
    </div>
</body>
</html>