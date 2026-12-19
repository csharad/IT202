<?php
session_start();
include("connection.php");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Account Search</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<img id="background" src="images/background.png" alt="">
<?php
if (!isset($_SESSION["RepID"]))
{
    echo "<form class='route' id='goproject2index' action='project2index.html' method='get'></form>
          <script>alert('Please log in first.');
          document.getElementById('goproject2index').submit();
          </script>";
}
else
{
    include("navbar.php");
    echo "<div id='account'><h1>Moving Company Representative's Account</h1>";
    $repID = mysqli_real_escape_string($connect, $_SESSION["RepID"]);
    $query = "SELECT
              R.FirstName AS RepFirstName, R.LastName AS RepLastName, R.RepID, R.Phone AS RepPhone, R.Email,
              C.FirstName AS ClientFirstName, C.LastName AS ClientLastName, C.ClientID,
              P.StreetNumber, P.StreetName, P.City,P.State, P.ZipCode, P.Phone AS ClientPhone,
              M.MovingID, M.StreetNumber AS NewStreetNumber, M.StreetName AS NewStreetName, M.City AS NewCity, M.State AS NewState, M.ZipCode AS NewZipCode, M.MovingDate, M.TotalWeight, M.Miles, M.TotalCost,
              S.Instructions
              FROM Representatives AS R INNER JOIN MovingInformation AS M ON R.RepID = M.RepID INNER JOIN Clients AS C ON M.ClientID = C.ClientID INNER JOIN ClientInformation 
              AS P ON C.ClientID = P.ClientID LEFT JOIN SpecialInstructions AS S ON M.MovingID = S.MovingID WHERE R.RepID = '$repID'";
    $result = mysqli_query($connect, $query);
    if ($result && mysqli_num_rows($result) > 0)
    {
        echo "<table><tr><th>Rep First Name</th><th>Rep Last Name</th><th>Rep ID</th><th>Rep Phone</th><th>Rep Email</th>
        <th>Client First Name</th><th>Client Last Name</th><th>Client ID</th>
        <th>Street Number</th><th>Street Name</th><th>City</th><th>State</th><th>ZIP Code</th>
        <th>Client Phone</th><th>Moving ID</th><th>New Street Number</th><th>New Street Name</th><th>New City</th><th>New State</th><th>New ZIP Code</th>
        <th>Moving Date</th><th>Total Weight</th><th>Miles</th><th>Total Cost</th><th>Special Instructions</th>
        </tr>";
        while ($row = mysqli_fetch_array($result))
        {
            echo "<tr>";
            echo "<td>" . $row["RepFirstName"] . "</td>";
            echo "<td>" . $row["RepLastName"] . "</td>";
            echo "<td>" . $row["RepID"] . "</td>";
            echo "<td>" . $row["RepPhone"] . "</td>";
            echo "<td>" . $row["Email"] . "</td>";
            echo "<td>" . $row["ClientFirstName"] . "</td>";
            echo "<td>" . $row["ClientLastName"] . "</td>";
            echo "<td>" . $row["ClientID"] . "</td>";
            echo "<td>" . $row["StreetNumber"] . "</td>";
            echo "<td>" . $row["StreetName"] . "</td>";
            echo "<td>" . $row["City"] . "</td>";
            echo "<td>" . $row["State"] . "</td>";
            echo "<td>" . $row["ZipCode"] . "</td>";
            echo "<td>" . $row["ClientPhone"] . "</td>";
            echo "<td>" . $row["MovingID"] . "</td>";
            echo "<td>" . $row["NewStreetNumber"] . "</td>";
            echo "<td>" . $row["NewStreetName"] . "</td>";
            echo "<td>" . $row["NewCity"] . "</td>";
            echo "<td>" . $row["NewState"] . "</td>";
            echo "<td>" . $row["NewZipCode"] . "</td>";
            echo "<td>" . $row["MovingDate"] . "</td>";
            echo "<td>" . $row["TotalWeight"] . "</td>";
            echo "<td>" . $row["Miles"] . "</td>";
            echo "<td>$" . $row["TotalCost"] . "</td>";
            echo "<td>" . $row["Instructions"] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    else { echo "<p>No moving records found.</p>"; }
    echo "</div>";
    mysqli_close($connect);
}
?>
</body>
</html>