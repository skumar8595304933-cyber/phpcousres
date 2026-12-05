<?php
require_once "../model/query.php";

$result = getalldata($database);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student List</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">
   <a href="../index.php" class="btn btn-danger btn-sm">
                            Home
                        </a>
<div class="border rounded-3 overflow-auto">

    <table class="table table-striped mb-0">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">Name</th>
                <th scope="col">Email</th>
                <th scope="col">Address</th>
                <th scope="col">Action</th>
            </tr>
        </thead>

        <tbody>

            <?php
            $i = 1;

            while ($row = mysqli_fetch_assoc($result)) {
            ?>

                <tr>
                    <th scope="row"><?php echo $i++; ?></th>

                    <td><?php echo htmlspecialchars($row['name']); ?></td>

                    <td><?php echo htmlspecialchars($row['email']); ?></td>

                    <td><?php echo htmlspecialchars($row['address']); ?></td>

                    <td>
                        <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-primary btn-sm">
                            Edit
                        </a>

                        <a href="../controller/form.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm">
                            Delete
                        </a>
                    </td>
                </tr>

            <?php
            }
            ?>

        </tbody>
    </table>

</div>

</body>
</html>
