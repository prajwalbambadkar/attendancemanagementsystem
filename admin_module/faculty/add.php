<?php

session_start();
include "../../db_connection.php";

if(!isset($_SESSION['admin_id']))
{
    header("Location: admin_login.html");
    exit();
}


if(isset($_POST['addFaculty'])){

    $code = $_POST['facultyCode'];
    $name = $_POST['facultyName'];
    $email = $_POST['facultyEmail'];
    $contact = $_POST['facultyContact'];
    $gender = $_POST['facultyGender'];
    $password = $_POST['facultyPassword'];

    $sql = "INSERT INTO faculty
            (code,name,email,contact,gender,password)

            VALUES

            ('$code','$name','$email','$contact','$gender','$password')";

    $result = mysqli_query($conn,$sql);

    if($result){

        echo "<script>
                alert('Faculty Added Successfully');
                window.location='view.php';
              </script>";
    }
    else{

        echo "<script>
                alert('Failed to Add Faculty');
              </script>";
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Faculty</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="../css/add-edit.css">
<body>
    <main>
        <form action="#" method="post">
            <div class="heading-section">
                <h1 class="heading">Add Faculty</h1>
            </div>

            <div class="mb-3">
                <label class="form-label" for="facultyCode">Faculty Code :</label>
                <input class="form-control" type="text" name="facultyCode" id="facultyCode" required>
            </div>

            <div class="mb-3">
                <label class="form-label" for="facultyName">Name :</label>
                <input class="form-control" type="text" name="facultyName" id="facultyName" required>
            </div>

            <div class="mb-3">
                <label class="form-label" for="facultyGender">Gender :</label>
                <select class="form-select fs-3" name="facultyGender" id="facultyGender" required>
                    <option value="">-- Select --</option>
                    <option value="Female">Female</option>
                    <option value="Male">Male</option>
                    <option value="Others">Others</option>
                </select>
            </div>
            
            <div class="mb-3">
                <label class="form-label" for="facultyContact">Contact :</label>
                <input class="form-control" type="tel" minlength="10" maxlength="10" name="facultyContact" id="facultyContact" required>
            </div>

            <div class="mb-3">            
                <label class="form-label" for="facultyEmail">Email :</label>
                <input class="form-control" type="email" name="facultyEmail" id="facultyEmail" required>
            </div>

            <div class="mb-3">
                <label class="form-label" for="facultyPassword">Password :</label>
                <div class="password-box">
                    <input class="form-control" type="password" name="facultyPassword" id="facultyPassword" required>
                    <img id="eye-image" onclick="togglePassword()" src="../../images_svg/eye-slash-fill.svg" alt="password-eye">
                </div>
            </div>

            <div class="mt-5 d-flex flex-column gap-4">
                <button class="btn btn-danger" type="reset">Clear</button>
                <button class="btn btn-success" type="submit" name="addFaculty">Save Faculty</button>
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