<?php
// view_app.php - very simple
session_start();
if (!isset($_SESSION['name'])) { header('Location: loginpage.php'); exit; }

$host='localhost'; $dbuser='root'; $dbpass=''; $dbname='placementtracker';
$conn = new mysqli($host,$dbuser,$dbpass,$dbname);
if ($conn->connect_error) die("DB error: ".$conn->connect_error);

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) { header('Location: view_applications.php'); exit; }

// find user id by session name
$user_id = 0;
$name = $_SESSION['name'];
$res = $conn->query("SELECT id FROM users WHERE name='$name' LIMIT 1");
if ($res && $r = $res->fetch_assoc()) $user_id = $r['id'];

$app = null;
if ($user_id) {
    $q = "SELECT * FROM applications WHERE id=$id AND user_id=$user_id LIMIT 1";
    $r = $conn->query($q);
    if ($r && $row = $r->fetch_assoc()) $app = $row;
}

$conn->close();
?>
<!doctype html>
<html>
    <head>
        <meta charset="utf-8">
        <title>View Application</title>
        <link rel="stylesheet" href="style.css">
</head>
<body>
<center>
<a href="view_applications.php">Back to list</a> 
<a href="dashboard.php">Dashboard</a><br><br>

<?php if (!$app): ?>
  <p>Application not found or permission denied.</p>
<?php else: ?>
  <h2><?= htmlspecialchars($app['company']) ?> — <?= htmlspecialchars($app['role']) ?></h2>
  <fieldset>
  <p><b>Apply Date:</b> <?= $app['apply_date'] ?></p>
  <p><b>Event Date:</b> <?= $app['event_date'] ?> <?= $app['event_time'] ?></p>
  <p><b>Medium:</b> <?= htmlspecialchars($app['medium']) ?></p>
  <p><b>Location:</b> <?= htmlspecialchars($app['location']) ?></p>
  <p><b>Status:</b> <?= htmlspecialchars($app['status']) ?></p>
  <p><b>Notes:</b><br><?= nl2br(htmlspecialchars($app['notes'])) ?></p>
  <p>
    <a href="edit_app.php?id=<?= $app['id'] ?>">Edit</a> 
    <a href="delete_app.php?id=<?= $app['id'] ?>">Delete</a>
  </p>

<?php endif; ?>
</fieldset>
</center>
</body></html>
