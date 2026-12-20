<?php

session_start();
include "../../db_connection.php";

if (!isset($_SESSION['faculty_id'])) {
    header("Location: faculty_login.php");
    exit();
}

if (!isset($_GET['subject_id'])) {
    header("Location: ../facultydashboard.php");
    exit();
}

$subject_id = (int) $_GET['subject_id'];

$classQuery = "SELECT name, class_id FROM subject WHERE id='$subject_id'";
$classResult = mysqli_query($conn, $classQuery);
$classRow = mysqli_fetch_assoc($classResult);

$class_id = $classRow['class_id'];


// ================= SAVE ATTENDANCE =================

if (isset($_POST['saveAttendance'])) {

    $date = $_GET['attendance_date'];
    $session_no = $_GET['session_no'];

    foreach ($_POST['attendance'] as $student_id => $status) {

        $student_id = (int) $student_id;

        $insert = "INSERT INTO attendance
        (subject_id, student_id, attendance_date, session_no, status)

        VALUES

        ('$subject_id','$student_id','$date','$session_no','$status')";

        mysqli_query($conn, $insert);
    }

    echo "
    <script>
        alert('Attendance Saved Successfully');
        window.location='markattendance.php?subject_id=$subject_id';
    </script>
    ";
}



// ================= UPDATE ATTENDANCE =================

if (isset($_POST['updateAttendance'])) {

    $date = $_GET['attendance_date'];
    $session_no = $_GET['session_no'];

    foreach ($_POST['attendance'] as $student_id => $status) {

        $student_id = (int) $student_id;

        $update = "UPDATE attendance SET

        status='$status'

        WHERE subject_id='$subject_id'
        AND student_id='$student_id'
        AND attendance_date='$date'
        AND session_no='$session_no'";

        mysqli_query($conn, $update);
    }

    echo "
    <script>
        alert('Attendance Updated Successfully');
        window.location='markattendance.php?subject_id=$subject_id';
    </script>
    ";
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mark Attendance</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="../css/markattendance.css">
</head>

<body>

<header>

    <div class="faculty bg-warning">

        <div>
            <a class="back-button" title="Previous Page" href="../facultydashboard.php">
                <img src="../../images_svg/box-arrow-left.svg" alt="back-button">
            </a>
        </div>

        <h1>Mark Attendance</h1>

        <a class="btn btn-danger"
           href="../faculty_logout.php"
           onclick="return confirmLogout()">
            Logout
        </a>

    </div>

</header>



<!-- ================= SELECT DATE & SESSION ================= -->

<form action="" method="POST">

<nav>

    <div class="subject-bar">

        <h3>
            Subject Name : <?php echo $classRow['name']; ?>
        </h3>

        <a class="btn btn-secondary" href="report.php">
            View Report
        </a>

    </div>


    <div class="time-date-session">

        <div class="today-time">

            <h4>
                Date : <?php echo date("l, F d, Y"); ?>
            </h4>

            <h4 id="clock"></h4>

        </div>


        <div class="date-session">

            <input
                class="fs-4 form-control"
                type="date"
                name="date"
                required
            >

            <select
                class="form-select fs-4"
                name="session_no"
                required
            >

                <option value="">-- session no --</option>

                <option value="1">1</option>
                <option value="2">2</option>
                <option value="3">3</option>
                <option value="4">4</option>

            </select>

            <button class="btn btn-primary"
                    type="submit"
                    name="startAttendance">

                Mark Attendance

            </button>

        </div>

    </div>

</nav>

</form>



<?php

if (isset($_POST['startAttendance'])) {

    $today = date("Y-m-d");

    $attendance_date = $_POST['date'];

    $session_no = $_POST['session_no'];

    
    // ================= SESSION ORDER CHECK =================

    if($session_no > 1)
    {
        $previous_session = $session_no - 1;

        $previousCheck = "SELECT * FROM attendance

        WHERE attendance_date='$attendance_date'
        AND session_no='$previous_session'
        AND subject_id='$subject_id'";

        $previousResult = mysqli_query($conn, $previousCheck);

        if(mysqli_num_rows($previousResult) == 0)
        {
            echo "
            <script>
                alert('Please complete Session $previous_session attendance first');
            </script>
            ";

            exit();
        }
    }


    // ================= FUTURE DATE CHECK =================

    if ($attendance_date > $today) {

        echo "
        <script>
            alert('Cannot mark attendance for future date');
        </script>
        ";
    }

    else {

        // ================= CHECK EXISTING ATTENDANCE =================

        $checkQuery = "SELECT * FROM attendance

        WHERE attendance_date='$attendance_date'
        AND session_no='$session_no'
        AND subject_id='$subject_id'";

        $checkResult = mysqli_query($conn, $checkQuery);

        $attendanceExists = mysqli_num_rows($checkResult);



        // ==========================================================
        // ================= UPDATE EXISTING ========================
        // ==========================================================

        if ($attendanceExists > 0) {

?>

<form action="?subject_id=<?php echo $subject_id; ?>&attendance_date=<?php echo $attendance_date; ?>&session_no=<?php echo $session_no; ?>"
      method="POST">

<main>

    <div class="d-flex flex-column text-center">

        <h2>Update Attendance</h2>

        <h3>
            Date : <?php echo $attendance_date; ?>
            |
            Session : <?php echo $session_no; ?>
        </h3>

    </div>


    <table class="table table-dark text-center align-middle table-bordered fs-3">

        <tr>
            <th rowspan="2">Sl. no</th>
            <th rowspan="2">Student Code</th>
            <th rowspan="2">Name</th>
            <th colspan="2">Status</th>
        </tr>

        <tr>
            <th>Present</th>
            <th>Absent</th>
        </tr>


        <?php

        $sl_no = 1;

        while ($attendance = mysqli_fetch_assoc($checkResult)) {

            $status = $attendance['status'];

            $student_id = $attendance['student_id'];

            $studentQuery = "SELECT * FROM student WHERE id='$student_id'";

            $studentResult = mysqli_query($conn, $studentQuery);

            $student = mysqli_fetch_assoc($studentResult);

        ?>

        <tr class="table-light align-middle fs-2">

            <td><?php echo $sl_no; ?></td>

            <td><?php echo $student['code']; ?></td>

            <td><?php echo $student['name']; ?></td>

            <td>
                <input
                    type="radio"
                    name="attendance[<?php echo $student['id']; ?>]"
                    value="Present"
                    <?php if ($status == "Present") echo "checked"; ?>
                >
            </td>

            <td>
                <input
                    type="radio"
                    name="attendance[<?php echo $student['id']; ?>]"
                    value="Absent"
                    <?php if ($status == "Absent") echo "checked"; ?>
                >
            </td>

        </tr>

        <?php
            $sl_no++;
        }
        ?>

    </table>

</main>


<footer>

    <div class="save-btn">

        <button class="btn btn-success"
                type="submit"
                name="updateAttendance">

            Update Attendance

        </button>

    </div>

</footer>

</form>

<?php

        }

        // ==========================================================
        // ================= NEW ATTENDANCE =========================
        // ==========================================================

        else {

            $studentQuery = "SELECT * FROM student WHERE class_id='$class_id'";

            $studentResult = mysqli_query($conn, $studentQuery);

?>

<form action="?subject_id=<?php echo $subject_id; ?>&attendance_date=<?php echo $attendance_date; ?>&session_no=<?php echo $session_no; ?>"
      method="POST">

<main>

    <div class="d-flex flex-column text-center">

        <h2>Mark Attendance</h2>

        <h3>
            Date : <?php echo $attendance_date; ?>
            |
            Session : <?php echo $session_no; ?>
        </h3>

    </div>


    <table class="table table-dark text-center align-middle table-bordered fs-3">

        <tr>
            <th rowspan="2">Sl. no</th>
            <th rowspan="2">Student Code</th>
            <th rowspan="2">Name</th>
            <th colspan="2">Status</th>
        </tr>

        <tr>
            <th>Present</th>
            <th>Absent</th>
        </tr>


        <?php

        $sl_no = 1;

        while ($student = mysqli_fetch_assoc($studentResult)) {

        ?>

        <tr class="table-light align-middle fs-2">

            <td><?php echo $sl_no; ?></td>

            <td><?php echo $student['code']; ?></td>

            <td><?php echo $student['name']; ?></td>

            <td>
                <input
                    type="radio"
                    name="attendance[<?php echo $student['id']; ?>]"
                    value="Present"
                    checked
                >
            </td>

            <td>
                <input
                    type="radio"
                    name="attendance[<?php echo $student['id']; ?>]"
                    value="Absent"
                >
            </td>

        </tr>

        <?php
            $sl_no++;
        }
        ?>

    </table>

</main>


<footer>

    <div class="save-btn">

        <button class="btn btn-success"
                type="submit"
                name="saveAttendance">

            Save Attendance

        </button>

    </div>

</footer>

</form>

<?php

        }

    }

}

?>



<script>

function confirmLogout()
{
    return confirm("Are you sure you want to logout?");
}


// ================= LIVE CLOCK =================

setInterval(() => {

    const now = new Date();

    document.getElementById("clock").innerHTML =
        "Time : " + now.toLocaleTimeString();

}, 1000);

</script>

</body>
</html>