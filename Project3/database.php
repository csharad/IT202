<?php
$connect = mysqli_connect("localhost", "root", "", "project3");
if (mysqli_connect_errno()) {
    echo "Failed to connect to MySQL: " . mysqli_connect_error();
}
?>
