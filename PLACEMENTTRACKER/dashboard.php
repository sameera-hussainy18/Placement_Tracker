<?php
// dashboard.php - minimal, no styles
session_start();

// Redirect to login if not logged in
if (!isset($_SESSION['name']) && !isset($_SESSION['user_id'])) {
    header('Location: loginpage.php');
    exit;
}

// DB config - adjust if needed
$host = 'localhost';
$dbuser = 'root';
$dbpass = '';
$dbname = 'placementtracker';

// connect
$mysqli = new mysqli($host, $dbuser, $dbpass, $dbname);
if ($mysqli->connect_error) {
    die("DB connection failed: " . $mysqli->connect_error);
}

// resolve user id and display name
$displayName = $_SESSION['name'] ?? 'User';
$userId = $_SESSION['user_id'] ?? null;
if (!$userId && !empty($_SESSION['name'])) {
    $tmpName = $_SESSION['name'];
    $stmt = $mysqli->prepare("SELECT id, name FROM users WHERE name = ? OR email = ? LIMIT 1");
    if ($stmt) {
        $stmt->bind_param('ss', $tmpName, $tmpName);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($row = $res->fetch_assoc()) {
            $userId = (int)$row['id'];
            if (!empty($row['name'])) $displayName = $row['name'];
        }
        $stmt->close();
    }
}

// helper to check table exists
function table_exists($mysqli, $table) {
    $t = $mysqli->real_escape_string($table);
    $res = $mysqli->query("SHOW TABLES LIKE '{$t}'");
    return $res && $res->num_rows > 0;
}

// -------- Status summary counts --------
$counts = [
    'total'=>0,
    'applied'=>0,
    'shortlisted'=>0,
    'interview'=>0,
    'offer'=>0,
    'rejected'=>0
];

if ($userId && table_exists($mysqli,'applications')) {
    // total
    $stmt = $mysqli->prepare("SELECT COUNT(*) as c FROM applications WHERE user_id = ?");
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $res = $stmt->get_result();
    $row = $res->fetch_assoc(); $counts['total'] = $row['c'] ?? 0;
    $stmt->close();

    // counts by status
    $statuses = ['applied','shortlisted','interview_done','offer','rejected'];
    foreach ($statuses as $s) {
        $stmt = $mysqli->prepare("SELECT COUNT(*) as c FROM applications WHERE user_id = ? AND status = ?");
        $stmt->bind_param('is', $userId, $s);
        $stmt->execute();
        $res = $stmt->get_result();
        $r = $res->fetch_assoc();
        $val = (int)($r['c'] ?? 0);
        if ($s === 'applied') $counts['applied'] = $val;
        if ($s === 'shortlisted') $counts['shortlisted'] = $val;
        if ($s === 'interview_done') $counts['interview'] = $val;
        if ($s === 'offer') $counts['offer'] = $val;
        if ($s === 'rejected') $counts['rejected'] = $val;
        $stmt->close();
    }
}

// -------- Upcoming events (next 10) --------
$upcoming = [];
if ($userId && table_exists($mysqli,'applications')) {
    $sql = "SELECT id, company, role, event_date, event_time, status
            FROM applications
            WHERE user_id = ? AND event_date IS NOT NULL AND event_date >= CURDATE()
            ORDER BY event_date ASC, event_time ASC
            LIMIT 10";
    $stmt = $mysqli->prepare($sql);
    if ($stmt) {
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $res = $stmt->get_result();
        while ($r = $res->fetch_assoc()) $upcoming[] = $r;
        $stmt->close();
    }
}

// -------- Reminders for Today & Tomorrow --------
$reminders_today = [];
$reminders_tomorrow = [];
if ($userId && table_exists($mysqli,'reminders') && table_exists($mysqli,'applications')) {
    // today
    $today = date('Y-m-d');
    $stmt = $mysqli->prepare("SELECT r.id AS rid, r.remind_time, a.company, a.role, a.event_date
                              FROM reminders r
                              JOIN applications a ON r.application_id = a.id
                              WHERE a.user_id = ? AND r.remind_on = ?
                              ORDER BY r.remind_time ASC");
    $stmt->bind_param('is', $userId, $today);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($r = $res->fetch_assoc()) $reminders_today[] = $r;
    $stmt->close();

    // tomorrow
    $tom = date('Y-m-d', strtotime('+1 day'));
    $stmt = $mysqli->prepare("SELECT r.id AS rid, r.remind_time, a.company, a.role, a.event_date
                              FROM reminders r
                              JOIN applications a ON r.application_id = a.id
                              WHERE a.user_id = ? AND r.remind_on = ?
                              ORDER BY r.remind_time ASC");
    $stmt->bind_param('is', $userId, $tom);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($r = $res->fetch_assoc()) $reminders_tomorrow[] = $r;
    $stmt->close();
}

// -------- Latest attachments (if attachments stored in applications.attachment) --------
$attachments = [];
if ($userId && table_exists($mysqli,'applications')) {
    $stmt = $mysqli->prepare("SELECT id, attachment, company, role, created_at
                              FROM applications
                              WHERE user_id = ? AND attachment IS NOT NULL AND attachment <> ''
                              ORDER BY created_at DESC LIMIT 5");
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($r = $res->fetch_assoc()) $attachments[] = $r;
    $stmt->close();
}

// handle simple search by company (full page submit)
$search_company = trim($_GET['q'] ?? '');
$search_results = [];
if ($userId && $search_company !== '' && table_exists($mysqli,'applications')) {
    $like = "%{$search_company}%";
    $stmt = $mysqli->prepare("SELECT id, company, role, event_date, status FROM applications WHERE user_id = ? AND company LIKE ? ORDER BY event_date ASC");
    $stmt->bind_param('is', $userId, $like);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($r = $res->fetch_assoc()) $search_results[] = $r;
    $stmt->close();
}

?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Dashboard</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Welcome, <?= htmlspecialchars($displayName) ?></h2>
<p>Today: <?= date('Y-m-d') ?></p> 

<!-- Quick actions -->
 <center>
<p>
  <a href="add_app.php">Add New Application</a> 
  <a href="view_applications.php">View All Applications</a> 
  <a href="calendar_view.php">Calendar</a>
</p>

<!-- Search -->
 
        <fieldset>
<form method="get" action="">
  <label>Search by company: <input type="search" name="q" value="<?= htmlspecialchars($search_company) ?>"></label>
  <button type="submit">Search</button>
  <?php if ($search_company !== ''): ?>
    <a href="dashboard.php">Clear</a>
  <?php endif; ?>
</form>
</fieldset>
  </center>
  


<?php if ($search_company !== ''): ?>
  <h3>Search results for "<?= htmlspecialchars($search_company) ?>"</h3>
  <?php if (empty($search_results)): ?>
    <p>No results found.</p>
  <?php else: ?>
    <table border="1" cellpadding="6" cellspacing="0">
      <thead><tr><th>Company</th><th>Role</th><th>Event Date</th><th>Status</th><th>Action</th></tr></thead>
      <tbody>
        <?php foreach ($search_results as $s): ?>
          <tr>
            <td><?= htmlspecialchars($s['company']) ?></td>
            <td><?= htmlspecialchars($s['role']) ?></td>
            <td><?= htmlspecialchars($s['event_date']) ?></td>
            <td><?= htmlspecialchars($s['status']) ?></td>
            <td><a href="edit_app.php?id=<?= $s['id'] ?>">Edit</a></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
<?php endif; ?>

<!-- Status summary -->
<h3>Status Summary</h3>
<?php if (!$userId || !table_exists($mysqli,'applications')): ?>
  <p>No application data available. Add applications using the link above.</p>
<?php else: ?>
  <ul>
    <li>Total applications: <?= (int)$counts['total'] ?></li>
    <li>Applied: <?= (int)$counts['applied'] ?></li>
    <li>Shortlisted: <?= (int)$counts['shortlisted'] ?></li>
    <li>Interviews (done): <?= (int)$counts['interview'] ?></li>
    <li>Offers: <?= (int)$counts['offer'] ?></li>
    <li>Rejected: <?= (int)$counts['rejected'] ?></li>
  </ul>
<?php endif; ?>

<!-- Upcoming events -->
<h3>Upcoming Events</h3>
<center>
<?php if (empty($upcoming)): ?>
  <p>No upcoming events found.</p>
<?php else: ?>
  <table border="1" cellpadding="6" cellspacing="0">
    <thead><tr><th>Company</th><th>Role</th><th>Event Date</th><th>Event Time</th><th>Status</th><th>Action</th></tr></thead>
    <tbody>
      <?php foreach ($upcoming as $a): ?>
        <tr>
          <td><?= htmlspecialchars($a['company']) ?></td>
          <td><?= htmlspecialchars($a['role']) ?></td>
          <td><?= htmlspecialchars($a['event_date']) ?></td>
          <td><?= htmlspecialchars($a['event_time']) ?></td>
          <td><?= htmlspecialchars($a['status']) ?></td>
          <td>
            <a href="view_app.php?id=<?= $a['id'] ?>">View</a> |
            <a href="edit_app.php?id=<?= $a['id'] ?>">Edit</a>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
<?php endif; ?>
      </center>
<!-- Reminders -->
<h3>Reminders</h3>
<h4>Today</h4>
<?php if (empty($reminders_today)): ?>
  <p>No reminders for today.</p>
<?php else: ?>
  <ul>
    <?php foreach ($reminders_today as $r): ?>
      <li><?= htmlspecialchars($r['company']) ?> - <?= htmlspecialchars($r['role']) ?> at <?= htmlspecialchars($r['remind_time']) ?></li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>

<h4>Tomorrow</h4>
<?php if (empty($reminders_tomorrow)): ?>
  <p>No reminders for tomorrow.</p>
<?php else: ?>
  <ul>
    <?php foreach ($reminders_tomorrow as $r): ?>
      <li><?= htmlspecialchars($r['company']) ?> - <?= htmlspecialchars($r['role']) ?> on <?= htmlspecialchars($r['event_date']) ?> at <?= htmlspecialchars($r['remind_time']) ?></li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>

<!-- Attachments -->
<h3>Latest Attachments</h3>
<?php if (empty($attachments)): ?>
  <p>No attachments found.</p>
<?php else: ?>
  <ul>
    <?php foreach ($attachments as $att): ?>
      <li>
        <?php
          $fname = $att['attachment'];
          // if attachments are stored as URLs or relative paths, link them
          if (filter_var($fname, FILTER_VALIDATE_URL) || file_exists(__DIR__ . '/' . $fname)) {
              echo '<a href="' . htmlspecialchars($fname) . '" target="_blank">' . htmlspecialchars(basename($fname)) . '</a>';
          } else {
              echo htmlspecialchars(basename($fname));
          }
        ?>
         — <?= htmlspecialchars($att['company'] . ' / ' . $att['role']) ?>
      </li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>
<center>
<a href="logout.php">LOGOUT</a>
        </center>
</body>
</html>
