<?php
//zapocni sesijata ako ne e veke zapocnata
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="mk">
<head>
    <meta charset="UTF-8">
    <title>Phrygian Works</title>
    <link rel="stylesheet" href="/phrygian/misc/style.css">
</head>
<body>
<nav>
    <div class="head_div">
        <a href="/phrygian/index.php"><b>PhrygianWorks</b></a>
        <!-- ako korisnikot e logiran, prikazi Zdravo i negovo ime-->
        <?php if (isset($_SESSION['user_id'])): ?>
            <span class="user-greeting">Здраво, <b><?php echo htmlspecialchars($_SESSION['first_name']); ?></b></span>
            <a href="/phrygian/logout.php"><b>Одјави се</b></a>
        <!-- Ako ne e logiran, prikazi samo kako guest-->
        <?php else: ?>
            <span class="user-greeting">Guest</span>
            <a href="/phrygian/login.php"><b>Најави се</b></a>
            <a href="/phrygian/signup.php"><b>Регистрирај се</b></a>
        <?php endif; ?>
    </div>
</nav>