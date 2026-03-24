<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<nav class="navbar navbar-expand-lg fixed-top modern-navbar">
    <div class="container-fluid">
        <a class="navbar-brand d-flex align-items-center">
            <img src="image/uni.png" class="logo me-2" alt="logo">
            <span class="brand-text">Myanmar Future University</span>
        </a>

        <button class="navbar-toggler" 
                type="button" 
                data-bs-toggle="collapse" 
                data-bs-target="#navbarNav" 
                aria-controls="navbarNav" 
                aria-expanded="false" 
                aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item">
                    <a class="nav-link" href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="about.php">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="courses.php">Courses</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="product.php">Products</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="contact.php">Contact</a>
                </li>
            </ul>
            
            <div class="d-lg-flex align-items-center">
                <?php if (isset($_SESSION['user'])): ?>
                    <span class="user-text me-2"><?php echo $_SESSION['user']; ?></span>
                    <a href="logout.php" class="nav-btn logout">Logout</a>
                <?php else: ?>
                    <a href="login.php" class="nav-btn login">Login</a>
                <?php endif; ?>
            </div>
        </div>

    </div>
</nav>