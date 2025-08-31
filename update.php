<?php
$host = "localhost";
$user = "root";
$password = "";
$db = "eventmanagement"; // ✅ event DB
$connection = new mysqli($host, $user, $password, $db);

if ($connection->connect_error) {
    die("CONNECTION FAILED: " . $connection->connect_error);
}

$id = $_GET['id']; // ✅ lowercase 'id' to match index.php link
$row = $connection->query("SELECT * FROM events WHERE id=$id")->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Event</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>✏️ Update Event</h2>
        <form method="POST" class="form">
            <label>Event Name</label>
            <input type="text" name="event_name" value="<?= $row['event_name'] ?>" required>

            <label>Event Date</label>
            <input type="date" name="event_date" value="<?= $row['event_date'] ?>" required>

            <label>Location</label>
            <input type="text" name="location" value="<?= $row['location'] ?>" required>

            <button type="submit" class="btn">Update Event</button>
        </form>
        <p><a href="index.php" class="back-link">⬅ Back to Events</a></p>
    </div>
</body>
</html>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $event_name = $_POST["event_name"];
    $event_date = $_POST["event_date"];
    $location   = $_POST["location"];

    $connection->query("UPDATE events 
                        SET event_name='$event_name', event_date='$event_date', location='$location' 
                        WHERE id=$id");

    header("location: events.php");
    exit;
}
?>
