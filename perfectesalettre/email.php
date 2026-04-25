<?php
$host     = "localhost";
$user     = "root";
$password = "";
$database = "esa_website";

$conn = mysqli_connect($host, $user, $password, $database);

$email = trim($_POST['email']);

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header("Location: index.php?status=invalid");
    exit;
}

$check = mysqli_query($conn, "SELECT id FROM emails WHERE email='$email'");
if (mysqli_num_rows($check) > 0) {
    header("Location: index.php?status=exists");
    exit;
}

$sql = "INSERT INTO emails (email) VALUES ('$email')";
if (mysqli_query($conn, $sql)) {
    header("Location: index.php?status=success");
} else {
    header("Location: index.php?status=error");
}

mysqli_close($conn);
?>