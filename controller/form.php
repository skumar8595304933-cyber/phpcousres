<?php

require_once dirname(__DIR__) . "/model/query.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo "Invalid request";
    exit;
}

$name = trim($_POST["name"] ?? "");
$email = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";
$address = trim($_POST["address"] ?? "");

if ($name === "" || $email === "" || $password === "" || $address === "") {
    echo "Please fill in all fields";
    exit;
}

$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

if (insertStudent($database, $name, $email, $hashedPassword, $address)) {
    header("Location: ../index.php");
    exit;
} else {
    echo "Registration failed";
}