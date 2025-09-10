<?php
include 'config.php';
if (!isset($_SESSION['username'])) { header('Location: login.php'); exit(); }
$username = $_SESSION['username'];

$stmt = $conn->prepare('SELECT image FROM users WHERE username = ?');
$stmt->bind_param('s', $username);
$stmt->execute();
$stmt->bind_result($img);
$stmt->fetch();
$stmt->close();

if (!empty($img) && file_exists(__DIR__ . '/uploads/' . $img)) {
    @unlink(__DIR__ . '/uploads/' . $img);
}

$stmt2 = $conn->prepare('DELETE FROM users WHERE username = ?');
$stmt2->bind_param('s', $username);
$stmt2->execute();
$stmt2->close();

session_destroy();
header('Location: register.php');
exit();
?>