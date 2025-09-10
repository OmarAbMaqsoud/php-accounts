<?php
include 'config.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = "";

$sql = "SELECT username, email, image FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($username, $email, $current_image);
$stmt->fetch();
$stmt->close();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_username = trim($_POST['username']);
    $new_email = trim($_POST['email']);
    $new_password = trim($_POST['password']);
    $image_name = $current_image;

    if (!empty($_FILES['image']['name'])) {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $image_name = time() . "_" . basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $image_name;

        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            if (!empty($current_image) && file_exists("uploads/" . $current_image)) {
                unlink("uploads/" . $current_image); 
            }
        } else {
            $message = "<div class='alert alert-danger'>failed upload photo</div>";
        }
    }

    if (!empty($new_password)) {
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $sql = "UPDATE users SET username=?, email=?, password=?, image=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssi", $new_username, $new_email, $hashed_password, $image_name, $user_id);
    } else {
        $sql = "UPDATE users SET username=?, email=?, image=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssi", $new_username, $new_email, $image_name, $user_id);
    }

    if ($stmt->execute()) {
        $_SESSION['username'] = $new_username;
        $_SESSION['image'] = $image_name;
        $message = "<div class='alert alert-success text-center'>Data updated successfully</div>";
    } else {
        $message = "<div class='alert alert-danger'>An error occurred while updating!</div>";
    }

    $stmt->close();
}
?>

<?php include 'navbar.php'; ?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>edit account</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-lg p-4 col-md-6 mx-auto">
        <h3 class="text-center mb-4">✏️ edit account</h3>

        <?php echo $message; ?>

        <form method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label"> user name</label>
                <input type="text" name="username" class="form-control" value="<?php echo htmlspecialchars($username); ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">email </label>
                <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($email); ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">new password (bmzagg)</label></label>
                <input type="password" name="password" class="form-control" placeholder="  leave it if you doesnt want change password  ">
            </div>

            <div class="mb-3 text-center">
                <label class="form-label d-block"> current photo</label>
                <?php if (!empty($current_image) && file_exists("uploads/" . $current_image)): ?>
                    <img src="uploads/<?php echo $current_image; ?>" class="rounded-circle mb-3" width="120" height="120" style="object-fit: cover;">
                <?php else: ?>
                    <img src="https://via.placeholder.com/120" class="rounded-circle mb-3" width="120" height="120" style="object-fit: cover;">
                <?php endif; ?>
                <input type="file" name="image" class="form-control">
            </div>

            <button type="submit" class="btn btn-primary w-100">💾 save changes </button>
            <a href="dashboard.php" class="btn btn-secondary w-100 mt-3">🔙 back to dash board </a>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
