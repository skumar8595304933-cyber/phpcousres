<?php

require_once dirname(__DIR__) . "/model/query.php";

$id = $_GET['id'] ?? '';

if (!is_numeric($id)) {
    die("Invalid Student ID");
}

$result = getStudentById($database, $id);
$row = mysqli_fetch_assoc($result);

if (!$row) {
    die("Student Not Found");
}
?>

<form action="../controller/form.php" method="POST">

    <input type="hidden" name="id"
           value="<?php echo $row['id']; ?>">

    <input type="text" name="name"
           value="<?php echo htmlspecialchars($row['name']); ?>">

    <input type="email" name="email"
           value="<?php echo htmlspecialchars($row['email']); ?>">

    <input type="password" name="password"
           placeholder="Enter new password">

    <input type="text" name="address"
           value="<?php echo htmlspecialchars($row['address']); ?>">

    <button type="submit" name="update">Update</button>

</form>