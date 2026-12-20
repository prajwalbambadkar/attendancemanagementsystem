<?php

session_start();
include "../db_connection.php";

if(!isset($_SESSION['admin_id']))
{
    header("Location: admin_login.html");
    exit();
}

$admin_id = $_SESSION['admin_id'];

$select = "SELECT * FROM admin WHERE id='$admin_id'";

$result = mysqli_query($conn,$select);

$row = mysqli_fetch_assoc($result);


if(isset($_POST['editAdmin'])){

    $code = $_POST['adminCode'];
    $name = $_POST['adminName'];
    $email = $_POST['adminEmail'];
    $password = $_POST['adminPassword'];

    $sql = "UPDATE admin SET

            code='$code',
            name='$name',
            email='$email',
            password='$password'

            WHERE id='$admin_id'";

    $update = mysqli_query($conn,$sql);

    if($update){

        echo "<script>
                alert('Admin Updated Successfully');
                window.location='admindashboard.php';
              </script>";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="css/add-edit.css">

</head>

<body>

<main>

    <form action="#" method="post">

        <div class="heading-section">

            <h1 class="heading">
                Edit Admin
            </h1>

        </div>

        <div class="mb-3">

            <label class="form-label" for="adminCode">
                Admin Code :
            </label>

            <input class="form-control"
            type="text"
            name="adminCode"
            id="adminCode"
            required
            value="<?php echo $row['code']; ?>">

        </div>

        <div class="mb-3">

            <label class="form-label" for="adminName">
                Name :
            </label>

            <input class="form-control"
            type="text"
            name="adminName"
            id="adminName"
            required
            value="<?php echo $row['name']; ?>">

        </div>

        <div class="mb-3">

            <label class="form-label" for="adminEmail">
                Email :
            </label>

            <input class="form-control"
            type="email"
            name="adminEmail"
            id="adminEmail"
            required
            value="<?php echo $row['email']; ?>">

        </div>

        <div class="mb-3">

            <label class="form-label" for="adminPassword">
                Password :
            </label>

            <div class="password-box">

                <input class="form-control"
                type="password"
                name="adminPassword"
                id="adminPassword"
                required
                value="<?php echo $row['password']; ?>">

                <img id="eye-image"
                onclick="togglePassword()"
                src="../images_svg/eye-slash-fill.svg"
                alt="password-eye">

            </div>

        </div>

        <div class="mt-5 d-flex flex-column gap-4">

            <button class="btn btn-danger" type="reset">
                Clear
            </button>

            <button class="btn btn-success"
            type="submit"
            name="editAdmin">

                Save Admin

            </button>

        </div>

    </form>

</main>

<script>

function togglePassword() {

    const x = document.getElementById("adminPassword");

    let img = document.getElementById("eye-image");

    if (x.type === "password") {

        x.type = "text";

        img.src = "../images_svg/eye-slash.svg";

    }
    else {

        x.type = "password";

        img.src = "../images_svg/eye-slash-fill.svg";
    }
}

</script>

</body>
</html>