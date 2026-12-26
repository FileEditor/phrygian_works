<?php
// Zapocni sesija ako ne e zapocnatax
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Izbrisi gi site podatoci od sesijata
session_unset();

// Unisti ja sesijata
session_destroy();

// Prenasociraj na pocetna
header('Location: /phrygian/index.php');
exit;