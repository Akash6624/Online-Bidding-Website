<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Dashboard</title>
    <link rel="stylesheet" href="../css/Admin-Dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
        integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>

    </style>
</head>

<body>
    <div id="sidebar">
        <a style="margin-top:-30px" href="Admin-home.php"><i class="fa-solid fa-gauge"></i> Dashboard</a>
        <a href="./Admin-view-bid.php"><i class="fa-solid fa-file-contract"></i> View Bidding</a>
        <div class="dropdown">
            <button class="logout" type="button"><i class="fa-solid fa-box"></i> Category <i
                    class="fa-solid fa-caret-down"></i></button>
            <div class="dropdown-content">
                <li><a href="./Add-Category.php">Add Category</a></li>
                <li><a href="./View-Category.php">View Category</a></li>
            </div>
        </div><br>
        <div style="margin-top:-50px" class="dropdown">
            <a href="Admin-home.php"><i class="fa-solid fa-user"></i> Staff <i class="fa-solid fa-caret-down"></i></a>
            <div class="dropdown-content">
                <li><a href="./Add-staff.php">Add Staff</a></li>
                <li><a href="./View-Staff.php">View Staff</a></li>
            </div>
        </div>
        <a href="./View-users.php"><i class="fa-solid fa-users"></i> View Users</a>
        <a href="./View-clients.php"><i class="fa-solid fa-users"></i> View Client</a>
        <a href="View-msg.php"><i class="fa-solid fa-envelope"></i> Messages</a>
        <form action="" method="post">
            <button style="margin-top:-50px" class="logout" name='logout'><i class="fa-solid fa-right-from-bracket"></i>
                Logout</button>
        </form>
    </div>

    <div id="content">
        <?php

        $zero = null;
        if (isset($_SESSION['value'])) {
            $zero = $_SESSION['value'];
        }
        if (isset($_SESSION['cate-val'])) {
            $zero = $_SESSION['cate-val'];
        }
        if (isset($_SESSION['add-staff'])) {
            $zero = $_SESSION['add-staff'];
        }
        if (isset($_SESSION['view-staff'])) {
            $zero = $_SESSION['view-staff'];
        }
        if (isset($_SESSION['view-user'])) {
            $zero = $_SESSION['view-user'];
        }
        if (isset($_SESSION['view-client'])) {
            $zero = $_SESSION['view-client'];
        }
        if (isset($_SESSION['q'])) {
            $zero = $_SESSION['q'];
        }
        if (isset($_SESSION['view-product'])) {
            $zero = $_SESSION['view-product'];
        }
        if (isset($_SESSION['edit'])) {
            $zero = $_SESSION['edit'];
        }
        if (isset($_SESSION['editval'])) {
            $zero = $_SESSION['editval'];
        }


        if ($zero == null) {
            include 'Admin-home.php';
        } else if ($zero == '0') {
            session_write_close();
            include 'Add-Category.php';
            session_destroy();
        } else if ($zero == '1') {
            session_write_close();
            include 'View-Category.php';
            session_destroy();
        } else if ($zero == 2) {
            session_write_close();
            include 'Add-staff.php';
            session_destroy();
        } else if ($zero == 3) {
            session_write_close();
            include 'View-Staff.php';
            session_destroy();
        }
        else if ($zero == 4) {
            session_write_close();
            include 'View-users.php';
            session_destroy();
        }
        else if ($zero == 5) {
            session_write_close();
            include 'View-clients.php';
            session_destroy();
        }
        else if ($zero == 6) {
            session_write_close();
            include 'View-msg.php';
            session_destroy();
        }
        else if ($zero == 7) {
            session_write_close();
            include 'Admin-view-product.php';
            session_destroy();
        }
        else if ($zero == 8) {
            session_write_close();
            include 'Edit-category.php';
            session_destroy();
        }
        else {
            include 'Admin-home.php';
        }

        ?>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const sidebarLinks = document.querySelectorAll('#sidebar a');
            const contentArea = document.getElementById('content');

            sidebarLinks.forEach(link => {
                link.addEventListener('click', (event) => {
                    event.preventDefault();
                    const pageName = link.getAttribute('href');
                    fetch(pageName)
                        .then(response => response.text())
                        .then(data => {
                            contentArea.innerHTML = data;
                        })
                        .catch(error => console.error('Error fetching content:', error));
                });
            });
        });

    </script>
</body>

</html>
<?php
if (isset($_POST['logout'])) {
    echo "<script>window.location.href='index.php'</script>";
}
?>