<?php
session_start();
if (!isset($_SESSION["RepID"])) {
    echo "<form class='route' id='goproject2index' action='project2index.html' method='get'></form>
    <script>alert('Please log in first.'); document.getElementById('goproject2index').submit();</script>";    
    exit();
}
include "connection.php";
$showBooking = false;

if (isset($_POST["verifyClient"])) {
    $firstName = mysqli_real_escape_string($connect, $_POST["firstName"]);
    $lastName = mysqli_real_escape_string($connect, $_POST["lastName"]);
    $clientID = mysqli_real_escape_string($connect, $_POST["clientID"]);

    $query = "SELECT * FROM Clients WHERE FirstName='$firstName' AND LastName='$lastName' AND ClientID='$clientID'";
    $result = mysqli_query($connect, $query);

    if (mysqli_num_rows($result) > 0) {
        $_SESSION["BookingClientID"] = $clientID;
        $showBooking = true;
    } else {
        echo "<form class='route' id='gobook' action='book.php' method='get'></form><form class='route' id='gocreate' action='create.php' method='get'></form>
        <script>
        if (confirm('CLIENT CANNOT BE FOUND. WOULD YOU LIKE TO RE-ENTER THE DATA? CHOOSE OK TO RE-ENTER THE DATA OR CANCEL TO BE REDIRECTED CREATE AN ACCOUNT FOR CLIENT.')) {
            document.getElementById('gobook').submit();
        } 
        else {
            document.getElementById('gocreate').submit();
        }
        </script>";
        exit();
    }
} elseif (isset($_POST["bookMove"]) && isset($_SESSION["BookingClientID"])) {
    $repID = mysqli_real_escape_string($connect, $_SESSION["RepID"]);
    $clientID = mysqli_real_escape_string($connect, $_SESSION["BookingClientID"]);
    $streetNumber = mysqli_real_escape_string($connect, $_POST["streetNumber"]);
    $streetName = mysqli_real_escape_string($connect, $_POST["streetName"]);
    $city = mysqli_real_escape_string($connect, $_POST["city"]);
    $state = mysqli_real_escape_string($connect, $_POST["state"]);
    $zipCode = mysqli_real_escape_string($connect, $_POST["zipCode"]);
    $movingDate = mysqli_real_escape_string($connect, $_POST["movingDate"]);
    $totalWeight = mysqli_real_escape_string($connect, $_POST["totalWeight"]);
    $miles = mysqli_real_escape_string($connect, $_POST["miles"]);
    $totalCost = mysqli_real_escape_string($connect, $_POST["totalCost"]);
    do {
        $movingID = rand(2000, 9999);
        $query = "SELECT * FROM MovingInformation WHERE MovingID='$movingID'";
        $result = mysqli_query($connect, $query);
    } while (mysqli_num_rows($result) > 0);

    $query = "INSERT INTO MovingInformation
    (MovingID, RepID, ClientID, StreetNumber, StreetName, City, State, ZipCode, MovingDate, TotalWeight, Miles, TotalCost)
    VALUES ('$movingID', '$repID', '$clientID', '$streetNumber', '$streetName', '$city', '$state', '$zipCode', '$movingDate', '$totalWeight', '$miles', '$totalCost')";

    if (mysqli_query($connect, $query)) {
        unset($_SESSION["BookingClientID"]);
        $_SESSION["NewMovingID"] = $movingID;
        $_SESSION["NewMovingClientID"] = $clientID;
        echo "<form class='route' id='goinstructions' action='instructions.php' method='get'></form>
          <form class='route' id='gobook' action='book.php' method='get'></form>
          <script>
        alert('Moving Event Booked. Your Moving ID is : $movingID');
        if (confirm('Would you like to give Moving Instructions?')) {
            document.getElementById('goinstructions').submit();
        } 
        else {
            document.getElementById('gobook').submit();
        }
        </script>";
    } else {
        echo  "<form class='route' id='gobook' action='book.php' method='get'></form>
          <script>alert('The move could not be booked. Please try again.'); document.getElementById('gobook').submit();</script>";
    }
    exit();
} 
else {
    unset($_SESSION["BookingClientID"]);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Moving On Up: Book a Moving Event</title>
    <link rel="stylesheet" href="style.css">
    <script>
        function validateClient() {
            var firstName = document.getElementById("clientFirstName");
            var lastName = document.getElementById("clientLastName");
            var clientID = document.getElementById("clientID");
            var namePattern = /^[A-Za-z]+([ '-][A-Za-z]+)*$/;

            if (!namePattern.test(firstName.value) || !namePattern.test(lastName.value)) {
                alert("Please enter a valid first and last name.");
                return false;
            }

            if (!/^[0-9]+$/.test(clientID.value) || clientID.value <= 0) {
                alert("Please enter a valid Client ID.");
                return false;
            }

            return true;
        }

        function validateMove() {
            var streetNumber = document.getElementById("streetNumber").value;
            var streetName = document.getElementById("streetName").value;
            var city = document.getElementById("city").value;
            var state = document.getElementById("state").value;
            var zipCode = document.getElementById("zipCode").value;
            var movingDate = document.getElementById("movingDate").value;
            var totalWeight = document.getElementById("totalWeight").value;
            var miles = document.getElementById("miles").value;
            var totalCost = document.getElementById("totalCost").value;
            var numberPattern = /^[0-9]+(\.[0-9]{1,2})?$/;
            var statePattern = /^(AL|AK|AZ|AR|CA|CO|CT|DE|DC|FL|GA|HI|ID|IL|IN|IA|KS|KY|LA|ME|MD|MA|MI|MN|MS|MO|MT|NE|NV|NH|NJ|NM|NY|NC|ND|OH|OK|OR|PA|RI|SC|SD|TN|TX|UT|VT|VA|WA|WV|WI|WY)$/;

            if (!/^[0-9]+$/.test(streetNumber) || streetNumber <= 0) {
                alert("Please enter a valid street number.");
                return false;
            }
            if (!/^[A-Za-z0-9][A-Za-z0-9 .'-]*$/.test(streetName.trim()) || !/^[A-Za-z][A-Za-z .'-]*$/.test(city.trim())) {
                alert("Please enter a street name and city.");
                return false;
            }
            if (!statePattern.test(state)) {
                alert("Please enter a valid two-letter state abbreviation in uppercase.");
                return false;
            }
            if (!/^[0-9]{5}$/.test(zipCode)) {
                alert("Please enter a five-digit ZIP code.");
                return false;
            }
            if (movingDate == "") {
                alert("Please enter a moving date.");
                return false;
            }
            if (!numberPattern.test(totalWeight) || totalWeight <= 0 || totalWeight > 99999999.99) {
                alert("Please enter a valid total weight.");
                return false;
            }
            if (!numberPattern.test(miles) || miles <= 0 || miles > 99999999.99) {
                alert("Please enter a valid distance.");
                return false;
            }
            if (!numberPattern.test(totalCost) || totalCost <= 0 || totalCost > 99999999.99) {
                alert("Please enter a valid total cost.");
                return false;
            }

            if (confirm("You are about to REQUEST a Moving Event. Are you sure you want to do so?")) {
                return true;
            } else {
                document.getElementById("backToBook").submit();
                return false;
            }
        }
    </script>
</head>
<body>
    <img id="background" src="images/background.png" alt="">
    <form class="route" id="backToBook" action="book.php" method="get"></form>
<?php include "navbar.php"; ?>

<?php if (!$showBooking) { ?>
    <form action="book.php" method="post" onsubmit="return validateClient()">
        <h1>Moving On Up: Verify Client Form</h1>
        <input type="hidden" name="verifyClient" value="yes">
        <p><label for="clientFirstName">Client's First Name:</label>
        <input type="text" id="clientFirstName" name="firstName"><span>REQUIRED</span></p>
        <p><label for="clientLastName">Client's Last Name:</label>
        <input type="text" id="clientLastName" name="lastName"><span>REQUIRED</span></p>
        <p><label for="clientID">Client's ID Number:</label>
        <input type="text" id="clientID" name="clientID"><span>REQUIRED</span></p>
        <input type="submit" value="Submit">
        <input type="reset" value="Reset">
    </form>
<?php } else { ?>
    <form action="book.php" method="post" onsubmit="return validateMove()">
        <h1>Moving On Up: Book A Moving Event Form</h1>
        <input type="hidden" name="bookMove" value="yes">
        <p><label for="movingDate">Date of Moving Event:</label>
        <input type="date" id="movingDate" name="movingDate"><span>REQUIRED</span></p>
        <p><label for="streetNumber">Delivery Street Number:</label>
        <input type="text" id="streetNumber" name="streetNumber"><span>REQUIRED</span></p>
        <p><label for="streetName">Delivery Street Name:</label>
        <input type="text" id="streetName" name="streetName"><span>REQUIRED</span></p>
        <p><label for="city">Delivery City:</label>
        <input type="text" id="city" name="city"><span>REQUIRED</span></p>
        <p><label for="state">Delivery State:</label>
        <input type="text" id="state" name="state" placeholder="NJ"><span>REQUIRED</span></p>
        <p><label for="zipCode">Delivery Zip Code:</label>
        <input type="text" id="zipCode" name="zipCode"><span>REQUIRED</span></p>
        <p><label for="totalWeight">Delivery Weight:</label>
        <input type="text" id="totalWeight" name="totalWeight"><span>REQUIRED</span></p>
        <p><label for="miles">Delivery Miles:</label>
        <input type="text" id="miles" name="miles"><span>REQUIRED</span></p>
        <p><label for="totalCost">Delivery Cost:</label>
        <input type="text" id="totalCost" name="totalCost"><span>REQUIRED</span></p>
        <input type="submit" value="Submit">
        <input type="reset" value="Reset">
    </form>
<?php } ?>

</body>
</html>
