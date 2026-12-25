<?php
//prklucuvanje na potrebni fajlovi kako header, dbh za konekcija do databaza i functions za povikuvanje na funkcii
require './includes/header.inc.php';
require_once __DIR__ . '/includes/dbh.inc.php';
require_once __DIR__ . '/includes/functions.inc.php';

$error = '';
if (isset($_SESSION['error'])) {
    $error = $_SESSION['error'];
    unset($_SESSION['error']);
}
//empty placeholder values za podatocite
$oldFirstName = '';
$oldLastName  = '';
$oldEmail     = '';
$oldPhone     = '';
$oldAddress   = '';
//zacuvani vneseni podatoci od sesija
if (isset($_SESSION['old'])) {
    $oldFirstName = $_SESSION['old']['first_name'];
    $oldLastName  = $_SESSION['old']['last_name'];
    $oldEmail     = $_SESSION['old']['email'];
    $oldPhone     = $_SESSION['old']['phone_num'];
    $oldAddress   = $_SESSION['old']['address'];
}
?>

    <div class="page-wrapper">
        <aside class="sidebar">
            <a href="/phrygian/index.php">Почетна</a>
            <a href="/phrygian/products.php">Производи</a>
            <a href="/phrygian/courses.php">Курсеви</a>
            <a href="/phrygian/repairs.php">Поправки</a>
        </aside>

        <main>
            <?php if ($error !== ''): ?>
                <p class="flash err"><?php echo htmlspecialchars($error); ?></p>
            <?php endif; ?>

            <h1>Регистрација</h1>
            <!-- POST  za podatocite da se pratat skrieni. Ne se gledaat vo URL, mnogu bitno za lozinki -->
            <form method="POST" action="includes/signup.inc.php" class="box">
            <form method="POST" action="includes/signup.inc.php" class="box">
                <!-- value="<php echo htmlspecialchars($oldFirstName); ?>
                    * value="..." go postavuva tekstot sto se prikazhuva vnatre vo input poleto.
                    * $oldFirstName = prethodno vnesenata vrednost (ako imalo greska).
                    * htmlspecialchars() = zastita od HTML/XSS injection.
                    isto vazi za drugite ama razlicni promenlivi
                 -->
                <input placeholder="first name" name="first_name" value="<?php echo htmlspecialchars($oldFirstName); ?>" required>
                <input placeholder="last name" name="last_name" value="<?php echo htmlspecialchars($oldLastName); ?>" required>
                <input type="email" placeholder="email" name="email" value="<?php echo htmlspecialchars($oldEmail); ?>" required>
                <input placeholder="phone number" name="phone_num" value="<?php echo htmlspecialchars($oldPhone); ?>">
                <input placeholder="address" name="address" value="<?php echo htmlspecialchars($oldAddress); ?>">
                <input type="password" placeholder="password" name="password" required>
                <input type="password" placeholder="repeat password" name="password2" required>
                <button type="submit">Регистрирај се</button>
            </form>
        </main>
    </div>

<?php
unset($_SESSION['old']);
require './includes/footer.inc.php';
?>