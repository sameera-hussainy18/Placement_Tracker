<?php
session_start();

// Only logged-in users can access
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

// Get logged in user ID using name
$user_name = $_SESSION['name'];
$user_id = 0;

$sql = "SELECT id FROM users WHERE name='$user_name' LIMIT 1";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $user_id = $row['id'];
}

$message = "";

// When form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $company = $_POST['company'];
    $role = $_POST['role'];
    $apply_date = $_POST['apply_date'];
    $event_date = $_POST['event_date'];
    $event_time = $_POST['event_time'];
    $medium = $_POST['medium'];
    $location = $_POST['location'];
    $status = $_POST['status'];
    $notes = $_POST['notes'];

    // Insert query
    $sql = "INSERT INTO applications (user_id, company, role, apply_date, event_date, event_time, medium, location, status, notes)
            VALUES ('$user_id', '$company', '$role', '$apply_date', '$event_date', '$event_time', '$medium', '$location', '$status', '$notes')";

    if ($conn->query($sql) === TRUE) {
        $message = "Application added successfully!";
    } else {
        $message = "Error: " . $conn->error;
    }

}

$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Application</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Add New Application</h2>

<?php 
if ($message != "") {
    echo "<p><b>$message</b></p>";
}
?>
<center>
        <fieldset>
<form method="post" action="">

    Company: <input type="text" name="company"><br><br>

    Role: <input type="text" name="role"><br><br>

    Apply Date: <input type="date" name="apply_date"><br><br>

    Event Date: <input type="date" name="event_date"><br><br>

    Event Time: <input type="time" name="event_time"><br><br>

    Medium: <input type="text" name="medium"><br><br>

    Location: <input type="text" name="location"><br><br>

    Status:
    <select name="status">
        <option value="Applied">Applied</option>
        <option value="Shortlisted">Shortlisted</option>
        <option value="Rejected">Rejected</option>
        <option value="Interview Completed">Interview Completed</option>
        <option value="Offer Received">Offer Received</option>
    </select>
    <br><br>

    Notes: <br>
    <textarea name="notes" rows="4" cols="40"></textarea><br><br>

    <input type="submit" value="Save Application">

</form>
</fieldset>
</center>

<br>
<a href="dashboard.php">Back to Dashboard</a>

</body>
</html>
