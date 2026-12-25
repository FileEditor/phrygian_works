<?php
// Prklucuvanje na potrebni fajlovi: header, dbh za konekcija do databaza i functions za povikuvanje na helper funkcii
require './includes/header.inc.php';
require_once __DIR__ . '/includes/dbh.inc.php';
require_once __DIR__ . '/includes/functions.inc.php';

// Zemi ja porakata za greska od sesijata (ako postoi) i izbrisi ja
$error = '';
if (isset($_SESSION['error'])) {
    $error = $_SESSION['error'];
    unset($_SESSION['error']);
}

// Zacuvaj go emailot sto bil vnesen (ako imalo greska) za da ostanuva popolnet
$oldEmail = '';
if (isset($_SESSION['old']['email'])) {
    $oldEmail = $_SESSION['old']['email'];
}

// Poraka za uspeh, primer po uspesna registracija :-D
$message = '';
if (isset($_SESSION['message'])) {
    $message = $_SESSION['message'];
    unset($_SESSION['message']);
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
            <!-- Prikazi success-->
            <?php if ($message !== ''): ?>
                <p class="flash"><?php echo htmlspecialchars($message); ?></p>
            <?php endif; ?>

            <!-- Prikazi err -->
            <?php if ($error !== ''): ?>
                <p class="flash err"><?php echo htmlspecialchars($error); ?></p>
            <?php endif; ?>

            <h1>Најава</h1>

            <!-- Forma za najava: podatocite se prateni do login.inc.php -->
            <form method="POST" action="./includes/login.inc.php" class="box">
                <!-- Vneseniot email ostanuva popolnet ako imalo greska -->
                <input type="email" placeholder="email" name="email" value="<?php echo htmlspecialchars($oldEmail); ?>" required>
                <input type="password" placeholder="password" name="password" required>
                <button type="submit">Најави се</button>
            </form>
        </main>
    </div>

<?php
// Izbrisi gi starite vrednosti od sesijata otkako ke se prikazat
unset($_SESSION['old']);
require './includes/footer.inc.php';
?>