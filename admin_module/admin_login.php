<?php

session_start();

include '../db_connection.php';

if(isset($_POST['login']))
{
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM admin
            WHERE (email='$username' OR code='$username')
            AND password='$password'";

    $result = mysqli_query($conn,$sql);

    if(mysqli_num_rows($result) > 0)
    {
        $row = mysqli_fetch_assoc($result);

        $_SESSION['admin_id'] = $row['id'];
        $_SESSION['admin_name'] = $row['name'];

        header("Location: admindashboard.php");
    }
    else
    {
        echo "
        <script>
            alert('Invalid Login Details');
            window.location.href='admin_login.php';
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

    <title>Admin Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="../index.css">

</head>

<body>

    <div class="container">

        <h1>Admin Login</h1>

        <form action="#" method="POST">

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
            <a href="admin_forgot_password.php">
                Forgot Password?
            </a>
        </div>
        <div class="links">
            <a href="../index.php">← Change User</a>
        </div>

    </div>

</body>

</html>