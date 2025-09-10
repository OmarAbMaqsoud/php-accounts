<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container">
    <a class="navbar-brand fw-bold" href="dashboard.php">omar website to simle php crud accounts</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <?php if(isset($_SESSION['username'])): ?>
            <li class="nav-item">
            <a class="nav-link" href="dashboard.php">🏠 main</a>
            </li>
            <li class="nav-item">
            <a class="nav-link" href="edit_profile.php">✏️ edit account </a>
            </li>
            <li class="nav-item">
            <a class="nav-link text-danger" href="delete_account.php" onclick="return confirm('are your sure about delete account')">🗑️ delete account </a>
            </li>
            <li class="nav-item">
            <a class="nav-link" href="logout.php">🚪  logout</a>
            </li>
        <?php else: ?>
            <li class="nav-item">
            <a class="nav-link" href="login.php">🔑 login </a>
            </li>
            <li class="nav-item">
            <a class="nav-link" href="register.php">📝 create account </a>
            </li>
        <?php endif; ?>
        </ul>

        <?php if(isset($_SESSION['username'])): ?>
        <div class="d-flex align-items-center">
            <?php if(isset($_SESSION['image']) && !empty($_SESSION['image']) && file_exists(__DIR__."/uploads/".$_SESSION['image'])): ?>
            <img src="uploads/<?php echo htmlspecialchars($_SESSION['image']); ?>" class="rounded-circle me-2" width="40" height="40" alt="avatar">
            <?php else: ?>
            <div class="rounded-circle bg-light d-flex align-items-center justify-content-center me-2" style="width:40px;height:40px;font-weight:bold;color:#555;">?</div>
            <?php endif; ?>
            <span class="fw-bold text-white"><?php echo htmlspecialchars($_SESSION['username']); ?></span>
        </div>
        <?php endif; ?>
    </div>
    </div>
</nav>
