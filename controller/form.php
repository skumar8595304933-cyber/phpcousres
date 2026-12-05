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





require_once dirname(__DIR__) . "/model/query.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Invalid Request");
}

$id = $_POST['id'] ?? '';
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$address = trim($_POST['address'] ?? '');

if (!is_numeric($id) || $name === "" || $email === "" || $address === "") {
    die("Please fill all required fields");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Invalid Email");
}

// Password blank hai toh existing password retain karo
if ($password !== "") {
    $password = password_hash($password, PASSWORD_DEFAULT);
} else {
    $oldData = getStudentById($database, $id);
    $oldRow = mysqli_fetch_assoc($oldData);

    if (!$oldRow) {
        die("Student not found");
    }

    $password = $oldRow['password'];
}

if (update($database, $id, $name, $email, $password, $address)) {
    header("Location: ../view/allusers.php");
    exit;
}

echo "Update Failed";
