<?php
session_start();
include("connection.php");
if ($_SERVER["REQUEST_METHOD"] == "POST")
{
    unset($_SESSION["BookingClientID"]);
    unset($_SESSION["CancelClientID"]);
    unset($_SESSION["CancelMovingID"]);
    unset($_SESSION["InstructionClientID"]);
    unset($_SESSION["InstructionMovingID"]);
    unset($_SESSION["InstructionText"]);
    unset($_SESSION["NewClientID"]);
    unset($_SESSION["NewMovingClientID"]);
    unset($_SESSION["NewMovingID"]);
    unset($_SESSION["RepID"]);
    unset($_SESSION["UpdateClientID"]);
    unset($_SESSION["UpdateMovingID"]);
    $firstName = mysqli_real_escape_string($connect, $_POST["firstName"]);
    $lastName = mysqli_real_escape_string($connect, $_POST["lastName"]);
    $password = mysqli_real_escape_string($connect, $_POST["password"]);
    $repID = mysqli_real_escape_string($connect, $_POST["repID"]);
    $transaction = $_POST["transaction"];
    $query = "SELECT * FROM Representatives WHERE FirstName = '$firstName' AND LastName = '$lastName' AND Password = '$password' AND RepID = '$repID'";

    if (isset($_POST["confirmation"]))
    {
        $email = mysqli_real_escape_string($connect, $_POST["email"]);
        $query = $query . " AND Email = '$email'";
    }

    $result = mysqli_query($connect, $query);
    if ($result) {
        $row = mysqli_fetch_array($result);
    }
    if ($result && mysqli_num_rows($result) == 1 && $row["Password"] === $_POST["password"])
    {
        $_SESSION["RepID"] = $_POST["repID"];
        if ($transaction == "Search A Moving Company Representative's Account")
        {
            echo "<form class='route' id='gosearch' action='search.php' method='get'></form><script>document.getElementById('gosearch').submit();</script>";
        }
        else if ($transaction == "Book a Client's Moving Event")
        {
            echo "<form class='route' id='gobook' action='book.php' method='get'></form><script>document.getElementById('gobook').submit();</script>";
        }
        else if ($transaction == "Cancel A Client's Moving Event")
        {
            echo "<form class='route' id='gocancel' action='cancel.php' method='get'></form><script>document.getElementById('gocancel').submit();</script>";
        }
        else if ($transaction == "Special Instructions for the Move")
        {
            echo "<form class='route' id='goinstructions' action='instructions.php' method='get'></form><script>document.getElementById('goinstructions').submit();</script>";
        }
        else if ($transaction == "Update Special Instructions for Move")
        {
            echo "<form class='route' id='goupdate' action='update.php' method='get'></form><script>document.getElementById('goupdate').submit();</script>";
        }
        else if ($transaction == "Create A New Client Account")
        {
            echo "<form class='route' id='gocreate' action='create.php' method='get'></form><script>document.getElementById('gocreate').submit();</script>";
        }
    }
    else
    {
        echo "<form class='route' id='goproject2index' action='project2index.html' method='get'></form>
        <script>alert('Moving Company Representative account not found.');
        document.getElementById('goproject2index').submit();
        </script>";
    }
}
?>
