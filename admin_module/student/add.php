<?php

session_start();
include "../../db_connection.php";

if(!isset($_SESSION['admin_id']))
{
    header("Location: admin_login.html");
    exit();
}
if(isset($_POST['addStudent']))
{
    $code = $_POST['studentCode'];
    $name = $_POST['studentName'];
    $class_id = $_POST['studentClass'];
    $gender = $_POST['studentGender'];
    $contact = $_POST['studentContact'];
    $email = $_POST['studentEmail'];
    $password = $_POST['studentPassword'];

    $sql = "INSERT INTO student (code, name, email, contact, gender, class_id, password)
            VALUES ('$code','$name','$email','$contact','$gender','$class_id','$password')";

    $result = mysqli_query($conn,$sql);

    if($result){

        echo "<script>
                alert('Student Added Successfully');
                window.location='view.php';
              </script>";
    }
    else{

        echo "<script>
                alert('Failed to Add Student');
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
                <h1 class="heading">Add Student</h1>
            </div>

            <div class="mb-3">
                <label class="form-label" for="studentCode">Student Code :</label>
                <input class="form-control" type="text" name="studentCode" id="studentCode" required>
            </div>

            <div class="mb-3">
                <label class="form-label" for="studentName">Name :</label>
                <input class="form-control" type="text" name="studentName" id="studentName" required>
            </div>

            <div class="mb-3">
                <label class="form-label" for="studentClass">Class :</label>
                <select class="form-select fs-3" name="studentClass" id="studentClass" required>
                        <?php
                            $sql = "SELECT * FROM classes";

                            $result = mysqli_query($conn, $sql);
                            ?>

                            <option value="">Select Class</option>

                            <?php
                                while($row = mysqli_fetch_assoc($result))
                                {
                                ?>

                                    <option value="<?php echo $row['id']; ?>"><?php echo $row['name']; ?></option>

                                <?php
                                }
                            ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label" for="studentGender">Gender :</label>
                <select class="form-select fs-3" name="studentGender" id="studentGender" required>
                    <option value="">-- Select --</option>
                    <option value="Female">Female</option>
                    <option value="Male">Male</option>
                    <option value="Others">Others</option>
                </select>
            </div>
            
            <div class="mb-3">
                <label class="form-label" for="studentContact">Contact :</label>
                <input class="form-control" type="tel" minlength="10" maxlength="10" name="studentContact" id="studentContact" required>
            </div>

            <div class="mb-3">            
                <label class="form-label" for="studentEmail">Email :</label>
                <input class="form-control" type="email" name="studentEmail" id="studentEmail" required>
            </div>

            <div class="mb-3">
                <label class="form-label" for="studentPassword">Password :</label>
                <div class="password-box">
                    <input class="form-control" type="password" name="studentPassword" id="studentPassword" required>
                    <img id="eye-image" onclick="togglePassword()" src="../../images_svg/eye-slash-fill.svg" alt="password-eye">
                </div>
            </div>

            <div class="mt-5 d-flex flex-column gap-4">
                <button class="btn btn-danger" type="reset">Clear</button>
                <button class="btn btn-success" type="submit" name="addStudent">Save Student</button>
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