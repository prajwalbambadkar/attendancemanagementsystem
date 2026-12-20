<?php

include '../db_connection.php';

if(isset($_POST['reset']))
{
    $username = $_POST['username'];
    $old_password = $_POST['old_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    if($new_password != $confirm_password)
    {
        echo "
        <script>
            alert('New Password and Confirm Password do not match');
            window.location.href='faculty_forgot_password.html';
        </script>
        ";
        exit();
    }

    $sql = "SELECT * FROM faculty
            WHERE (email='$username' OR faculty_code='$username')
            AND password='$old_password'";

    $result = mysqli_query($conn,$sql);

    if(mysqli_num_rows($result) > 0)
    {
        $update = "UPDATE faculty
                SET password='$new_password'
                WHERE (email='$username' OR faculty_code='$username')";

        if(mysqli_query($conn,$update))
        {
            echo "
            <script>
                alert('Password Updated Successfully');
                window.location.href='faculty_login.html';
            </script>
            ";
        }
        else
        {
            echo "
            <script>
                alert('Password Update Failed');
                window.location.href='faculty_forgot_password.html';
            </script>
            ";
        }
    }
    else
    {
        echo "
        <script>
            alert('Invalid Email/User ID or Old Password');
            window.location.href='faculty_forgot_password.html';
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

    <title>Faculty Reset Password</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="../index.css">

</head>

<body>

    <div class="container">

        <h1>Reset Password</h1>

        <p>Enter your details</p>

        <form action="faculty_reset_password.php" method="POST">

            <div class="input-box">
                <label>Email or User ID</label>
                <input type="text" name="username" required>
            </div>

            <div class="input-box">
                <label>Old Password</label>
                <input type="password" name="old_password" required>
            </div>

            <div class="input-box">
                <label>New Password</label>
                <input type="password" name="new_password" required>
            </div>

            <div class="input-box">
                <label>Confirm Password</label>
                <input type="password" name="confirm_password" required>
            </div>

            <button type="submit" class="btn" name="reset">
                Reset Password
            </button>

            <div class="links">
                <a href="faculty_login.html">
                    ← Back to Login
                </a>
            </div>
        </form>

    </div>

</body>

</html>