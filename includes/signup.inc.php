<?php
// Zapocni sesija
session_start();

//  databazata i pomosnite funkcii
require_once __DIR__ . '/dbh.inc.php';
require_once __DIR__ . '/functions.inc.php';

// allow pristap samo preku POST baranje
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: signup.php');
    exit;
}

// Init. vrednosti prazni
$firstName = '';
$lastName  = '';
$email     = '';
$phone     = '';
$address   = '';
$password  = '';
$password2 = '';

// Ischisti gi vrednostite od formata
if (isset($_POST['first_name'])) $firstName = trim($_POST['first_name']);
if (isset($_POST['last_name']))  $lastName  = trim($_POST['last_name']);
if (isset($_POST['email']))      $email     = strtolower(trim($_POST['email']));
if (isset($_POST['phone_num']))  $phone     = trim($_POST['phone_num']);
if (isset($_POST['address']))    $address   = trim($_POST['address']);
if (isset($_POST['password']))   $password  = $_POST['password'];
if (isset($_POST['password2']))  $password2 = $_POST['password2'];

// Zacuvaj gi veke vnesenite vrednosti ako se desi nekoja greska
$_SESSION['old'] = array(
    'first_name' => $firstName,
    'last_name'  => $lastName,
    'email'      => $email,
    'phone_num'  => $phone,
    'address'    => $address
);

$error = '';

// Validacija na podatocite
if ($firstName === '' || $lastName === '' || $email === '' || $password === '') {
    $error = 'Пополнете ги сите задолжителни полиња.';
} else if (strlen($password) < 6) { //proverka na pass dali e nad 6 chars
    $error = 'Лозинката мора да има барем 6 знаци.';
} else if ($password !== $password2) { //ako pass i confirm pass ne se isti
    $error = 'Лозинките не се исти.';
} else {
    // Proveri dali postoi ovoj email
    $stmt = $conn->prepare("SELECT 1 FROM users WHERE email = ?");
    $stmt->execute(array($email));

    if ($stmt->fetchColumn()) { //ako postoi ovoj meil
        $error = 'Веќе постои корисник со овој е-маил, искористете друг меил.';
    } else {
        // Hashiranje na lozinkata
        $hash = password_hash($password, PASSWORD_DEFAULT);

        try {
            $conn->beginTransaction();

            // Spremi sql query za vnesuvanje vo users
            $stmt = $conn->prepare("
                INSERT INTO users (first_name, last_name, email, phone_num, password_hash)
                VALUES (?, ?, ?, ?, ?)
                RETURNING user_id
            ");
            // Izvrsi sql queryto i zem go noviot user_id
            $stmt->execute(array($firstName, $lastName, $email, $phone, $hash));
            $newId = $stmt->fetchColumn();

            // Spremi sql query za vnesuvanje vo customers
            $stmt = $conn->prepare("
                INSERT INTO customers (user_id, address, registration_day)
                VALUES (?, ?, CURRENT_DATE)
            ");
            // Izvrsi sql query
            $stmt->execute(array($newId, $address));


            $conn->commit();

            // Izbrisi gi zacuvanite vrednosti od sesijata
            unset($_SESSION['old']);

            // uspesna registracija YAY, prenasociraj na login
            if (function_exists('setMessage')) {
                setMessage('Успешна регистрација. Сега најавете се.');
            }
            header('Location: ../login.php');
            exit;

        } catch (PDOException $ex) {
            // Vrati ja bazata nazad ako se sluci greska/revert in a way
            $conn->rollBack();
            $error = 'Грешка при регистрација. Обидете се повторно.';
        }
    }
}

// Pri greska, isprati poraka nazad do formata i redirect
$_SESSION['error'] = $error;
header('Location: ../signup.php');
exit;//exit :-)