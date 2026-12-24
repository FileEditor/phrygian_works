<?php
// Helper funkcii so ni ovozmozuvaat prikazuvanje/manipuliranje na podatoci na websajtot

// Vrati site users
function getAllUsers($conn) {

    $stmt = $conn->query("
        SELECT user_id, first_name, last_name, email, phone_num FROM users
        ORDER BY user_id"
    );

    return $stmt->fetchAll();
}

// Vrati users po user_id
function getUserById($conn, $userId) {
    $stmt = $conn->prepare("
        SELECT user_id, first_name, last_name, email, phone_num, password_hash FROM users
        WHERE user_id = :id"
    );

    $stmt->execute(['id' => $userId]);
    $user = $stmt->fetch();

    if ($user) {
        return $user;
    } else {
        return null;
    }
}

// So user_id proveri dali toj user e customer
function isCustomer($conn, $userId) {
    $stmt = $conn->prepare("SELECT 1 FROM customers WHERE user_id = :id");

    $stmt->execute(['id' => $userId]);
    return (bool) $stmt->fetchColumn();
}

// So user_id proveri dali toj user e vraboten
function isEmployee($conn, $userId) {
    $stmt = $conn->prepare("SELECT 1 FROM employees WHERE user_id = :id");

    $stmt->execute(['id' => $userId]);
    return (bool) $stmt->fetchColumn();
}

// So user_id proveri dali toj user e tehnicar
function isTechnician($conn, $userId) {
    $stmt = $conn->prepare("SELECT 1 FROM technicians WHERE user_id = :id");

    $stmt->execute(['id' => $userId]);
    return (bool) $stmt->fetchColumn();
}

// So user_id proveri dali toj user e instruktor
function isInstructor($conn, $userId) {
    $stmt = $conn->prepare("SELECT 1 FROM instructors WHERE user_id = :id");

    $stmt->execute(['id' => $userId]);
    return (bool) $stmt->fetchColumn();
}

// So user_id proveri dali toj user e administrator
function isAdmin($conn, $userId) {
    $stmt = $conn->prepare("SELECT 1 FROM administrators WHERE user_id = :id");

    $stmt->execute(['id' => $userId]);
    return (bool) $stmt->fetchColumn();
}

// Lista na user roles
function getUserRoles($conn, $userId) {
    $roles = [];

    if (isCustomer($conn, $userId))   $roles[] = 'customer';
    if (isTechnician($conn, $userId)) $roles[] = 'technician';
    if (isInstructor($conn, $userId)) $roles[] = 'instructor';
    if (isAdmin($conn, $userId))      $roles[] = 'administrator';

    return $roles;
}