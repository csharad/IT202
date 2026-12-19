<?php
session_start();
if (!isset($_SESSION["RepID"])) {
    echo "<form class='route' id='goproject2index' action='project2index.html' method='get'></form>
    <script>alert('Please log in first.'); document.getElementById('goproject2index').submit();</script>";
exit();
}

include "connection.php";

if (isset($_POST["createClient"])) {
    $firstName = $_POST["firstName"];
    $lastName = $_POST["lastName"];
    $clientID = $_POST["clientID"];
    $namePattern = "/^[A-Za-z]+([ '-][A-Za-z]+)*$/";
    if (!preg_match($namePattern, $firstName) || !preg_match($namePattern, $lastName) || !preg_match('/^[0-9]{1,9}$/', $clientID) || $clientID <= 0) {
        echo "<form class='route' id='gocreate' action='create.php' method='get'></form>
        <script>alert('Please enter valid client information.'); document.getElementById('gocreate').submit();</script>";
    exit();
    }

    $firstName = mysqli_real_escape_string($connect, $firstName);
    $lastName = mysqli_real_escape_string($connect, $lastName);
    $clientID = mysqli_real_escape_string($connect, $clientID);
    $query = "SELECT * FROM Clients WHERE ClientID='$clientID'";
    $result = mysqli_query($connect, $query);
    if (mysqli_num_rows($result) > 0) {
        echo "<form class='route' id='gocreate' action='create.php' method='get'></form>
        <script>alert('Client Already Has an Account'); document.getElementById('gocreate').submit();</script>";
    exit();
    }

    $query = "INSERT INTO Clients (ClientID, FirstName, LastName) VALUES ('$clientID', '$firstName', '$lastName')";
    if (mysqli_query($connect, $query)) {
        $_SESSION["NewClientID"] = $clientID;
        echo "<form class='route' id='goclientinformation' action='clientinformation.php' method='get'></form>
          <script>alert('Client Account Created. You will be redirected to a form to enter the Personal Information for the Client.'); document.getElementById('goclientinformation').submit();</script>";
    } else {
        echo "<form class='route' id='gocreate' action='create.php' method='get'></form>
          <script>alert('The client account could not be created.'); document.getElementById('gocreate').submit();</script>";
    }
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create a New Client Account</title>
    <link rel="stylesheet" href="style.css">
    <script>
        function validateNewClient() {
            var firstName = document.getElementById("firstName");
            var lastName = document.getElementById("lastName");
            var clientID = document.getElementById("clientID");
            var namePattern = /^[A-Za-z]+([ '-][A-Za-z]+)*$/;
            if (!namePattern.test(firstName.value)) {
                alert("Please enter a valid client first name.");
                firstName.focus();
                return false;
            }
            if (!namePattern.test(lastName.value)) {
                alert("Please enter a valid client last name.");
                lastName.focus();
                return false;
            }
            if (!/^[0-9]{1,9}$/.test(clientID.value) || clientID.value <= 0) {
                alert("Please enter a valid Client ID.");
                clientID.focus();
                return false;
            }
            return true;
        }
    </script>
</head>
<body>
<img id="background" src="images/background.png" alt="">

<?php include "navbar.php"; ?>

<form action="create.php" method="post" onsubmit="return validateNewClient()">
    <h1>Moving On Up: Create An Account</h1>
    <input type="hidden" name="createClient" value="yes">

    <p>
        <label for="firstName">Client's First Name:</label>
        <input type="text" id="firstName" name="firstName" placeholder="Example: John">
        <span>REQUIRED</span>
    </p>

    <p>
        <label for="lastName">Client's Last Name:</label>
        <input type="text" id="lastName" name="lastName" placeholder="Example: Doe">
        <span>REQUIRED</span>
    </p>

    <p>
        <label for="clientID">Client's ID Number:</label>
        <input type="text" id="clientID" name="clientID" placeholder="Example: 4982">
        <span>REQUIRED</span>
    </p>

    <input type="submit" value="Submit">
</form>

</body>
</html>
