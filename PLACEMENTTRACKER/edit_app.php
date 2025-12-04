<?php
// edit_app.php - very simple
session_start();
if (!isset($_SESSION['name'])) { header('Location: loginpage.php'); exit; }

$host='localhost'; $dbuser='root'; $dbpass=''; $dbname='placementtracker';
$conn = new mysqli($host,$dbuser,$dbpass,$dbname);
if ($conn->connect_error) die("DB error: ".$conn->connect_error);

$id = isset($_GET['id']) ? (int)$_GET['id'] : (isset($_POST['id']) ? (int)$_POST['id'] : 0);
if ($id <= 0) { header('Location: view_applications.php'); exit; }

// user id
$user_id = 0;
$name = $_SESSION['name'];
$res = $conn->query("SELECT id FROM users WHERE name='$name' LIMIT 1");
if ($res && $r = $res->fetch_assoc()) $user_id = $r['id'];

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // read POST (no client-side validation)
    $company = $_POST['company'];
    $role = $_POST['role'];
    $apply_date = $_POST['apply_date'];
    $event_date = $_POST['event_date'];
    $event_time = $_POST['event_time'];
    $medium = $_POST['medium'];
    $location = $_POST['location'];
    $status = $_POST['status'];
    $notes = $_POST['notes'];

    // update
    $sql = "UPDATE applications SET
            company='$company', role='$role', apply_date='$apply_date',
            event_date='$event_date', event_time='$event_time',
            medium='$medium', location='$location', status='$status', notes='$notes'
            WHERE id=$id AND user_id=$user_id";
    if ($conn->query($sql) === TRUE) {
        header("Location: view_app.php?id=$id");
        exit;
    } else {
        $msg = "Update error: " . $conn->error;
    }
}

// fetch current values
$app = null;
if ($user_id) {
    $r = $conn->query("SELECT * FROM applications WHERE id=$id AND user_id=$user_id LIMIT 1");
    if ($r) $app = $r->fetch_assoc();
}

$conn->close();
?>
<!doctype html>
<html>
    <head>
    <meta charset="utf-8">
<title>Edit Application</title><link rel="stylesheet" href="style.css">
</head>
<body>
    <center>
<a href="view_app.php?id=<?= $id ?>">Back</a>
<a href="dashboard.php">Dashboard</a><br><br>
</center>
<h2>Edit Application</h2>
<?php if ($msg) echo "<p style='color:red;'>$msg</p>"; ?>
<?php if (!$app): ?>
  <p>Not found.</p>
<?php else: ?>
<form method="post" action="">
  <input type="hidden" name="id" value="<?= $app['id'] ?>">
  Company: <input type="text" name="company" value="<?= htmlspecialchars($app['company']) ?>"><br><br>
  Role: <input type="text" name="role" value="<?= htmlspecialchars($app['role']) ?>"><br><br>
  Apply date: <input type="date" name="apply_date" value="<?= $app['apply_date'] ?>"><br><br>
  Event date: <input type="date" name="event_date" value="<?= $app['event_date'] ?>"><br><br>
  Event time: <input type="time" name="event_time" value="<?= $app['event_time'] ?>"><br><br>
  Medium: <input type="text" name="medium" value="<?= htmlspecialchars($app['medium']) ?>"><br><br>
  Location: <input type="text" name="location" value="<?= htmlspecialchars($app['location']) ?>"><br><br>
  Status: 
  <select name="status">
    <option value="applied" <?= $app['status']=='applied'?'selected':'' ?>>applied</option>
    <option value="shortlisted" <?= $app['status']=='shortlisted'?'selected':'' ?>>shortlisted</option>
    <option value="rejected" <?= $app['status']=='rejected'?'selected':'' ?>>rejected</option>
    <option value="interview_done" <?= $app['status']=='interview_done'?'selected':'' ?>>interview_done</option>
    <option value="offer" <?= $app['status']=='offer'?'selected':'' ?>>offer</option>
  </select>
  <br><br>
  Notes:<br>
  <textarea name="notes" rows="5" cols="40"><?= htmlspecialchars($app['notes']) ?></textarea><br><br>
  <button type="submit">Save</button>
</form>
<?php endif; ?>
</body></html>
