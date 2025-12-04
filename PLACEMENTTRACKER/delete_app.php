<?php
// delete_app.php - very simple
session_start();
if (!isset($_SESSION['name'])) { header('Location: loginpage.php'); exit; }

$host='localhost'; $dbuser='root'; $dbpass=''; $dbname='placementtracker';
$conn = new mysqli($host,$dbuser,$dbpass,$dbname);
if ($conn->connect_error) die("DB error: ".$conn->connect_error);

$id = isset($_GET['id']) ? (int)$_GET['id'] : (isset($_POST['id']) ? (int)$_POST['id'] : 0);
$name = $_SESSION['name'];
$user_id = 0;
$res = $conn->query("SELECT id FROM users WHERE name='$name' LIMIT 1");
if ($res && $r = $res->fetch_assoc()) $user_id = $r['id'];

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $id > 0) {
    // delete reminders first (if any)
    $conn->query("DELETE FROM reminders WHERE application_id=$id");
    // delete application
    if ($conn->query("DELETE FROM applications WHERE id=$id AND user_id=$user_id")) {
        header("Location: view_applications.php");
        exit;
    } else {
        $msg = "Delete error: ".$conn->error;
    }
}

// fetch app for display
$app = null;
if ($user_id && $id > 0) {
    $r = $conn->query("SELECT company, role FROM applications WHERE id=$id AND user_id=$user_id LIMIT 1");
    if ($r) $app = $r->fetch_assoc();
}

$conn->close();
?>
<!doctype html>
<html>
    <head>
        <meta charset="utf-8">
        <title>Delete Application</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <center>
<a href="view_applications.php">Back to list</a><br><br></center>
<h2>Delete Application</h2>
<?php if ($msg) echo "<p style='color:red;'>$msg</p>"; ?>
<?php if (!$app): ?>
  <p>Application not found.</p>
<?php else: ?>
  <p>Are you sure you want to delete <b><?= htmlspecialchars($app['company']) ?> - <?= htmlspecialchars($app['role']) ?></b>?</p>
  <form method="post" action="">
    <input type="hidden" name="id" value="<?= $id ?>">
    <button type="submit">Yes - Delete</button>
    <a href="view_applications.php">Cancel</a>
  </form>
<?php endif; ?>
</body></html>
