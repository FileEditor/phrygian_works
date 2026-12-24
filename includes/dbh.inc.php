<?php
// Povrzuvanje so databazara
require_once __DIR__ . '/creds.php';

try {
    $conn = new PDO("pgsql:host=$host;port=$port;dbname=$dbname", $dbuser, $dbpass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    // our tables are in the "project" schema
    $conn->exec("SET search_path TO project");
} catch (PDOException $ex) {
    die("Could not connect to the database: " . $ex->getMessage());
}
