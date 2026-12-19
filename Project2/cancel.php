<?php
session_start();
if (!isset($_SESSION["RepID"])) {
    echo "<form class='route' id='goproject2index' action='project2index.html' method='get'></form><script>alert('Please log in first.'); document.getElementById('goproject2index').submit();</script>";
    exit();
}

include "connection.php";
$repID = mysqli_real_escape_string($connect, $_SESSION["RepID"]);

if (isset($_POST["checkMove"])) {
    unset($_SESSION["CancelMovingID"]);
    unset($_SESSION["CancelClientID"]);

    $clientID = mysqli_real_escape_string($connect, $_POST["clientID"]);
    $movingID = mysqli_real_escape_string($connect, $_POST["movingID"]);
    $query = "SELECT * FROM MovingInformation WHERE RepID='$repID' AND ClientID='$clientID' AND MovingID='$movingID'";
    $result = mysqli_query($connect, $query);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_array($result);
        $_SESSION["CancelMovingID"] = $row["MovingID"];
        $_SESSION["CancelClientID"] = $row["ClientID"];
        echo "<form id='cancelConfirmation' action='cancel.php' method='post'>
              <input type='hidden' name='confirmCancellation' value='yes'>
              </form>";
        echo "<form class='route' id='gocancel' action='cancel.php' method='get'></form>
          <script>
        if (confirm('You are about to CANCEL this moving event. Canceling this moving event will also cancel any special instructions associated with the moving event. Are you sure you want to do so?')) {
            document.getElementById('cancelConfirmation').submit();
        } else {
            document.getElementById('gocancel').submit();
        }
        </script>";
    } else {
        echo "<form class='route' id='gocancel' action='cancel.php' method='get'></form>
        <script>alert('Moving ID Does not Exist for the Client. Please Check and Re-enter Moving ID.');
        document.getElementById('gocancel').submit();
        </script>";
    }
    exit();
} elseif (isset($_POST["confirmCancellation"]) && isset($_SESSION["CancelMovingID"]) && isset($_SESSION["CancelClientID"])) {
    $clientID = mysqli_real_escape_string($connect, $_SESSION["CancelClientID"]);
    $movingID = mysqli_real_escape_string($connect, $_SESSION["CancelMovingID"]);
     $query = "SELECT * FROM MovingInformation WHERE RepID='$repID' AND ClientID='$clientID' AND MovingID='$movingID'";
    $result = mysqli_query($connect, $query);
    if (mysqli_num_rows($result) > 0) {
        $query = "DELETE FROM SpecialInstructions WHERE MovingID='$movingID'";
        if (mysqli_query($connect, $query)) {
            $query = "DELETE FROM MovingInformation WHERE RepID='$repID' AND ClientID='$clientID' AND MovingID='$movingID'";
            if (mysqli_query($connect, $query)) {
                echo "<form class='route' id='gocancel' action='cancel.php' method='get'></form>
                <script>
                alert('Moving Event and Requested Instructions are Cancelled for Client ID : $clientID whose Moving Representative is : $repID and whose MovingID is : $movingID');
                document.getElementById('gocancel').submit();
                </script>";
            } else {
                echo "<form class='route' id='gocancel' action='cancel.php' method='get'></form>
                <script>alert('The moving event could not be cancelled.'); document.getElementById('gocancel').submit();</script>";
                }
        } else {
            echo "<form class='route' id='gocancel' action='cancel.php' method='get'></form>
          <script>alert('The special instructions could not be deleted.'); document.getElementById('gocancel').submit();</script>";
        }
    } else {
        echo "<form class='route' id='gocancel' action='cancel.php' method='get'></form>
        <script>alert('Moving ID Does not Exist for the Client. Please Check and Re-enter Moving ID.'); document.getElementById('gocancel').submit();</script>";
    }
    unset($_SESSION["CancelMovingID"]);
    unset($_SESSION["CancelClientID"]);
    exit();
} else {
    unset($_SESSION["CancelMovingID"]);
    unset($_SESSION["CancelClientID"]);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Moving On Up: Cancel a Moving Event</title>
    <link rel="stylesheet" href="style.css">
    <script>
        function validateCancel() {
            var clientID = document.getElementById("clientID");
            var movingID = document.getElementById("movingID");
            var idPattern = /^[0-9]{1,10}$/;
            if (!idPattern.test(clientID.value) || clientID.value <= 0) {
                alert("Please enter a valid Client ID.");
                clientID.focus();
                return false;
            }
            if (!idPattern.test(movingID.value) || movingID.value <= 0) {
                alert("Please enter a valid Moving ID.");
                movingID.focus();
                return false;
            }
            return true;
        }
    </script>
</head>
<body>
<img id="background" src="images/background.png" alt="">

<?php include "navbar.php"; ?>

<form action="cancel.php" method="post" onsubmit="return validateCancel()">
    <h1>Moving On Up: Cancel a Moving Event Form</h1>
    <input type="hidden" name="checkMove" value="yes">

    <p>
        <label for="clientID">Client ID:</label>
        <input type="text" id="clientID" name="clientID">
        <span>REQUIRED</span>
    </p>

    <p>
        <label for="movingID">Client Moving ID:</label>
        <input type="text" id="movingID" name="movingID">
        <span>REQUIRED</span>
    </p>

    <input type="submit" value="Submit">
    <input type="reset" value="Reset">
</form>

</body>
</html>
