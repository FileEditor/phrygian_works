<?php
// Ako admin.inc.php se povika direktno preku POST od formata,
// treba sam da ja zapocne sesijata i da gi vcita bazata i funkciite.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Vkluci ja konekcijata so bazata ($conn)a
require_once __DIR__ . '/dbh.inc.php';

// Vkluci gi pomosnite funkcii (isAdmin, isTechnician, itn.)
require_once __DIR__ . '/functions.inc.php';

// Zastita: samo najaven administrator smee da go izvrsuva ova
if (!isset($_SESSION['user_id'])) {
    //isset -> checks if the field was actually sent in the POST request.
    header('Location: ../login.php');
    exit;
}

if (!isAdmin($conn, $_SESSION['user_id'])) {
    header('Location: ../index.php');
    exit;
}

// Zem gi flash porakite od sesijata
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

// =========================================================
// 1. Obrabotka na POST akcii
// =========================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = '';
    if (isset($_POST['action'])) {
        $action = $_POST['action'];
    }

    // -----------------------------------------------------
    // UC0010: Dodeli baranje za popravka na tehnicar
    // -----------------------------------------------------
    if ($action === 'assign_repair') {
        $requestId = 0;
        $technicianId = 0;

        if (isset($_POST['request_id'])) {
            $requestId = (int)$_POST['request_id'];
        }
        if (isset($_POST['technician_id'])) {
            $technicianId = (int)$_POST['technician_id'];
        }

        if ($requestId <= 0 || $technicianId <= 0) {
            $_SESSION['error'] = 'Изберете барање и техничар.';
            header('Location: ../admin.php');
            exit;
        }

        // Proveri dali izbraniot korisnik e tehnicar
        if (!isTechnician($conn, $technicianId)) {
            $_SESSION['error'] = 'Избраниот корисник не е техничар.';
            header('Location: ../admin.php');
            exit;
        }

        try {
            // Dodeli tehnicar; ako baranjeto e PENDING, premini vo DIAGNOSING
            $stmt = $conn->prepare("
                UPDATE repairrequests
                SET technician_id = ?,
                    status = CASE WHEN status = 'PENDING' THEN 'DIAGNOSING' ELSE status END
                WHERE request_id = ?
            ");
            $stmt->execute(array($technicianId, $requestId));

            $_SESSION['message'] = 'Барањето за поправка е успешно доделено на техничар.';
            header('Location: ../admin.php');
            exit;
        } catch (PDOException $ex) {
            $_SESSION['error'] = 'Грешка при доделување на барањето.';
            header('Location: ../admin.php');
            exit;
        }
    }

    // -----------------------------------------------------
    // UC0011: Dodeli ulogi na vraboten
    // -----------------------------------------------------
    if ($action === 'assign_roles') {
        $userId = 0;
        if (isset($_POST['user_id'])) {
            $userId = (int)$_POST['user_id'];
        }

        $hireDate = '';
        if (isset($_POST['hire_date'])) {
            $hireDate = trim($_POST['hire_date']);
        }

        $salary = 0;
        if (isset($_POST['salary']) && $_POST['salary'] !== '') {
            $salary = (float)$_POST['salary'];
        }

        // Podatoci za tehnicar
        $techSpec = '';
        if (isset($_POST['tech_specialization'])) {
            $techSpec = trim($_POST['tech_specialization']);
        }

        $techYears = 0;
        if (isset($_POST['tech_years']) && $_POST['tech_years'] !== '') {
            $techYears = (int)$_POST['tech_years'];
        }

        // Podatoci za instruktor
        $instSpec = '';
        if (isset($_POST['inst_specialization'])) {
            $instSpec = trim($_POST['inst_specialization']);
        }

        $instYears = 0;
        if (isset($_POST['inst_years']) && $_POST['inst_years'] !== '') {
            $instYears = (int)$_POST['inst_years'];
        }

        $biography = '';
        if (isset($_POST['biography'])) {
            $biography = trim($_POST['biography']);
        }

        // Podatoci za administrator
        $accessLevel = '';
        if (isset($_POST['access_level'])) {
            $accessLevel = trim($_POST['access_level']);
        }

        // Proveri dali se stiklirani checkbox-ovite za ulogi
        $wantTech = false;
        if (isset($_POST['role_technician'])) {
            $wantTech = true;
        }

        $wantInstructor = false;
        if (isset($_POST['role_instructor'])) {
            $wantInstructor = true;
        }

        $wantAdmin = false;
        if (isset($_POST['role_admin'])) {
            $wantAdmin = true;
        }

        // Validacija na vnesenite podatoci
        if ($userId <= 0) {
            $_SESSION['error'] = 'Изберете корисник.';
            header('Location: ../admin.php');
            exit;
        }

        if ($hireDate === '') {
            $_SESSION['error'] = 'Внесете датум на вработување.';
            header('Location: ../admin.php');
            exit;
        }

        if (!$wantTech && !$wantInstructor && !$wantAdmin) {
            $_SESSION['error'] = 'Изберете барем една улога.';
            header('Location: ../admin.php');
            exit;
        }

        if ($wantTech && $techSpec === '') {
            $_SESSION['error'] = 'Внесете специјализација за техничар.';
            header('Location: ../admin.php');
            exit;
        }

        if ($wantInstructor && $instSpec === '') {
            $_SESSION['error'] = 'Внесете специјализација за инструктор.';
            header('Location: ../admin.php');
            exit;
        }

        if ($wantAdmin && $accessLevel === '') {
            $_SESSION['error'] = 'Внесете ниво на пристап за администратор.';
            header('Location: ../admin.php');
            exit;
        }

        try {

            $conn->beginTransaction();

            // 1) EMPLOYEES (osnovna tabela za sekoj vraboten)
            // Proveri dali korisnikot veke e zapisan vo employees.
            // isEmployee() ni vrakja true ako postoi red vo employees za toa user_id.
            if (!isEmployee($conn, $userId)) {
                // Ako NE e vraboten, vnesi go vo employees so datum na vrabotuvanje i plata.
                // user_id e istiot kako vo users (primary key + foreign key).
                $stmt = $conn->prepare("
            INSERT INTO employees (user_id, hire_date, salary)
            VALUES (?, ?, ?)
        ");
                $stmt->execute(array($userId, $hireDate, $salary));
            }

            // 2) TECHNICIANS (subclass na employees)

            // Vnesi go kako tehnicar SAMO ako:
            //   - adminot go stikliral checkboxot "Tehnicar" ($wantTech e true)
            //   - i korisnikot veke ne e tehnicar (!isTechnician)
            if ($wantTech && !isTechnician($conn, $userId)) {
                $stmt = $conn->prepare("
            INSERT INTO technicians (user_id, specialization, years_of_experience)
            VALUES (?, ?, ?)
        ");
                $stmt->execute(array($userId, $techSpec, $techYears));
            }

            // 3) INSTRUCTORS (subclass na employees)

            // Vnesi go kako instruktor SAMO ako:
            //   - adminot go stikliral checkboxot "Instruktor" ($wantInstructor e true)
            //   - i korisnikot veke ne e instruktor (!isInstructor)
            // Ova e oddelna tabela od technicians, pa korisnikot moze da bide i dvete.
            if ($wantInstructor && !isInstructor($conn, $userId)) {
                $stmt = $conn->prepare("
            INSERT INTO instructors (user_id, specialization, years_of_experience, biography)
            VALUES (?, ?, ?, ?)
        ");
                $stmt->execute(array($userId, $instSpec, $instYears, $biography));
            }

            // 4) ADMINISTRATORS (podklasa na employees)

            // Vnesi go kako administrator SAMO ako:
            //   - adminot go stikliral checkboxot "Administrator" ($wantAdmin e true)
            //   - i korisnikot veke ne e administrator (!isAdmin)
            if ($wantAdmin && !isAdmin($conn, $userId)) {
                $stmt = $conn->prepare("
            INSERT INTO administrators (user_id, access_level)
            VALUES (?, ?)
        ");
                $stmt->execute(array($userId, $accessLevel));
            }

            // Ako site INSERT-ovi pominale bez greska,odat vo bazata.
            // Posle ova, promenite se trajni.
            $conn->commit();

            $conn->commit();

            $_SESSION['message'] = 'Улогите на вработениот се успешно зачувани.';
            header('Location: ../admin.php');
            exit;

        } catch (PDOException $ex) {
            $conn->rollBack();
            $_SESSION['error'] = 'Грешка при доделување на улогите.';
            header('Location: ../admin.php');
            exit;
        }
    }

    // -----------------------------------------------------
    // UC0011 (del 2): Dodeli instruktor na cas
    // -----------------------------------------------------
    if ($action === 'assign_lesson') {
        $lessonId = 0;
        $instructorId = 0;

        if (isset($_POST['lesson_id'])) {
            $lessonId = (int)$_POST['lesson_id'];
        }
        if (isset($_POST['instructor_id'])) {
            $instructorId = (int)$_POST['instructor_id'];
        }

        if ($lessonId <= 0 || $instructorId <= 0) {
            $_SESSION['error'] = 'Изберете час и инструктор.';
            header('Location: ../admin.php');
            exit;
        }

        if (!isInstructor($conn, $instructorId)) {
            $_SESSION['error'] = 'Избраниот корисник не е инструктор.';
            header('Location: ../admin.php');
            exit;
        }

        try {
            // Podgotvi SQL query za azuriranje na casot:
            // go menuva instructor_id na izbraniот instruktor za lesson_id-то на часот
            $stmt = $conn->prepare("UPDATE lessons 
            SET instructor_id = ? 
            WHERE lesson_id = ?");

            // Izvrsi go queryto: prviot ? = $instructorId, vtoriot ? = $lessonId
            $stmt->execute(array($instructorId, $lessonId));

            // Zacuvaj poraka vo sesijata (ke se prikaze na admin.php)
            $_SESSION['message'] = 'Инструкторот е успешно доделен на часот.';

            // Vrati go adminot nazad na admin stranicata
            header('Location: ../admin.php');
            exit;
        } catch (PDOException $ex) {
            $_SESSION['error'] = 'Грешка при доделување на инструкторот.';
            header('Location: ../admin.php');
            exit;
        }
    }
}

// =========================================================
// 2. GET podatoci za prikaz na admin.php
// =========================================================

// Site tehnicari
$technicians = $conn->query("
    SELECT u.user_id, u.first_name, u.last_name, t.specialization
    FROM users u
    JOIN technicians t ON t.user_id = u.user_id
    ORDER BY u.last_name, u.first_name
")->fetchAll();

// Site baranja za popravka
$repairRequests = $conn->query("
    SELECT r.request_id, r.issue_description, r.status, r.technician_id,
           ci.name AS instrument_name,
           tu.first_name AS tech_first, tu.last_name AS tech_last
    FROM repairrequests r
    JOIN customerinstruments ci ON ci.instrument_id = r.instrument_id
    LEFT JOIN users tu ON tu.user_id = r.technician_id
    ORDER BY r.request_id
")->fetchAll();

foreach ($repairRequests as $key => $row) {
    if ($row['tech_first'] !== null && $row['tech_first'] !== '') {
        $repairRequests[$key]['technician_name'] = $row['tech_first'] . ' ' . $row['tech_last'];
    } else {
        $repairRequests[$key]['technician_name'] = '';
    }
}

// Site korisnici
$allUsers = getAllUsers($conn);

// Site instruktori
$instructors = $conn->query("
    SELECT u.user_id, u.first_name, u.last_name, i.specialization
    FROM users u
    JOIN instructors i ON i.user_id = u.user_id
    ORDER BY u.last_name, u.first_name
")->fetchAll();

// Site casovi
$lessons = $conn->query("
    SELECT l.lesson_id, l.start_time, l.location, l.status, l.instructor_id,
           c.name AS course_name,
           iu.first_name AS inst_first, iu.last_name AS inst_last
    FROM lessons l
    JOIN courses c ON c.course_id = l.course_id
    LEFT JOIN users iu ON iu.user_id = l.instructor_id
    ORDER BY l.start_time
")->fetchAll();

foreach ($lessons as $key => $row) {
    if ($row['inst_first'] !== null && $row['inst_first'] !== '') {
        $lessons[$key]['instructor_name'] = $row['inst_first'] . ' ' . $row['inst_last'];
    } else {
        $lessons[$key]['instructor_name'] = '';
    }
}
?>