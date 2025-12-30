<?php
$host = "localhost";
$dbname = "school_db";
$username = "root";
$password = "";

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if (basename($_SERVER['PHP_SELF']) == "db.php") {
        echo "Database Connected Successfully";
    }

} catch (PDOException $e) {
    echo "Connection Failed: " . $e->getMessage();
}
?>
