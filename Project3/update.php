<?php
include("database.php");
$name = mysqli_real_escape_string($connect, $_POST["username"]);
$password = mysqli_real_escape_string($connect, $_POST["password"]);
$message = mysqli_real_escape_string($connect, $_POST["message"]);
if (strlen($_POST["message"]) > 2000) {
    echo "Message too long. Please shorten it.";
} 
else {
    $sql = "UPDATE chat SET message = '$message' WHERE username = '$name' AND userpassword = '$password'";
    mysqli_query($connect, $sql);
    if (mysqli_affected_rows($connect) == 0) {
        echo "No rows updated. Check your username and password or change the message.";
    } 
    else {
        echo "Message updated.";
    }
}
?>
