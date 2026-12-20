<?php

session_start();
include "../db_connection.php";

if(!isset($_SESSION['faculty_id']))
{
    header("Location: faculty_login.php");
    exit();
}

$faculty_id = $_SESSION['faculty_id'];


$facultyQuery = "SELECT * FROM faculty
                 WHERE id='$faculty_id'";

$facultyResult = mysqli_query($conn,$facultyQuery);

$faculty = mysqli_fetch_assoc($facultyResult);


$subjectQuery = "SELECT * FROM subject
                 WHERE faculty_id='$faculty_id'";

$subjectResult = mysqli_query($conn,$subjectQuery);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faculty Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="css/facultydashboard.css">

</head>

<body>

<header>

    <div class="faculty bg-warning">

        <h2>Faculty : <?php echo $faculty['code']; ?> (<?php echo $faculty['name']; ?>) </h2>

        <a class="btn btn-danger" href="faculty_logout.php">LogOut</a>

    </div>

</header>

<main>

    <section>

        <h1 class="subject-list-heading">
            My Subjects
        </h1>

        <div class="subjectList">

            <?php

            while($subject = mysqli_fetch_assoc($subjectResult))
            {

            ?>

            <a class="btn btn-primary subject-btn" href="attendance/markattendance.php?subject_id=<?php echo $subject['id']; ?>"> <?php echo $subject['name']; ?></a>

            <?php

            }

            ?>

        </div>

    </section>

</main>

</body>
</html>