<?php
$host = "localhost";
$user = "root";
$password = "";
$db = "eventmanagement"; // ✅ use your event DB
$connection = new mysqli($host, $user, $password, $db);

if ($connection->connect_error) {
    die("CONNECTION FAILED: " . $connection->connect_error);
}

$id = $_GET['id']; // ✅ lowercase 'id' to match update.php & index.php
$connection->query("DELETE FROM events WHERE id=$id");

header("location: events.php");
exit;
?>
