<?php
$pname = $_GET['pname'] ?? 'Guest';
$fno = $_GET['fno'] ?? 'N/A';
?>
<div style="max-width:500px;margin:50px auto;font-family:Arial,sans-serif;padding:20px;border:1px solid #ddd;border-radius:10px;box-shadow:0 4px 8px rgba(0,0,0,0.1);text-align:center;">
    <h2 style="color:#2c3e50;">✅ Booking Confirmed</h2>
    <p><strong>Passenger Name:</strong> <?= htmlspecialchars($pname) ?></p>
    <p><strong>Flight Number:</strong> <?= htmlspecialchars($fno) ?></p>
    <a href="bookflight.php" style="display:inline-block;margin-top:15px;padding:10px 20px;background:#3498db;color:white;text-decoration:none;border-radius:6px;">Book Another</a>
</div>
