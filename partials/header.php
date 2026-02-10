<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<header class="main-header">
    <div class="logo-wrap">
        <img src="/HITTAPROJECT/assets/images/logohitta.png" alt="HITTA Logo" class="logo">
        <span class="brand-text">HITTA</span>
    </div>

    <nav class="top-nav">
        <?php if (isset($_SESSION['role'])): ?>
            <a href="/HITTAPROJECT/logout.php">Logout</a>
        <?php endif; ?>
    </nav>
</header>
