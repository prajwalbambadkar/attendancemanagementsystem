<?php

session_start();
include "../../db_connection.php";

if(!isset($_SESSION['admin_id']))
{
    header("Location: admin_login.html");
    exit();
}

$subject_id = $_GET['subject_id'];

$select = "SELECT

            subject.*,
            classes.name AS class_name

            FROM subject

            LEFT JOIN classes
            ON subject.class_id = classes.id

            WHERE subject.id='$subject_id'";

$result = mysqli_query($conn,$select);

$row = mysqli_fetch_assoc($result);


if(isset($_POST['editSubject'])){

    $code = $_POST['subjectCode'];
    $name = $_POST['subjectName'];
    $faculty = $_POST['studentFaculty'];

    $sql = "UPDATE subject SET

            code='$code',
            name='$name',
            faculty_id='$faculty'

            WHERE id='$subject_id'";

    $update = mysqli_query($conn,$sql);

    if($update){

        echo "<script>
                alert('Subject Updated Successfully');
                window.location='view.php';
              </script>";
    }
}


$facultyQuery = "SELECT * FROM faculty";

$facultyResult = mysqli_query($conn,$facultyQuery);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Subject</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="../css/add-edit.css">

<body>

    <main>

        <form action="#" method="post">

            <div class="heading-section">
                <h1 class="heading">Edit Subject</h1>
            </div>

            <div class="mb-3">

                <label class="form-label" for="subjectCode">
                    Subject Code :
                </label>

                <input class="form-control"
                type="text"
                name="subjectCode"
                id="subjectCode"
                required
                value="<?php echo $row['code']; ?>">

            </div>

            <div class="mb-3">

                <label class="form-label" for="subjectName">
                    Name :
                </label>

                <input class="form-control"
                type="text"
                name="subjectName"
                id="subjectName"
                required
                value="<?php echo $row['name']; ?>">

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Class :
                </label>

                <input class="form-control"
                type="text"
                value="<?php echo $row['class_name']; ?>"
                readonly>

            </div>

            <div class="mb-3">

                <label class="form-label" for="studentFaculty">
                    Faculty :
                </label>

                <select class="form-select fs-3"
                name="studentFaculty"
                id="studentFaculty"
                required>

                    <option value="">
                        -- Select --
                    </option>

                    <?php

                    while($facultyRow = mysqli_fetch_assoc($facultyResult)){

                    ?>

                    <option
                    value="<?php echo $facultyRow['id']; ?>"

                    <?php
                    if($facultyRow['id'] == $row['faculty_id'])
                    echo "selected";
                    ?>>

                    <?php echo $facultyRow['name']; ?>

                    </option>

                    <?php

                    }

                    ?>

                </select>

            </div>

            <div class="mt-5 d-flex flex-column gap-4">

                <button class="btn btn-danger" type="reset">
                    Clear
                </button>

                <button class="btn btn-success"
                type="submit"
                name="editSubject">

                    Save Subject

                </button>

            </div>

        </form>

    </main>

</body>
</html>