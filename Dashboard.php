<?php
session_start();
require "config.php";

if(!isset($_SESSION['user_id'])){
    header("Location: Login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if(isset($_POST['add'])){
    $note = trim($_POST['note']);

    if(!empty($note)){
        $stmt = $conn->prepare("INSERT INTO notes (user_id, content) VALUES (?, ?)");
        $stmt->execute([$user_id, $note]);
    }
}

if(isset($_GET['delete'])){
    $id = (int)$_GET['delete']; // تأمين

    $stmt = $conn->prepare("DELETE FROM notes WHERE id = ? AND user_id = ?");
    $stmt->execute([$id, $user_id]);
}

$stmt = $conn->prepare("SELECT * FROM notes WHERE user_id = ?");
$stmt->execute([$user_id]);
$notes = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
<meta name="color-scheme" content="dark">
<style>
html, body {
    margin: 0;
    padding: 0;
    height: 100%;
}

body {
    font-family: Arial;
    background: #000000;
    text-align: center;
}

input {
    padding: 10px;
    width: 200px;
}

button {
    padding: 10px;
    background: blue;
    color: white;
    border: none;
}

a {
    color: red;
    text-decoration: none;
}

h2, h3 {
    color: #ffffff;
}
</style>
</head>

<body>

<h2>Welcome <?php echo $_SESSION['user']; ?></h2>

<a href="Logout.php">Logout</a>

<h3>Add Note</h3>
<form method="POST">
  <input type="text" name="note" placeholder="Write note">
  <button name="add">Add</button>
</form>

<h3>Your Notes</h3>

<?php
foreach($notes as $n){
    echo htmlspecialchars($n['content']) . " <a href='?delete=".$n['id']."'>[Delete]</a><br>";
}
?>

</body>
</html>