<?php
$host = "localhost";
$user = "root";
$password = "";
$db = "eventmanagement"; // ✅ use eventmanagement DB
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
    <title>Add Event</title>
    <link rel="stylesheet" href="style.css"> <!-- external CSS -->
</head>
<body>
    <div class="container">
        <h2>➕ Add New Event</h2>
        <form method="POST" class="form">
            <label>Event Name</label>
            <input type="text" name="event_name" required>

            <label>Event Date</label>
            <input type="date" name="event_date" required>

            <label>Location</label>
            <input type="text" name="location" required>

            <button type="submit" class="btn">Add Event</button>
        </form>
        <p><a href="events.php" class="back-link">⬅ Back to Events</a></p>
    </div>
</body>
</html>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $event_name = $_POST["event_name"];
    $event_date = $_POST["event_date"];
    $location = $_POST["location"];

    $connection->query("INSERT INTO events(event_name, event_date, location) 
                        VALUES('$event_name', '$event_date', '$location')");

    header("location: events.php");
    exit;
}
?>
