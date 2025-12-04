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

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$password')";

    if ($conn->query($sql) === TRUE) {
        echo "Registration successful!";
        sleep(5);
        header("Location: loginpage.php");
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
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
    <h2>Registration</h2>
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
