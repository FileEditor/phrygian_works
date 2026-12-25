<?php
// Povrzuvanje so databazara: gi vcituvame pristapnite podatoci (databaza,schema,user ii pasvord od creds.php)
require_once __DIR__ . '/creds.php';

try {
    // Kreiraj PDO(PHP data objects) instanca za povrzuvanje so PostgreSQL bazata
    //koristime pdo bidejki e built in vo php, mozebi nema da e potrebno za priklucuvanje na databazata preku sajtot
    $conn = new PDO("pgsql:host=$host;port=$port;dbname=$dbname", $dbuser, $dbpass);

    // Postavi PDO da throw execpt. pri greska
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Site rezultati od bazata da se vrakjaat kako associtivni nizi
    $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    // tabeles se vo schema "project", pa go postavuvame search_path to project
    $conn->exec("SET search_path TO project");
} catch (PDOException $ex) {
    // Ako povrzuvanjeto ne uspee, prekini odma i prikazi poraka za greska
    die("Could not connect to the database: " . $ex->getMessage());
}
