<?php
session_start();
$servername = "localhost";
$username = "root"; // Your MySQL username
$password = ""; // Your MySQL password
$dbname = "placementtracker";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$loginError = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, name, password FROM users WHERE name = ? LIMIT 1");
    $stmt->bind_param('s', $name);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        if (password_verify($password, $row['password'])) {
            $_SESSION['name'] = $row['name'];
            $_SESSION['user_id'] = (int)$row['id'];
            $stmt->close();
            $conn->close();
            header("Location: dashboard.php");
            exit();
        } else {
            $loginError = "Invalid password!";
        }
        $stmt->close();
    } else {
        $stmt->close();
        $conn->close();
        header("Location: registration.php");
        exit();
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login Page</title>
    <link rel="stylesheet" href="style.css">
    <script>
    function validateLogin() {
    var name = document.getElementById("name").value;
    var password = document.getElementById("password").value;

    if (name == "") {
        alert("Username cannot be empty");
        return false;
    }

    if (password == "") {
        alert("Password cannot be empty");
        return false;
    }

    return true;
}
</script>
</head>
<body>
    <h2>Login</h2>
    <center>
        <fieldset>
    <form method="post" action="" onsubmit="return validateLogin()">
        <label for="name">Username:</label>
        <input type="text" name="name"id="name" required><br><br>
        <label for="password">Password:</label>
        <input type="password" name="password" id="password" required><br><br>

        <?php if ($loginError): ?>
          <p style="color:red;"><?= htmlspecialchars($loginError) ?></p>
        <?php endif; ?>

        <input type="submit" value="Login">
    </form>

    <br><br>
    <div>
        <p>Are you a new user? Register here first:</p>

        <a href="registration.php">REGISTER</a>
    </div>
</fieldset>
</center>
</body>
</html>
