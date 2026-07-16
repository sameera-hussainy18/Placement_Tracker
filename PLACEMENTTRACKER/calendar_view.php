<?php
// calendar_view.php - very simple grouped list
session_start();
if (!isset($_SESSION['user_id'])) { header('Location: loginpage.php'); exit; }

$host='localhost'; $dbuser='root'; $dbpass=''; $dbname='placementtracker';
$conn = new mysqli($host,$dbuser,$dbpass,$dbname);
if ($conn->connect_error) die("DB error: ".$conn->connect_error);

$user_id = (int)$_SESSION['user_id'];

// month/year from GET or default
$month = isset($_GET['m']) ? (int)$_GET['m'] : (int)date('n');
$year  = isset($_GET['y']) ? (int)$_GET['y'] : (int)date('Y');
$start = sprintf('%04d-%02d-01', $year, $month);
$end = date('Y-m-d', strtotime("$start +1 month -1 day"));

$events = [];
$stmt = $conn->prepare("SELECT id, company, role, event_date, event_time FROM applications WHERE user_id=? AND event_date BETWEEN ? AND ? ORDER BY event_date, event_time");
$stmt->bind_param('iss', $user_id, $start, $end);
$stmt->execute();
$r = $stmt->get_result();
while ($row = $r->fetch_assoc()) {
    $d = $row['event_date'];
    if (!isset($events[$d])) $events[$d] = [];
    $events[$d][] = $row;
}
$stmt->close();
$conn->close();
?>
<!doctype html>
<html>
    <head>
        <meta charset="utf-8">
        <title>Calendar View</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <center>

<a href="dashboard.php">Dashboard</a>
<a href="view_applications.php">All Applications</a><br><br>
<h2>Events for <?= htmlspecialchars("$month/$year") ?></h2>
<fieldset>
<form method="get" action="">
  Month: <input type="number" name="m" value="<?= $month ?>" min="1" max="12">
  Year: <input type="number" name="y" value="<?= $year ?>" min="2000" max="2100">
  <button type="submit">Go</button>
</form>
</fieldset>
</center>

<?php if (empty($events)): ?>
  <p>No events this month.</p>
<?php else: ?>
  <?php foreach ($events as $date => $rows): ?>
    <h3><?= htmlspecialchars($date) ?></h3>
    <ul>
      <?php foreach ($rows as $e): ?>
        <li><?= htmlspecialchars($e['company']) ?> — <?= htmlspecialchars($e['role']) ?> (<?= htmlspecialchars($e['event_time']) ?>) — <a href="view_app.php?id=<?= (int)$e['id'] ?>">View</a></li>
      <?php endforeach; ?>
    </ul>
  <?php endforeach; ?>
<?php endif; ?>
</body></html>
