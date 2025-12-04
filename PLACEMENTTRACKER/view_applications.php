<?php
session_start();

// User must login first
if (!isset($_SESSION['name'])) {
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

// Get logged-in user ID
$user_name = $_SESSION['name'];
$user_id = 0;

$sql = "SELECT id FROM users WHERE name='$user_name' LIMIT 1";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $user_id = $row['id'];
}

// Fetch applications belonging to the user
$sql = "SELECT * FROM applications WHERE user_id='$user_id' ORDER BY event_date ASC";
$result = $conn->query($sql);

$conn->close();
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
            echo "<td>".$row['id']."</td>";
            echo "<td>".$row['company']."</td>";
            echo "<td>".$row['role']."</td>";
            echo "<td>".$row['apply_date']."</td>";
            echo "<td>".$row['event_date']."</td>";
            echo "<td>".$row['event_time']."</td>";
            echo "<td>".$row['medium']."</td>";
            echo "<td>".$row['location']."</td>";
            echo "<td>".$row['status']."</td>";
            echo "<td>".$row['notes']."</td>";

            // Edit page (you can create later)
            echo "<td><a href='edit_app.php?id=".$row['id']."'>Edit</a></td>";

            // Delete page (you can create later)
            echo "<td><a href='delete_app.php?id=".$row['id']."'>Delete</a></td>";

            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='12'>No applications found.</td></tr>";
    }
    ?>

</table>
</center>
</body>
</html>
