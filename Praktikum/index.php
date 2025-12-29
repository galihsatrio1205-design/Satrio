<?php
session_start();
require 'config.php';

if (empty($_SESSION["id"])) {
    header("Location: login.php");
    exit;
}

$id = $_SESSION["id"];
$query  = "SELECT * FROM tb_user WHERE id = $id";
$result = mysqli_query($conn, $query);
$row    = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Index</title>
</head>
<body>

    <h1>Welcome <?php echo htmlspecialchars($row["username"]); ?></h1>
    <a href="logout.php">Logout</a>

</body>
</html>
