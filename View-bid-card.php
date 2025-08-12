<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "std_det";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Insert expiration time into the database
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $expire_time = $_POST["expire_time"];
    
    $sql = "INSERT INTO details (Username) VALUES ('$expire_time')";
    
    if ($conn->query($sql) === TRUE) {
        echo "Expiration time inserted successfully.";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

// Compare current time and expiration time
$sql = "SELECT Username FROM details Where id='8'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $expiration_time = $row["expire_time"];

    $current_time = time();
    $expiration_timestamp = strtotime($expiration_time);

    if ($current_time < $expiration_timestamp) {
        $status = "Active";
    } else {
        $status = "Expired";
    }
} else {
    $status = "No expiration time found.";
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Expiration Time Comparison</title>
</head>
<body>

    <h1>Expiration Time Comparison</h1>

    <form method="post" action="">
        <label for="expire_time">Enter Expiration Time:</label>
        <input type="datetime-local" id="expire_time" name="expire_time" required>
        <button type="submit">Insert Expiration Time</button>
    </form>

    <h2>Status:</h2>
    <p><?php echo $status; ?></p>

</body>
</html>
