<?php
session_start();
if (!isset($_SESSION["RepID"])) {
    echo "<form class='route' id='goproject2index' action='project2index.html' method='get'></form>
          <script>alert('Please log in first.'); document.getElementById('goproject2index').submit();</script>";
    exit();
}
if (!isset($_SESSION["NewClientID"])) {
    echo "<form class='route' id='gocreate' action='create.php' method='get'></form>
          <script>alert('Please create a client account first.'); document.getElementById('gocreate').submit();</script>";
    exit();
}

include "connection.php";
$clientID = mysqli_real_escape_string($connect, $_SESSION["NewClientID"]);

if (isset($_POST["createInformation"])) {
    $streetNumber = $_POST["streetNumber"];
    $streetName = $_POST["streetName"];
    $city = $_POST["city"];
    $state = $_POST["state"];
    $zipCode = $_POST["zipCode"];
    $phone = $_POST["phone"];
    $statePattern = '/^(AL|AK|AZ|AR|CA|CO|CT|DE|DC|FL|GA|HI|ID|IL|IN|IA|KS|KY|LA|ME|MD|MA|MI|MN|MS|MO|MT|NE|NV|NH|NJ|NM|NY|NC|ND|OH|OK|OR|PA|RI|SC|SD|TN|TX|UT|VT|VA|WA|WV|WI|WY)$/';
    if (!preg_match('/^[0-9]{1,9}$/', $streetNumber) || $streetNumber <= 0 || !preg_match("/^[A-Za-z0-9][A-Za-z0-9 .'-]*$/", $streetName) ||
        !preg_match("/^[A-Za-z][A-Za-z .'-]*$/", $city) || !preg_match($statePattern, $state) || !preg_match('/^[0-9]{5}$/', $zipCode) || !preg_match('/^[0-9]{10}$/', $phone)) {
        echo "<form class='route' id='goclientinformation' action='clientinformation.php' method='get'></form>
        <script>alert('Please enter valid client personal information.'); document.getElementById('goclientinformation').submit();</script>";
        exit();
    }

    $streetNumber = mysqli_real_escape_string($connect, $streetNumber);
    $streetName = mysqli_real_escape_string($connect, $streetName);
    $city = mysqli_real_escape_string($connect, $city);
    $state = mysqli_real_escape_string($connect, $state);
    $zipCode = mysqli_real_escape_string($connect, $zipCode);
    $phone = mysqli_real_escape_string($connect, $phone);

    $query = "SELECT * FROM ClientInformation WHERE ClientID='$clientID'";
    $result = mysqli_query($connect, $query);
    if (mysqli_num_rows($result) > 0) {
        echo "<form class='route' id='goclientinformation' action='clientinformation.php' method='get'></form>
          <script>alert('Client information already exists for this account.'); document.getElementById('goclientinformation').submit();</script>";
        exit();
    }

    $query = "INSERT INTO ClientInformation (ClientID, StreetNumber, StreetName, City, State, ZipCode, Phone) VALUES ('$clientID', '$streetNumber', '$streetName', '$city', '$state', '$zipCode', '$phone')";
    if (mysqli_query($connect, $query)) {
        echo "<form class='route' id='goclientinformation' action='clientinformation.php' method='get'></form>
          <script>alert('Client Information Record Created.'); document.getElementById('goclientinformation').submit();</script>";
    } else {
        echo "<form class='route' id='goclientinformation' action='clientinformation.php' method='get'></form>
          <script>alert('The client information record could not be created.'); document.getElementById('goclientinformation').submit();</script>";
    }
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Client Information Record</title>
    <link rel="stylesheet" href="style.css">
    <script>
        function validateClientInformation() {
            var streetNumber = document.getElementById("streetNumber");
            var streetName = document.getElementById("streetName");
            var city = document.getElementById("city");
            var state = document.getElementById("state");
            var zipCode = document.getElementById("zipCode");
            var phone = document.getElementById("phone");
            var statePattern = /^(AL|AK|AZ|AR|CA|CO|CT|DE|DC|FL|GA|HI|ID|IL|IN|IA|KS|KY|LA|ME|MD|MA|MI|MN|MS|MO|MT|NE|NV|NH|NJ|NM|NY|NC|ND|OH|OK|OR|PA|RI|SC|SD|TN|TX|UT|VT|VA|WA|WV|WI|WY)$/;

            if (!/^[0-9]{1,9}$/.test(streetNumber.value) || streetNumber.value <= 0) {
                alert("Please enter a valid street number.");
                streetNumber.focus();
                return false;
            }
            if (!/^[A-Za-z0-9][A-Za-z0-9 .'-]*$/.test(streetName.value)) {
                alert("Please enter a valid street name.");
                streetName.focus();
                return false;
            }
            if (!/^[A-Za-z][A-Za-z .'-]*$/.test(city.value)) {
                alert("Please enter a valid city.");
                city.focus();
                return false;
            }
            if (!statePattern.test(state.value)) {
                alert("Please enter a valid two-letter state abbreviation in uppercase.");
                state.focus();
                return false;
            }
            if (!/^[0-9]{5}$/.test(zipCode.value)) {
                alert("Please enter a valid five-digit ZIP code.");
                zipCode.focus();
                return false;
            }
            if (!/^([0-9]{10}|[0-9]{3}-[0-9]{3}-[0-9]{4})$/.test(phone.value)) {
                alert("Please enter a valid ten-digit phone number.");
                phone.focus();
                return false;
            }
            phone.value = phone.value.replace(/-/g, "");
            return true;
        }
    </script>
</head>
<body>
    <img id="background" src="images/background.png" alt="">

<?php include "navbar.php"; ?>

<form action="clientinformation.php" method="post" onsubmit="return validateClientInformation()">
    <h1>Moving On Up: Create Client Information Record Form</h1>
    <input type="hidden" name="createInformation" value="yes">

    <p>
        <label for="streetNumber">Client Street Number:</label>
        <input type="text" id="streetNumber" name="streetNumber" placeholder="1600">
        <span>REQUIRED</span>
    </p>

    <p>
        <label for="streetName">Client Street Name:</label>
        <input type="text" id="streetName" name="streetName">
        <span>REQUIRED</span>
    </p>

    <p>
        <label for="city">Client City:</label>
        <input type="text" id="city" name="city" placeholder="Newark">
        <span>REQUIRED</span>
    </p>

    <p>
        <label for="state">Client State:</label>
        <input type="text" id="state" name="state" placeholder="NJ">
        <span>REQUIRED</span>
    </p>

    <p>
        <label for="zipCode">Client Zip Code:</label>
        <input type="text" id="zipCode" name="zipCode" placeholder="07102">
        <span>REQUIRED</span>
    </p>

    <p>
        <label for="phone">Client Phone Number:</label>
        <input type="text" id="phone" name="phone" placeholder="555-555-5555">
        <span>REQUIRED</span>
    </p>

    <input type="submit" value="Submit">
</form>

</body>
</html>
