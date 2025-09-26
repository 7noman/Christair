<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "FLIGHT";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT flight_id, airline_name, flight_number, departure_location, arrival_location, departure_datetime, arrival_datetime FROM FLIGHTCHART";
$result = $conn->query($sql);

?>
<!DOCTYPE html>
<html>
<head>
    <title>Flight Chart</title>
    <link rel="stylesheet" href="flight_connection.css">
</head>
<body>

    <div class="flight-container">
        <h2>Christ Airlines - Flight Schedule</h2>
        <table>
            <tr>
                <th>Flight ID</th>
                <th>Airline</th>
                <th>Flight No.</th>
                <th>Departure</th>
                <th>Arrival</th>
                <th>Departure Time</th>
                <th>Arrival Time</th>
            </tr>
            <?php
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $row["flight_id"] . "</td>";
                    echo "<td>" . $row["airline_name"] . "</td>";
                    echo "<td>" . $row["flight_number"] . "</td>";
                    echo "<td>" . $row["departure_location"] . "</td>";
                    echo "<td>" . $row["arrival_location"] . "</td>";
                    echo "<td>" . $row["departure_datetime"] . "</td>";
                    echo "<td>" . $row["arrival_datetime"] . "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='7'>No flights found</td></tr>";
            }
$sql = "UPDATE FLIGHTCHART
        SET arrival_location = 'Indira Gandhi Int''l Airport'
        WHERE flight_number = 'CA101'";

if ($conn->query($sql) === TRUE) {
    echo "Update successful: Flight CA101 destination has been updated.";
} else {
    echo "Error updating record: " . $conn->error;
}
$sql = "UPDATE FLIGHTCHART
        SET arrival_location = 'Indira Gandhi Int''l Airport'
        WHERE flight_number = 'CA101'";

if ($conn->query($sql) === TRUE) {
    echo "Update successful: Flight CA101 destination has been updated.";
} else {
    echo "Error updating record: " . $conn->error;
}
$sql = "UPDATE FLIGHTCHART
        SET airline_name = 'Christ Airlines Express'
        WHERE departure_location = 'Bengaluru'";
        $conn->query($sql);
$affected_rows = $conn->affected_rows;
if ($affected_rows > 0) {
    echo "Update successful: " . $affected_rows . " flights from Bengaluru have been rebranded.";
} else {
    echo "No records were updated or an error occurred: " . $conn->error;
}
            $conn->close();
            ?>
        </table>
    </div>

</body>
</html>