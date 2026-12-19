<?php
session_start();
if (!isset($_SESSION["RepID"])) {
    echo "<form class='route' id='goproject2index' action='project2index.html' method='get'></form>
          <script>alert('Please log in first.'); document.getElementById('goproject2index').submit();</script>";
    exit();
}
include "connection.php";
$repID = mysqli_real_escape_string($connect, $_SESSION["RepID"]);
$clientID = "";
$movingID = "";
$showUpdate = false;

if (isset($_POST["checkUpdate"]) || isset($_POST["saveUpdate"])) {
    $clientID = mysqli_real_escape_string($connect, $_POST["clientID"]);
    $movingID = mysqli_real_escape_string($connect, $_POST["movingID"]);
} 
elseif (isset($_SESSION["UpdateClientID"]) && isset($_SESSION["UpdateMovingID"])) {
    $clientID = mysqli_real_escape_string($connect, $_SESSION["UpdateClientID"]);
    $movingID = mysqli_real_escape_string($connect, $_SESSION["UpdateMovingID"]);
    unset($_SESSION["UpdateClientID"]);
    unset($_SESSION["UpdateMovingID"]);
}

if ($clientID != "" && $movingID != "") {
    $query = "SELECT * FROM MovingInformation WHERE RepID='$repID' AND ClientID='$clientID' AND MovingID='$movingID'";
    $result = mysqli_query($connect, $query);
    if (mysqli_num_rows($result) == 0) {
        echo "<form class='route' id='goupdate' action='update.php' method='get'></form>
        <script>alert('MOVING INFORMATION CANNOT BE FOUND. RECHECK DATA ENTERED OTHERWISE YOU NEED TO MAKE SURE THE CLIENT HAS BOOK AN EVENT.'); document.getElementById('goupdate').submit();</script>";
        exit();
    }
    $row = mysqli_fetch_array($result);
    $clientID = $row["ClientID"];
    $movingID = $row["MovingID"];
    $query = "SELECT * FROM SpecialInstructions WHERE MovingID='$movingID'";
    $result = mysqli_query($connect, $query);
    if (mysqli_num_rows($result) == 0) {
        $_SESSION["NewMovingClientID"] = $clientID;
        $_SESSION["NewMovingID"] = $movingID;
        echo "<form class='route' id='goinstructions' action='instructions.php' method='get'></form>
        <script>alert('Special instructions do not exist for this moving event. You will be taken to the Special Instructions page.'); document.getElementById('goinstructions').submit();</script>";
        exit();
    }
    $row = mysqli_fetch_array($result);
    $existingInstructions = $row["Instructions"];
    $showUpdate = true;
    if (isset($_POST["saveUpdate"])) {
        $additionalInstructions = $_POST["additionalInstructions"];
        $updatedInstructions = $existingInstructions . " " . $additionalInstructions;
        if (!preg_match('/^[^<>]{1,1000}$/', $additionalInstructions) || !preg_match('/\S/', $additionalInstructions)) {
            echo "<script>alert('Please enter valid special instructions.');</script>";
        }   
        elseif (strlen($updatedInstructions) > 1000) {
            echo "<script>alert('The combined special instructions cannot exceed 1000 characters.');</script>";
        } 
        else {
            $updatedInstructions = mysqli_real_escape_string($connect, $updatedInstructions);
            $query = "UPDATE SpecialInstructions SET Instructions='$updatedInstructions' WHERE MovingID='$movingID'";
            if (mysqli_query($connect, $query)) {
                echo "<form class='route' id='goupdate' action='update.php' method='get'></form>
                <script>alert('Client Addition Services Updated.'); document.getElementById('goupdate').submit();</script>";
                exit();
            } 
            else {
                echo "<script>alert('The special instructions could not be updated.');</script>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Moving On Up: Update Special Instructions</title>
    <link rel="stylesheet" href="style.css">
    <script>
        function validateMove() {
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

        function validateUpdate() {
            var additionalInstructions = document.getElementById("additionalInstructions");
            if (additionalInstructions.value.trim() == "" || /[<>]/.test(additionalInstructions.value)) {
                alert("Please enter valid special instructions.");
                additionalInstructions.focus();
                return false;
            }
            return confirm("You are about to UPDATE the Special Instructions of the Client. Are you sure you want to do so?");
        }
    </script>
</head>
<body>
<img id="background" src="images/background.png" alt="">

<?php include "navbar.php"; ?>
<?php if (!$showUpdate) { ?>
    <form action="update.php" method="post" onsubmit="return validateMove()">
        <h1>Moving On Up: Verify Moving Event</h1>
        <input type="hidden" name="checkUpdate" value="yes">
        <p>
            <label for="clientID">Client ID:</label>
            <input type="text" id="clientID" name="clientID">
            <span>REQUIRED</span>
        </p>
        <p>
            <label for="movingID">Moving ID:</label>
            <input type="text" id="movingID" name="movingID">
            <span>REQUIRED</span>
        </p>
        <input type="submit" value="Submit">
        <input type="reset" value="Reset">
    </form>

<?php } else { ?>
    <form action="update.php" method="post" onsubmit="return validateUpdate()">
        <h1>Moving On Up: Update Special Instructions Form</h1>
        <input type="hidden" name="saveUpdate" value="yes">
        <input type="hidden" name="clientID" value="<?php echo $clientID; ?>">
        <input type="hidden" name="movingID" value="<?php echo $movingID; ?>">
        <p>
            <label for="additionalInstructions">Update Special Instructions Needed:</label>
            <input type="text" id="additionalInstructions" name="additionalInstructions" placeholder="Example: Extra Bubble Wrap and Boxes">
            <span>REQUIRED</span>
        </p>
        <input type="submit" value="Submit">
    </form>
<?php } ?>
</body>
</html>