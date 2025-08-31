<?php
$host = "localhost";
$user = "root";
$password = "";
$db = "eventmanagement";
$connection = new mysqli($host, $user, $password, $db);

if ($connection->connect_error) {
    die("CONNECTION FAILED: " . $connection->connect_error);
}

$today = date("Y-m-d"); // ✅ real-time today's date
$data = $connection->query("SELECT * FROM events WHERE event_date < '$today'");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Completed Weddings</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>🌹 Completed Weddings</h1>
        <div class="top-links">
            <a class="btn" href="home.php">⬅ Back Home</a>
        </div>

        <table>
            <tr>
                <th>ID</th>
                <th>Event Name</th>
                <th>Date</th>
                <th>Location</th>
            </tr>
            <?php while ($row = $data->fetch_assoc()) { ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= $row['event_name'] ?></td>
                    <td><?= $row['event_date'] ?></td>
                    <td><?= $row['location'] ?></td>
                </tr>
            <?php } ?>
        </table>
    </div>
</body>
</html>
