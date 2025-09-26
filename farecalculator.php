<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flight Fare Calculator</title>
    <link rel="stylesheet" href="style1.css">
</head>
<body>
</body>
<div style="text-align:center;margin-top:32px;">
    <img src="images/airplane.gif" alt="Airplane" style="width:120px;height:auto;box-shadow:0 2px 12px rgba(33,147,176,0.12);border-radius:16px;">
</div>
<section>
<?php
echo "<h2>Flight Fare Calculator</h2>";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $flightName = htmlspecialchars($_POST['flightName']);
    $baseFare = floatval($_POST['baseFare']);
    $numPassengers = intval($_POST['numPassengers']);

    echo "<div class='info-box'>";
    echo "<strong>Flight:</strong> $flightName <br>";
    echo "<strong>Base Fare per passenger:</strong> ₹$baseFare <br>";
    echo "<strong>Number of passengers:</strong> $numPassengers <br><br>";

    $totalFare = $baseFare * $numPassengers;

    if ($numPassengers > 3) {
        $discount = 0.10 * $totalFare;
        $totalFare -= $discount;
        echo "<span style='color:#1565c0;'>Discount Applied: ₹$discount (for group booking)</span> <br>";
    } else {
        echo "<span style='color:#1565c0;'>No discount applied</span> <br>";
    }
    echo "</div>";

    echo "<h3>Fare Breakdown:</h3>";
    echo "<ul>";
    for ($i = 1; $i <= $numPassengers; $i++) {
        echo "<li>Passenger $i Fare: ₹$baseFare</li>";
    }
    echo "</ul>";

    echo "<br><strong style='font-size:1.5rem;color:#2193b0;'>Total Fare: ₹$totalFare</strong>";
    echo '<br><br><a class="action-btn" href="farecalculator.php">Calculate Again</a>';
} else {
?>
    <form method="post" action="farecalculator.php">
        <label for="flightName">Flight Name:</label><br>
        <input type="text" id="flightName" name="flightName" required><br><br>

        <label for="baseFare">Base Fare per passenger (₹):</label><br>
        <input type="number" id="baseFare" name="baseFare" required min="0" step="0.01"><br><br>

        <label for="numPassengers">Number of Passengers:</label><br>
        <input type="number" id="numPassengers" name="numPassengers" required min="1"><br><br>

        <button type="submit" class="action-btn">Calculate Fare</button>
    </form>
<?php
}
?>
</section>
</body>
</body>
</html>
