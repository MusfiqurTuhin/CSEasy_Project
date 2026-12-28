<?php
// Database settings. Adjust these for your own MySQL server.
try {
    $dbh = new PDO("mysql:host=localhost;dbname=cseasy;charset=utf8mb4", "root", "", [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
} catch (PDOException $e) {
    error_log($e->getMessage());
    exit("The database is not available right now.");
}
?>
