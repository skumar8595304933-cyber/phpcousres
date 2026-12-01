<?php

require_once dirname(__DIR__) . "/config/db.php";

function insertStudent($database, $name, $email, $password, $address)
{
    $createTable = "CREATE TABLE IF NOT EXISTS student (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL,
        password VARCHAR(255) NOT NULL,
        address VARCHAR(255) NOT NULL
    )";
    mysqli_query($database, $createTable);

    $sql = "INSERT INTO student (name, email, password, address) VALUES (?, ?, ?, ?)";
    
    $statement = mysqli_prepare($database, $sql);

    mysqli_stmt_bind_param($statement, "ssss", $name, $email, $password, $address);

    return mysqli_stmt_execute($statement);
}


// GET ALL STUDENTS
function getalldata($database)
{
    $getall = "SELECT * FROM student";

    $result = mysqli_query($database, $getall);

    return $result;
}
