<?php
// 1. Define variables
$userName = "Alex";
$currentHour = date("H"); // Gets the current 24-hour time (00 to 23)

// 2. Simple conditional logic (Greeting based on time)
if ($currentHour < 12) {
    $greeting = "Good morning";
} elseif ($currentHour < 18) {
    $greeting = "Good afternoon";
} else {
    $greeting = "Good evening";
}

// 3. An associative array (key-value pairs)
$userStats = [
    "Role" => "Developer",
    "Language" => "PHP",
    "Status" => "Active"
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PHP</title>
    <style>
        body { font-family: sans-serif; background: #f4f4f9; padding: 20px; }
        .card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); max-width: 400px; }
        ul { padding-left: 20px; }
    </style>
</head>
<body>

    <div class="card">
        <!-- 4. Outputting variables safely using htmlspecialchars -->
        <h1><?php echo htmlspecialchars($greeting) . ", " . htmlspecialchars($userName) . "!"; ?></h1>
        
        <p>Here is your current profile status:</p>
        
        <ul>
            <!-- 5. Looping through the array to build a list -->
            <?php foreach ($userStats as $label => $value): ?>
                <li><strong><?php echo htmlspecialchars($label); ?>:</strong> <?php echo htmlspecialchars($value); ?></li>
            <?php endforeach; ?>
        </ul>
    </div>

</body>
</html>