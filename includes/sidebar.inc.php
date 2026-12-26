<?php
// Proveri dali korisnikot e najaven i dali ima admin uloga ( za admin panelot
$isAdminUser = false;

if (isset($_SESSION['user_id']) && isset($conn) && function_exists('isAdmin')) {
    if (isAdmin($conn, $_SESSION['user_id'])) {
        $isAdminUser = true;
    }
}
?>

<aside class="sidebar">
    <nav>
        <a href="/phrygian/index.php">Почетна</a>
        <a href="/phrygian/products.php">Производи</a>
        <a href="/phrygian/courses.php">Курсеви</a>
        <a href="/phrygian/repairs.php">Поправки</a>

        <?php if ($isAdminUser): ?>
            <a href="/phrygian/admin.php">Админ панел</a>
        <?php endif; ?>
    </nav>
</aside>