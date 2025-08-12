<?php
include 'connection.php';
$pro="SELECT SUM(current_bit) AS total_sum
FROM bit";

if(mysqli_query($GLOBALS['con'],$pro)){
}

?>