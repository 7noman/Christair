<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $passengerName = $_POST['pname'];
    $flightNo = $_POST['fno'];
    header("Location: bookingsuccess.php?pname=" . urlencode($passengerName) . "&fno=" . urlencode($flightNo));
    exit();
} 
else if (isset($_GET['searchfno'])) {
    $searchNo = $_GET['searchfno'];
    header("Location: flightsearch.php?searchfno=" . urlencode($searchNo));
    exit();
}
else {
    ?>
    <div style="max-width:600px;margin:40px auto;font-family:Arial,sans-serif;">
        <div style="padding:20px;border:1px solid #ddd;border-radius:10px;box-shadow:0 4px 8px rgba(0,0,0,0.1);margin-bottom:30px;">
            <h2 style="color:#2c3e50;text-align:center;">✈️ Book Your Flight (POST)</h2>
            <form method="POST" action="bookflight.php" style="margin-top:20px;">
                <label>Passenger Name:</label><br>
                <input type="text" name="pname" required style="width:100%;padding:10px;margin:8px 0;border:1px solid #ccc;border-radius:6px;"><br>

                <label>Flight Number:</label><br>
                <input type="text" name="fno" required style="width:100%;padding:10px;margin:8px 0;border:1px solid #ccc;border-radius:6px;"><br>

                <input type="submit" value="Book Flight" style="width:100%;padding:12px;background:#27ae60;color:white;border:none;border-radius:6px;cursor:pointer;font-size:16px;">
            </form>
        </div>

        <div style="padding:20px;border:1px solid #ddd;border-radius:10px;box-shadow:0 4px 8px rgba(0,0,0,0.1);">
            <h2 style="color:#2c3e50;text-align:center;">🔍 Search Flight (GET)</h2>
            <form method="GET" action="bookflight.php" style="margin-top:20px;">
                <label>Enter Flight Number:</label><br>
                <input type="text" name="searchfno" style="width:100%;padding:10px;margin:8px 0;border:1px solid #ccc;border-radius:6px;"><br>

                <input type="submit" value="Search" style="width:100%;padding:12px;background:#2980b9;color:white;border:none;border-radius:6px;cursor:pointer;font-size:16px;">
            </form>
        </div>
    </div>
    <?php
}
?>
