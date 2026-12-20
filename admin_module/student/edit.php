<?php

session_start();
include "../../db_connection.php";

if(!isset($_SESSION['admin_id']))
{
    header("Location: admin_login.html");
    exit();
}
$student_id = $_GET['student_id'];

$select = "SELECT * FROM student WHERE id='$student_id'";

$result = mysqli_query($conn,$select);

$row = mysqli_fetch_assoc($result);


if(isset($_POST['editStudent'])){

    $code = $_POST['studentCode'];
    $name = $_POST['studentName'];
    $gender = $_POST['studentGender'];
    $contact = $_POST['studentContact'];
    $email = $_POST['studentEmail'];
    $password = $_POST['studentPassword'];

    $sql = "UPDATE student SET

            code='$code',
            name='$name',
            email='$email',
            contact='$contact',
            gender='$gender',
            password='$password'

            WHERE id='$student_id'";

    $update = mysqli_query($conn,$sql);

    if($update){

        echo "<script>
                alert('Student Updated Successfully!');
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
    <title>Add Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="../css/add-edit.css">
<body>
    <main>
        <form action="#" method="post">
            <div class="heading-section">
                <h1 class="heading">Edit Student</h1>
            </div>

            <div class="mb-3">
                <label class="form-label" for="studentCode">Student Code :</label>
                <input class="form-control" type="text" name="studentCode" id="studentCode" required value="<?php echo $row['code'] ?>">
            </div>

            <div class="mb-3">
                <label class="form-label" for="studentName">Name :</label>
                <input class="form-control" type="text" name="studentName" id="studentName" required value="<?php echo $row['name'] ?>">
            </div>

            <div class="mb-3">
                <label class="form-label" for="studentClass">Class :</label>
                <input class="form-control" type="text" name="" id="" readonly value="<?php echo $row['class_id'] ?>">
            </div>

            <div class="mb-3">
                <label class="form-label" for="studentGender">Gender :</label>
                <select class="form-select fs-3" name="studentGender" id="studentGender" required>
                    <?php $gender = $row['gender'] ?>
                    <option value="">-- Select --</option>
                    <option value="Female" <?php if($gender == "Female") echo 'selected' ?>>Female</option>
                    <option value="Male" <?php if($gender == "Male") echo 'selected' ?>>Male</option>
                    <option value="Others" <?php if($gender == "Others") echo 'selected' ?>>Others</option>
                </select>
            </div>
            
            <div class="mb-3">
                <label class="form-label" for="studentContact">Contact :</label>
                <input class="form-control" type="tel" minlength="10" maxlength="10" name="studentContact" id="studentContact" required value="<?php echo $row['contact'] ?>">
            </div>

            <div class="mb-3">            
                <label class="form-label" for="studentEmail">Email :</label>
                <input class="form-control" type="email" name="studentEmail" id="studentEmail" required value="<?php echo $row['email'] ?>">
            </div>

            <div class="mb-3">
                <label class="form-label" for="studentPassword">Password :</label>
                <div class="password-box">
                    <input class="form-control" type="text" name="studentPassword" id="studentPassword" required value="<?php echo $row['password'] ?>">
                    <img id="eye-image" onclick="togglePassword()" src="../../images_svg/eye-slash-fill.svg" alt="password-eye">
                </div>
            </div>

            <div class="mt-5 d-flex flex-column gap-4">
                <button class="btn btn-danger" type="reset">Clear</button>
                <button class="btn btn-success" type="submit" name="editStudent">Save Student</button>
            </div>
        </form>
    </main>
    <script>
        function togglePassword() {
        const x = document.getElementById("studentPassword");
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