<?php
include("database.php");
$name = mysqli_real_escape_string($connect, $_POST["partner"]);
$sql = "SELECT message FROM chat WHERE username = '$name'";
$result = mysqli_query($connect, $sql);
if (mysqli_num_rows($result) == 0) {
    echo "Username not found.";
} else {
    $row = mysqli_fetch_assoc($result);
    echo $row["message"];
}
?>
