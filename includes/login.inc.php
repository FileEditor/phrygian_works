<?php
// Zapocnuva sesija ako veke ne e zapocnata
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Vcitaj gi databazata i pomosnite funkcii
require_once __DIR__ . '/dbh.inc.php';
require_once __DIR__ . '/functions.inc.php';

// Dozvoli pristap samo preku POST baranje (ako se otvori direktno, vrati go na login)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../login.php');
    exit;
}

// Init. prazni valus
$email = '';
$password = '';

// Zem i  gi i iscistuva podatocite
if (isset($_POST['email']))    $email = strtolower(trim($_POST['email']));
if (isset($_POST['password'])) $password = $_POST['password'];

// Zacuvaj go vneseniot email vo sesija (za da ostanuva popolnet pri greska)
$_SESSION['old'] = array('email' => $email);

// Proveri dali se popolneti zadolzitelni polinja
if ($email === '' || $password === '') {
    $_SESSION['error'] = 'Внесете е-маил и лозинка.';
    header('Location: ../login.php');
    exit;
}

// Najdi go korisnikot vo bazata spored email
$stmt = $conn->prepare("SELECT user_id, first_name, password_hash FROM users WHERE email = ?");
$stmt->execute(array($email));
$user = $stmt->fetch();

// Ako ne postoi korisnik so toj email prikazi ovoj error
if (!$user) {
    $_SESSION['error'] = 'Погрешен е-маил или лозинка.';
    header('Location: ../login.php');
    exit;
}

// Proveri dali vnesenata lozinka odgovara na hesiiranata vo bazata
if (!password_verify($password, $user['password_hash'])) {
    $_SESSION['error'] = 'Погрешен е-маил или лозинка.';
    header('Location: ../login.php');
    exit;
}

// Uspesna najava: zacuvaj gi podatocite za korisnikot vo sesijata
$_SESSION['user_id'] = $user['user_id'];
$_SESSION['first_name'] = $user['first_name'];
unset($_SESSION['old']);

// Zatvori ja sesijata pred redirect za da se zapisat podatocite
session_write_close();

// Prenasociraj go korisnikot na pocetnata stranica
header('Location: ../index.php');
exit;