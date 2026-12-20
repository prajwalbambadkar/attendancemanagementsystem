<?php

session_start();
include "../../db_connection.php";

if(!isset($_SESSION['admin_id']))
{
    header("Location: admin_login.html");
    exit();
}

$faculty_id = $_GET['faculty_id'];

$select = "SELECT * FROM faculty WHERE id='$faculty_id'";

$result = mysqli_query($conn,$select);

$row = mysqli_fetch_assoc($result);


if(isset($_POST['editFaculty'])){

    $code = $_POST['facultyCode'];
    $name = $_POST['facultyName'];
    $email = $_POST['facultyEmail'];
    $contact = $_POST['facultyContact'];
    $gender = $_POST['facultyGender'];
    $password = $_POST['facultyPassword'];

    $sql = "UPDATE faculty SET

            code='$code',
            name='$name',
            email='$email',
            contact='$contact',
            gender='$gender',
            password='$password'

            WHERE id='$faculty_id'";

    $update = mysqli_query($conn,$sql);

    if($update){

        echo "<script>
                alert('Faculty Updated Successfully');
                window.location='view.php';
              </script>";
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Faculty</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="../css/add-edit.css">
<body>
    <main>
        <form action="#" method="post">
            <div class="heading-section">
                <h1 class="heading">Edit Faculty</h1>
            </div>

            <div class="mb-3">
                <label class="form-label" for="facultyCode">Faculty Code :</label>
                <input class="form-control" type="text" name="facultyCode" id="facultyCode" required value="<?php  echo $row['code'] ?>">
            </div>

            <div class="mb-3">
                <label class="form-label" for="facultyName">Name :</label>
                <input class="form-control" type="text" name="facultyName" id="facultyName" required value="<?php  echo $row['name'] ?>">
            </div>

            <div class="mb-3">
                <label class="form-label" for="facultyGender">Gender :</label>
                <?php
                    $gender = $row['gender'];
                ?>
                <select class="form-select fs-3" name="facultyGender" id="facultyGender" required>
                    <option value="">-- Select --</option>
                    <option value="Female" <?php if($gender == "Female") echo 'selected' ?>>Female</option>
                    <option value="Male" <?php if($gender == "Male") echo 'selected' ?>>Male</option>
                    <option value="Others" <?php if($gender == "Others") echo 'selected' ?>>Others</option>
                </select>
            </div>
            
            <div class="mb-3">
                <label class="form-label" for="facultyContact">Contact :</label>
                <input class="form-control" type="tel" minlength="10" maxlength="10" name="facultyContact" id="facultyContact" required value="<?php  echo $row['contact'] ?>">
            </div>

            <div class="mb-3">            
                <label class="form-label" for="facultyEmail">Email :</label>
                <input class="form-control" type="email" name="facultyEmail" id="facultyEmail" required value="<?php  echo $row['email'] ?>">
            </div>

            <div class="mb-3">
                <label class="form-label" for="facultyPassword">Password :</label>
                <div class="password-box">
                    <input class="form-control" type="password" name="facultyPassword" id="facultyPassword" required value="<?php  echo $row['password'] ?>">
                    <img id="eye-image" onclick="togglePassword()" src="../../images_svg/eye-slash-fill.svg" alt="password-eye">
                </div>
            </div>

            <div class="mt-5 d-flex flex-column gap-4">
                <button class="btn btn-danger" type="reset">Clear</button>
                <button class="btn btn-success" type="submit" name="editFaculty">Save Faculty</button>
            </div>
        </form>
    </main>
    <script>
        function togglePassword() {
        const x = document.getElementById("facultyPassword");
        let img = document.getElementById("eye-image");
        if (x.type === "password") {
            x.type = "text";
            img.src = "../../images_svg/eye-slash.svg";

        } else {
            x.type = "password";
            img.src = "../../images_svg/eye-slash-fill.svg";
        }
        }
    </script>
</body>
</html>