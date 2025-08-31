<?php
$host = "localhost";
$user = "root";
$password = "";
$db = "eventmanagement";
$connection = new mysqli($host, $user, $password, $db);

if ($connection->connect_error) {
    die("CONNECTION FAILED: " . $connection->connect_error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Events</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>📅 All Events</h1>
        <div class="top-links">
            <a class="btn" href="create.php">➕ Add Event</a>
            <a class="btn" href="home.php">⬅ Back to Home</a>
        </div>

        <table>
            <tr>
                <th>ID</th>
                <th>Event Name</th>
                <th>Date</th>
                <th>Location</th>
                <th>Action</th>
            </tr>
            <?php
            $data = $connection->query("SELECT * FROM events");

            while ($row = $data->fetch_assoc()) {
                echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['event_name']}</td>
                    <td>{$row['event_date']}</td>
                    <td>{$row['location']}</td>
                    <td>
                        <a class='edit-btn' href='update.php?id={$row['id']}'>✏️ Edit</a>
                        <a class='delete-btn' href='delete.php?id={$row['id']}'>🗑 Delete</a>
                    </td>
                </tr>";
            }
            ?>
        </table>
    </div>
</body>
</html>
