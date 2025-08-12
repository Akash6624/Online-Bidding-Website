<?php
include 'connection.php';

$sql = "SELECT Start_time FROM auc_card ORDER BY id DESC LIMIT 1";
$result = $GLOBALS['con']->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $countdownValue = $row["Start_time"];
} else {
    $countdownValue = 0;
}

header('Content-Type: application/json');
echo json_encode(['Start_time' => $countdownValue]);

$GLOBALS['con']->close();
?>
