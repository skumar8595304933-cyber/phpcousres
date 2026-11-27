<?php

$host = "localhost";
$user = "root";
$pass = "";
$dbname = "praphp";

try {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $database = mysqli_connect($host, $user, $pass, $dbname);
    mysqli_set_charset($database, "utf8mb4");
} catch (mysqli_sql_exception $e) {
    echo "Database not connected: " . $e->getMessage();
    exit;
}
?>