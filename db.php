<?php
// db.php - Database connection and helper functions
session_start();

$host = "localhost";
$dbname = "student_management";
$username = "root";
$password = "";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

function setMessage($type, $message) {
    $_SESSION[$type] = $message;
}

function showMessage() {
    if (isset($_SESSION["success"])) {
        echo "<div class='success'>" . $_SESSION["success"] . "</div>";
        unset($_SESSION["success"]);
    }

    if (isset($_SESSION["error"])) {
        echo "<div class='error'>" . $_SESSION["error"] . "</div>";
        unset($_SESSION["error"]);
    }
}
?>
