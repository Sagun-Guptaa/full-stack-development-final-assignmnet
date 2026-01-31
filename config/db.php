<?php
/**
 * Database Configuration File
 * Student Record Management System
 */


// local database configuration
// $host = "localhost";
// $dbname = "student_db";
// $user = "root";  // Change to your database username
// $pass = "";  // Change to your database password

//server database configuration

 $host = "localhost";
  $dbname = "np02cs4a240011";
$user = "np02cs4a240011";
 $pass = "GswbWOc6yl";


try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>

