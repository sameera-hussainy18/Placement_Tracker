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

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $password = $_POST['password'];
    
    $sql = "SELECT * FROM users WHERE name = '$name'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        //if (password_verify($password, $row['password'])) {
        if ($password == $row['password']) {
            $_SESSION['name'] = $name;
            header("Location: dashboard.php");
            exit();
        } else {
            echo "Invalid password!";
        }
    } else {
        echo "Invalid username!";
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
    var name = document.getElementBYId("name").value;
    var password = getElementBYId("password").value;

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

        <input type="submit" value="Login">
    </form>

    <br><br>
    <div>
        <p>Are you a new user? Register here first:</p>

     <form method="post" onsubmit="registration.php">
            <input type="submit" value="REGISTER">
    </form>
    </div>
</fieldset>
</center>
</body>
</html>
