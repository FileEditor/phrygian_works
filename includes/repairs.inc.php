<?php
// Ako repairs.inc.php se povika direktno preku POST, zapocni sesijata
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/dbh.inc.php';
require_once __DIR__ . '/functions.inc.php';

// Zemi gi porakite od sesijata
$error = '';
if (isset($_SESSION['error'])) {
    $error = $_SESSION['error'];
    unset($_SESSION['error']);
}

$message = '';
if (isset($_SESSION['message'])) {
    $message = $_SESSION['message'];
    unset($_SESSION['message']);
}

//  Obrabotka na POST akcii
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = '';
    if (isset($_POST['action'])) {
        $action = $_POST['action'];
    }

    // Dodavanje na nov instrument za korisnikot (customer)
    if ($action === 'add_instrument') {
        if (!isset($_SESSION['user_id']) || !isCustomer($conn, $_SESSION['user_id'])) {
            $_SESSION['error'] = 'Мора да бидете најавени како клиент.';
            header('Location: ../repairs.php');
            exit;
        }

        $instName = '';
        if (isset($_POST['inst_name'])) {
            $instName = trim($_POST['inst_name']);
        }

        $brand = '';
        if (isset($_POST['brand'])) {
            $brand = trim($_POST['brand']);
        }

        $model = '';
        if (isset($_POST['model'])) {
            $model = trim($_POST['model']);
        }

        $serial = '';
        if (isset($_POST['serial_number'])) {
            $serial = trim($_POST['serial_number']);
        }

        $instType = '';
        if (isset($_POST['instrument_type'])) {
            $instType = trim($_POST['instrument_type']);
        }

        if ($instName === '' || $brand === '' || $instType === '') {
            $_SESSION['error'] = 'Пополнете ги задолжителните полиња за инструментот.';
            header('Location: ../repairs.php');
            exit;
        }

        try {
            // Ako model ili seriski se prazni, vnesi NULL vo bazata
            $modelValue = null;
            if ($model !== '') {
                $modelValue = $model;
            }

            $serialValue = null;
            if ($serial !== '') {
                $serialValue = $serial;
            }
            //pripremi statementot/query
            $stmt = $conn->prepare("
                INSERT INTO customerinstruments (name, brand, model, serial_number, instrument_type, customer_id)
                VALUES (?, ?, ?, ?, ?, ?)
            ");

            //execute toj stmt
            $stmt->execute(array($instName, $brand, $modelValue, $serialValue, $instType, $_SESSION['user_id']));

            $_SESSION['message'] = 'Инструментот е успешно регистриран.';
            header('Location: ../repairs.php');
            exit;
        } catch (PDOException $ex) {
            $_SESSION['error'] = 'Грешка при регистрација на инструментот.';
            header('Location: ../repairs.php');
            exit;
        }
    }

    //  Kreiranje na novo baranje za popravka (customer)

    if ($action === 'create_request') {
        //proveri dali e najaven korisnikot
        if (!isset($_SESSION['user_id']) || !isCustomer($conn, $_SESSION['user_id'])) {
            $_SESSION['error'] = 'Мора да бидете најавени како клиент.';
            header('Location: ../repairs.php');
            exit;
        }

        $instrumentId = 0;
        if (isset($_POST['instrument_id'])) {
            $instrumentId = (int)$_POST['instrument_id'];
        }

        $issueDescription = '';
        if (isset($_POST['issue_description'])) {
            $issueDescription = trim($_POST['issue_description']);
        }

        if ($instrumentId <= 0 || $issueDescription === '') {
            $_SESSION['error'] = 'Изберете инструмент и внесете опис на проблемот.';
            header('Location: ../repairs.php');
            exit;
        }

        // Proveri dali instrumentot pripagja na toj kornisnik
        $stmt = $conn->prepare("
            SELECT 1 FROM customerinstruments
            WHERE instrument_id = ? AND customer_id = ?
        ");
        $stmt->execute(array($instrumentId, $_SESSION['user_id']));

        if (!$stmt->fetchColumn()) {
            $_SESSION['error'] = 'Избраниот инструмент не е ваш.';
            header('Location: ../repairs.php');
            exit;
        }

        try {
            $stmt = $conn->prepare("
                INSERT INTO repairrequests (issue_description, submission_date, status, instrument_id)
                VALUES (?, CURRENT_DATE, 'PENDING', ?)
            ");
            $stmt->execute(array($issueDescription, $instrumentId));

            $_SESSION['message'] = 'Барањето за поправка е успешно поднесено.';
            header('Location: ../repairs.php');
            exit;
        } catch (PDOException $ex) {
            $_SESSION['error'] = 'Грешка при поднесување на барањето.';
            header('Location: ../repairs.php');
            exit;
        }
    }
}

// Zemanje na  podatoci za da se prikazat vo repairs.php

$myInstruments = array();
$repairRequests = array();

if (isset($_SESSION['user_id'])) {
    $userId = $_SESSION['user_id'];

    // Ako e customer, prikazi gi negovite instrumenti
    if (isCustomer($conn, $userId)) {
        $stmt = $conn->prepare("
            SELECT instrument_id, name, brand, model
            FROM customerinstruments
            WHERE customer_id = ?
            ORDER BY name
        ");
        $stmt->execute(array($userId));
        $myInstruments = $stmt->fetchAll();
    }

    // Ako e Admin ili Tehnicar -> prikazi gi SITE baranja
    if (isAdmin($conn, $userId) || isTechnician($conn, $userId)) {
        $repairRequests = $conn->query("
            SELECT r.request_id, r.issue_description, r.status, r.submission_date,
                   r.technician_id,
                   ci.name AS instrument_name,
                   tu.first_name AS tech_first, tu.last_name AS tech_last
            FROM repairrequests r
            JOIN customerinstruments ci ON ci.instrument_id = r.instrument_id
            LEFT JOIN users tu ON tu.user_id = r.technician_id
            ORDER BY r.request_id DESC
        ")->fetchAll();
    }
    // ako e samo Customer -> prikazi gi negovite baranja
    else if (isCustomer($conn, $userId)) {
        $stmt = $conn->prepare("
            SELECT r.request_id, r.issue_description, r.status, r.submission_date,
                   r.technician_id,
                   ci.name AS instrument_name,
                   tu.first_name AS tech_first, tu.last_name AS tech_last
            FROM repairrequests r
            JOIN customerinstruments ci ON ci.instrument_id = r.instrument_id
            LEFT JOIN users tu ON tu.user_id = r.technician_id
            WHERE ci.customer_id = ?
            ORDER BY r.request_id DESC
        ");
        $stmt->execute(array($userId));
        $repairRequests = $stmt->fetchAll();
    }
}

// Spoj gi imeto i prezimeto na tehnicarot vo edno pole
foreach ($repairRequests as $key => $row) {
    if ($row['tech_first'] !== null && $row['tech_first'] !== '') {
        $repairRequests[$key]['technician_name'] = $row['tech_first'] . ' ' . $row['tech_last'];
    } else {
        $repairRequests[$key]['technician_name'] = '';
    }
}
?>