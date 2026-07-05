<?php
require "config.php";

if(isset($_POST['register'])){
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if(empty($username) || empty($password)){
        $error = "Fill all fields";
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
        $stmt->execute([$username, $hash]);

        header("Location: Login.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta name="color-scheme" content="dark">
<style>
body {
    background: black;
    color: white;
    text-align: center;
    font-family: Arial;
}

input {
    padding: 8px;
    margin: 5px;
}

button {
    padding: 8px 15px;
    background: green;
    color: white;
    border: none;
}
</style>
</head>
<body>

<h1>Register</h1>

<?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
<?php if(isset($success)) echo "<p style='color:lightgreen;'>$success</p>"; ?>

<form method="POST">
    <input type="text" name="username" placeholder="Username"><br>
    <input type="password" name="password" placeholder="Password"><br>
    <button name="register">Register</button>
</form>

</body>
</html>