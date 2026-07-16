<?php
session_start();

// User must login first
if (!isset($_SESSION['user_id'])) {
    header("Location: loginpage.php");
    exit();
}

// DB connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "placementtracker";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$user_id = (int)$_SESSION['user_id'];

// Fetch applications belonging to the user
$stmt = $conn->prepare("SELECT * FROM applications WHERE user_id=? ORDER BY event_date ASC");
$stmt->bind_param('i', $user_id);
$stmt->execute();
$result = $stmt->get_result();

?>

<!DOCTYPE html>
<html>
<head>
    <title>View Applications</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Your Applications</h2>

<center>
<a href="dashboard.php">Back to Dashboard</a>
<a href="add_app.php">Add New Application</a>
<br><br>

<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Company</th>
        <th>Role</th>
        <th>Apply Date</th>
        <th>Event Date</th>
        <th>Event Time</th>
        <th>Medium</th>
        <th>Location</th>
        <th>Status</th>
        <th>Notes</th>
        <th>Edit</th>
        <th>Delete</th>
    </tr>

    <?php
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>".htmlspecialchars($row['id'])."</td>";
            echo "<td>".htmlspecialchars($row['company'])."</td>";
            echo "<td>".htmlspecialchars($row['role'])."</td>";
            echo "<td>".htmlspecialchars($row['apply_date'])."</td>";
            echo "<td>".htmlspecialchars($row['event_date'])."</td>";
            echo "<td>".htmlspecialchars($row['event_time'])."</td>";
            echo "<td>".htmlspecialchars($row['medium'])."</td>";
            echo "<td>".htmlspecialchars($row['location'])."</td>";
            echo "<td>".htmlspecialchars($row['status'])."</td>";
            echo "<td>".htmlspecialchars($row['notes'])."</td>";

            echo "<td><a href='edit_app.php?id=".(int)$row['id']."'>Edit</a></td>";
            echo "<td><a href='delete_app.php?id=".(int)$row['id']."'>Delete</a></td>";

            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='12'>No applications found.</td></tr>";
    }
    $stmt->close();
    $conn->close();
    ?>

</table>
</center>
</body>
</html>
