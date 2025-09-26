<?php
$passengers = [
    ["name" => "Amit Kumar", "vip" => true, "age" => 34],
    ["name" => "Priya Singh", "vip" => false, "age" => 28],
    ["name" => "John Doe", "vip" => false, "age" => 45],
    ["name" => "Sara Ali", "vip" => true, "age" => 31],
    ["name" => "Ravi Patel", "vip" => false, "age" => 22],
];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newName = trim($_POST['name'] ?? '');
    $newAge = intval($_POST['age'] ?? 0);
    $newVip = isset($_POST['vip']) && $_POST['vip'] === 'on';
    if ($newName && $newAge > 0) {
        $passengers[] = ["name" => $newName, "vip" => $newVip, "age" => $newAge];
    }
}
$totalPassengers = count($passengers);
$vipCount = 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Passenger List | Christ Air</title>
    <link rel="stylesheet" href="style1.css">
    <style>
        .passenger-list { max-width: 600px; margin: 40px auto; background: #e3f6fd; border-radius: 16px; box-shadow: 0 2px 8px rgba(33,147,176,0.12); padding: 32px; }
        .vip { color: #2193b0; font-weight: bold; }
        .normal { color: #1565c0; }
    </style>
</head>
<body>
<a href="index.html" style="position:absolute;top:24px;left:24px;z-index:10;"><button class="action-btn" style="min-width:120px;">HOME</button></a>
<div class="passenger-list">
    <h2 style="text-align:center;">Passenger List</h2>
    <form method="post" style="margin-bottom:24px;">
        <label for="name">Name:</label>
        <input type="text" id="name" name="name" required>
        <label for="age">Age:</label>
        <input type="number" id="age" name="age" min="1" required>
        <label for="vip"><input type="checkbox" id="vip" name="vip"> VIP</label>
        <button type="submit" class="action-btn" style="margin-top:12px;">Add Passenger</button>
    </form>
    <ul style="font-size:1.2rem;">
    <?php
    foreach ($passengers as $p) {
        if ($p["vip"]) {
            echo "<li class='vip'>" . htmlspecialchars($p["name"]) . " (VIP, Age: " . $p["age"] . ")</li>";
            $vipCount++;
        } else {
            echo "<li class='normal'>" . htmlspecialchars($p["name"]) . " (Age: " . $p["age"] . ")</li>";
        }
    }
    ?>
    </ul>
    <hr>
    <p><strong>Total Passengers:</strong> <?= $totalPassengers ?></p>
    <p><strong>VIP Passengers:</strong> <?= $vipCount ?></p>
</div>
</body>
</html>
