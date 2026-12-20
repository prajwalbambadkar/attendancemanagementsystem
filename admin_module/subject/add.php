<?php

session_start();
include "../../db_connection.php";

if(!isset($_SESSION['admin_id']))
{
    header("Location: admin_login.html");
    exit();
}


if(isset($_POST['addSubject'])){

    $code = $_POST['subjectCode'];
    $name = $_POST['subjectName'];
    $class = $_POST['subjectClass'];
    $faculty = $_POST['studentFaculty'];

    $sql = "INSERT INTO subject
            (code,name,class_id,faculty_id)

            VALUES

            ('$code','$name','$class','$faculty')";

    $result = mysqli_query($conn,$sql);

    if($result){

        echo "<script>
                alert('Subject Added Successfully');
                window.location='view.php';
              </script>";
    }
    else{

        echo "<script>
                alert('Failed to Add Subject');
              </script>";
    }
}

$classQuery = "SELECT * FROM classes";
$classResult = mysqli_query($conn,$classQuery);


$facultyQuery = "SELECT * FROM faculty";
$facultyResult = mysqli_query($conn,$facultyQuery);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Subject</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="../css/add-edit.css">

<body>

    <main>

        <form action="#" method="post">

            <div class="heading-section">
                <h1 class="heading">Add Subject</h1>
            </div>

            <div class="mb-3">

                <label class="form-label" for="subjectCode">
                    Subject Code :
                </label>

                <input class="form-control"
                type="text"
                name="subjectCode"
                id="subjectCode"
                required>

            </div>

            <div class="mb-3">

                <label class="form-label" for="subjectName">
                    Name :
                </label>

                <input class="form-control"
                type="text"
                name="subjectName"
                id="subjectName"
                required>

            </div>

            <div class="mb-3">

                <label class="form-label" for="subjectClass">
                    Class :
                </label>

                <select class="form-select fs-3"
                name="subjectClass"
                id="subjectClass"
                required>

                    <option value="">
                        -- Select --
                    </option>

                    <?php

                    while($classRow = mysqli_fetch_assoc($classResult)){

                    ?>

                    <option value="<?php echo $classRow['id']; ?>">

                        <?php echo $classRow['name']; ?>

                    </option>

                    <?php

                    }

                    ?>

                </select>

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

                    <option value="<?php echo $facultyRow['id']; ?>">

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
                name="addSubject">

                    Save Subject

                </button>

            </div>

        </form>

    </main>

</body>
</html>