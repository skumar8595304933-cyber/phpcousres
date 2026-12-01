<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form</title>
</head>

<body>

    <form action="controller/form.php" method="POST">

        <label>Name:</label>
        <input type="text" name="name" placeholder="Enter your name" required>

        <br><br>

        <label>Email:</label>
        <input type="email" name="email" placeholder="Enter your email" required>

        <br><br>

        <label>Password:</label>
        <input type="password" name="password" placeholder="Enter password" required>

        <br><br>

        <label>Address:</label>
        <textarea name="address" rows="4" cols="30" placeholder="Enter your address"></textarea>

        <br><br>
        <button>
                    <a href="./view/allusers.php">view users</a>

        </button>
        <button type="submit">Submit</button>

    </form>

</body>

</html>