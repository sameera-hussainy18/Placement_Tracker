<?php
// delete_app.php - very simple
session_start();
if (!isset($_SESSION['user_id'])) { header('Location: loginpage.php'); exit; }

$host='localhost'; $dbuser='root'; $dbpass=''; $dbname='placementtracker';
$conn = new mysqli($host,$dbuser,$dbpass,$dbname);
if ($conn->connect_error) die("DB error: ".$conn->connect_error);

$id = isset($_GET['id']) ? (int)$_GET['id'] : (isset($_POST['id']) ? (int)$_POST['id'] : 0);
$user_id = (int)$_SESSION['user_id'];

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $id > 0) {
    // delete reminders first (if any)
    $stmt = $conn->prepare("DELETE FROM reminders WHERE application_id=?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $stmt->close();

    // delete application
    $stmt = $conn->prepare("DELETE FROM applications WHERE id=? AND user_id=?");
    $stmt->bind_param('ii', $id, $user_id);
    if ($stmt->execute()) {
        $stmt->close();
        $conn->close();
        header("Location: view_applications.php");
        exit;
    } else {
        $msg = "Delete error: " . $stmt->error;
        $stmt->close();
    }
}

// fetch app for display
$app = null;
if ($id > 0) {
    $stmt = $conn->prepare("SELECT company, role FROM applications WHERE id=? AND user_id=? LIMIT 1");
    $stmt->bind_param('ii', $id, $user_id);
    $stmt->execute();
    $r = $stmt->get_result();
    $app = $r->fetch_assoc();
    $stmt->close();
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
<?php if ($msg) echo "<p style='color:red;'>" . htmlspecialchars($msg) . "</p>"; ?>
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
