<?php
session_start();

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "placementtracker";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $passwordHash = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param('sss', $name, $email, $passwordHash);

    if ($stmt->execute()) {
        $stmt->close();
        $conn->close();
        echo "Registration successful!";
        sleep(5);
        header("Location: loginpage.php");
        exit();
    } else {
        $message = "Error: " . $stmt->error;
        $stmt->close();
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Registration Page</title>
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
    <h2>Registration</h2>
    <?php if ($message !== ""): ?>
      <center><p style="color:red;"><?= htmlspecialchars($message) ?></p></center>
    <?php endif; ?>
    <center>
        <fieldset>
    <form method="post" action="" onsubmit="return validateLogin()">
        <label for="name">Name:</label>
        <input type="text" name="name" id="name" required><br><br>

        <label for="email">Email:</label>
        <input type="email" name="email" id="email" required><br><br>

        <label for="password">Password:</label>
        <input type="text" name="password" id="password" required><br><br>

        <input type="submit" value="Register">
    </form>

</fieldset>
</center>
</body>
</html>
