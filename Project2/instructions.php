<?php
session_start();
if (!isset($_SESSION["RepID"])) {
   echo "<form class='route' id='goproject2index' action='project2index.html' method='get'></form>
        <script>alert('Please log in first.'); document.getElementById('goproject2index').submit();</script>";
    exit();
}

include "connection.php";
$repID = mysqli_real_escape_string($connect, $_SESSION["RepID"]);

if (isset($_POST["checkInstructions"])) {
    unset($_SESSION["InstructionMovingID"]);
    unset($_SESSION["InstructionClientID"]);
    unset($_SESSION["InstructionText"]);
    $clientID = mysqli_real_escape_string($connect, $_POST["clientID"]);
    $movingID = mysqli_real_escape_string($connect, $_POST["movingID"]);
    $instructions = $_POST["instructions"];

    if (!preg_match('/^[0-9]+$/', $clientID) || !preg_match('/^[0-9]+$/', $movingID) || !preg_match('/^[^<>]{1,1000}$/', $instructions) || !preg_match('/\S/', $instructions)) {
        echo  "<form class='route' id='goinstructions' action='instructions.php' method='get'></form>
          <script>alert('Please enter valid information.'); document.getElementById('goinstructions').submit();</script>";
        exit();
    }

    $query = "SELECT * FROM MovingInformation WHERE RepID='$repID' AND ClientID='$clientID' AND MovingID='$movingID'";
    $result = mysqli_query($connect, $query);
    if (mysqli_num_rows($result) == 0) {
        echo "<form class='route' id='goinstructions' action='instructions.php' method='get'></form>
        <script>alert('MOVING INFORMATION CANNOT BE FOUND. RECHECK DATA ENTERED OTHERWISE YOU NEED TO MAKE SURE THE CLIENT HAS BOOK AN EVENT.'); document.getElementById('goinstructions').submit();</script>";
        exit();
    }
    $row = mysqli_fetch_array($result);
    $movingID = $row["MovingID"];
    $clientID = $row["ClientID"];
    $query = "SELECT * FROM SpecialInstructions WHERE MovingID='$movingID'";
    $result = mysqli_query($connect, $query);

    if (mysqli_num_rows($result) > 0) {
        $_SESSION["UpdateMovingID"] = $movingID;
        $_SESSION["UpdateClientID"] = $clientID;
        echo "<form class='route' id='goupdate' action='update.php' method='get'></form>
          <script>alert('SPECIAL INSTRUCTIONS ALREADY EXIST. YOU WILL BE RE-ROUTED TO UPDATE PAGE'); document.getElementById('goupdate').submit();</script>";
        exit();
    }
    $_SESSION["InstructionMovingID"] = $movingID;
    $_SESSION["InstructionClientID"] = $clientID;
    $_SESSION["InstructionText"] = $instructions;
    echo "<form id='instructionConfirmation' action='instructions.php' method='post'>
          <input type='hidden' name='confirmInstructions' value='yes'>
          </form>";
    echo "<form class='route' id='goinstructions' action='instructions.php' method='get'></form>
          <script>
    if (confirm('You are about to REQUEST Special Instructions for your Client. Are you sure you want to do so?')) {
        document.getElementById('instructionConfirmation').submit();
    } else {
        document.getElementById('goinstructions').submit();
    }
    </script>";
    exit();
} 
elseif (isset($_POST["confirmInstructions"]) && isset($_SESSION["InstructionMovingID"]) && isset($_SESSION["InstructionClientID"]) && isset($_SESSION["InstructionText"])) {
    $movingID = mysqli_real_escape_string($connect, $_SESSION["InstructionMovingID"]);
    $clientID = mysqli_real_escape_string($connect, $_SESSION["InstructionClientID"]);
    $instructions = mysqli_real_escape_string($connect, $_SESSION["InstructionText"]);
    $query = "SELECT * FROM MovingInformation WHERE RepID='$repID' AND ClientID='$clientID' AND MovingID='$movingID'";
    $result = mysqli_query($connect, $query);
    if (mysqli_num_rows($result) > 0) {
        $query = "SELECT * FROM SpecialInstructions WHERE MovingID='$movingID'";
        $result = mysqli_query($connect, $query);
        if (mysqli_num_rows($result) == 0) {
            $query = "INSERT INTO SpecialInstructions (MovingID, Instructions) VALUES ('$movingID', '$instructions')";
            if (mysqli_query($connect, $query)) {
                echo "<form class='route' id='goinstructions' action='instructions.php' method='get'></form>
          <script>alert('Special Instructions were added to your Moving Event.'); document.getElementById('goinstructions').submit();</script>";
            } else {
                echo "<form class='route' id='goinstructions' action='instructions.php' method='get'></form>
          <script>alert('Special instructions could not be added.'); document.getElementById('goinstructions').submit();</script>";
            }
        } else {
            $_SESSION["UpdateMovingID"] = $movingID;
            $_SESSION["UpdateClientID"] = $clientID;
            echo "<form class='route' id='goupdate' action='update.php' method='get'></form>
          <script>alert('SPECIAL INSTRUCTIONS ALREADY EXIST. YOU WILL BE RE-ROUTED TO UPDATE PAGE'); document.getElementById('goupdate').submit();</script>";
        }
    } else { echo "<form class='route' id='goinstructions' action='instructions.php' method='get'></form>
          <script>alert('MOVING INFORMATION CANNOT BE FOUND. RECHECK DATA ENTERED OTHERWISE YOU NEED TO MAKE SURE THE CLIENT HAS BOOK AN EVENT.'); document.getElementById('goinstructions').submit();</script>"; }
    unset($_SESSION["InstructionMovingID"]);
    unset($_SESSION["InstructionClientID"]);
    unset($_SESSION["InstructionText"]);
    exit();
} 
    else {
    unset($_SESSION["InstructionMovingID"]);
    unset($_SESSION["InstructionClientID"]);
    unset($_SESSION["InstructionText"]);
}
$clientID = "";
$movingID = "";

if (isset($_SESSION["NewMovingID"]) && isset($_SESSION["NewMovingClientID"])) {
    $movingID = $_SESSION["NewMovingID"];
    $clientID = $_SESSION["NewMovingClientID"];
    unset($_SESSION["NewMovingID"]);
    unset($_SESSION["NewMovingClientID"]);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Special Instructions for the Move</title>
    <link rel="stylesheet" href="style.css">
    <style>
        textarea {
            width: 100%;
            box-sizing: border-box;
            background-color: #F0F5EB;
            color: #3E2B23;
            font-family: Arial, sans-serif;
            font-size: 12px;
            border: solid 1px #3E2B23;
            border-radius: 4px;
            padding: 6px;
            margin-top: 4px;
        }
    </style>
    <script>
        function validateInstructions() {
            var clientID = document.getElementById("clientID");
            var movingID = document.getElementById("movingID");
            var instructions = document.getElementById("instructions");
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
            if (instructions.value.trim() == "" || /[<>]/.test(instructions.value)) {
                alert("Please enter valid special instructions in plain text.");
                instructions.focus();
                return false;
            }
            return true;
        }
    </script>
</head>
<body>
<img id="background" src="images/background.png" alt="">
<?php include "navbar.php"; ?>

<form action="instructions.php" method="post" onsubmit="return validateInstructions()">
    <h1>Moving On Up: Request Special Instructions Form</h1>
    <input type="hidden" name="checkInstructions" value="yes">

    <p>
        <label for="clientID">Client ID:</label>
        <input type="text" id="clientID" name="clientID" value="<?php echo $clientID; ?>">
        <span>REQUIRED</span>
    </p>

    <p>
        <label for="movingID">Moving ID:</label>
        <input type="text" id="movingID" name="movingID" value="<?php echo $movingID; ?>">
        <span>REQUIRED</span>
    </p>

    <p>
        <label for="instructions">Special Instructions:</label>
        <textarea id="instructions" name="instructions" rows="5"></textarea>
        <span>REQUIRED</span>
    </p>

    <input type="submit" value="Submit">
    <input type="reset" value="Reset">
</form>

</body>
</html>
