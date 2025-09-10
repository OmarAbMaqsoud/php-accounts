<?php
include 'config.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];
$user_id = $_SESSION['user_id'];
$image = $_SESSION['image'];

$sql = "SELECT username, email, image FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($username, $email, $image);
$stmt->fetch();
$stmt->close();
?>

<?php include 'navbar.php'; ?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title> control panel</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-lg p-4 col-md-6 mx-auto text-center">
        <h3 class="mb-4">welcome to you <?php echo htmlspecialchars($username); ?>!</h3>

        <?php if (!empty($image) && file_exists("uploads/" . $image)): ?>
            <img src="uploads/<?php echo $image; ?>" class="rounded-circle mb-3" width="150" height="150" style="object-fit: cover;">
        <?php else: ?>
            <img src="https://via.placeholder.com/150" class="rounded-circle mb-3" width="150" height="150" style="object-fit: cover;">
        <?php endif; ?>

        <h5 class="text-muted">📧 <?php echo htmlspecialchars($email); ?></h5>

        <div class="d-grid gap-3 mt-4">
            <a href="edit_profile.php" class="btn btn-primary">✏️  edit account</a>
            <a href="delete_account.php" class="btn btn-danger" onclick="return confirm('are you sure about delete your account');">🗑️ delete account </a>
            <a href="logout.php" class="btn btn-secondary">🚪 logout </a>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
