<?php

session_start();

include '../db_connection.php';

if(isset($_POST['login']))
{
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM faculty
            WHERE (email='$username' OR code='$username')
            AND password='$password'";

    $result = mysqli_query($conn,$sql);

    if(mysqli_num_rows($result) > 0)
    {
        $row = mysqli_fetch_assoc($result);

        $_SESSION['faculty_id'] = $row['id'];
        $_SESSION['faculty_name'] = $row['name'];

        header("Location: facultydashboard.php");
    }
    else
    {
        echo "
        <script>
            alert('Invalid Login Details');
            window.location.href='faculty_login.php';
        </script>
        ";
    }
}

?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Faculty Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="../index.css">

</head>

<body>

    <div class="container">

        <h1>Faculty Login</h1>

        <form action="faculty_login.php" method="POST">

            <div class="input-box">
                <label>Email or User ID</label>
                <input type="text" name="username" required>
            </div>

            <div class="input-box">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>

            <button type="submit" class="btn" name="login">
                Login
            </button>

        </form>

        <div class="links">
            <a href="faculty_forgot_password.php">
                Forgot Password?
            </a>
        </div>
        <div class="links">
            <a href="../index.php">← Change User</a>
        </div>

    </div>

</body>

</html>