<?php

session_start();
include "../../db_connection.php";

if(!isset($_SESSION['faculty_id']))
{
    header("Location: ../faculty_login.php");
    exit();
}

$faculty_id = $_SESSION['faculty_id'];

if(!isset($_GET['subject_id']))
{
    header("Location: ../facultydashboard.php");
    exit();
}

$subject_id = $_GET['subject_id'];


$subjectQuery = "SELECT
                subject.*,
                classes.name AS class_name

                FROM subject

                INNER JOIN classes
                ON subject.class_id = classes.id

                WHERE subject.id='$subject_id'
                AND subject.faculty_id='$faculty_id'";

$subjectResult = mysqli_query($conn,$subjectQuery);

$subject = mysqli_fetch_assoc($subjectResult);


$date = "";
$session_no = "";
$show_students = false;


if(isset($_POST['startAttendance']))
{
    $date = $_POST['attendance_date'];
    $session_no = $_POST['session_no'];

    $today = date("Y-m-d");

    $edit_mode = false;


    // FUTURE DATE BLOCK

    if($date > $today)
    {
        echo "
        <script>
            alert('Cannot mark attendance for future date');
        </script>
        ";
    }

    else
    {

        // PREVIOUS SESSION CHECK

        if($session_no > 1)
        {
            $previous_session = $session_no - 1;

            $checkPrevious = "SELECT * FROM attendance

                            WHERE subject_id='$subject_id'
                            AND attendance_date='$date'
                            AND session_no='$previous_session'

                            LIMIT 1";

            $previousResult = mysqli_query($conn,$checkPrevious);

            if(mysqli_num_rows($previousResult) == 0)
            {
                echo "
                <script>
                    alert('Please complete previous session first');
                </script>
                ";
            }

            else
            {

                // CHECK CURRENT SESSION ATTENDANCE

                $checkAttendance = "SELECT * FROM attendance

                                    WHERE subject_id='$subject_id'
                                    AND attendance_date='$date'
                                    AND session_no='$session_no'

                                    LIMIT 1";

                $attendanceResult = mysqli_query($conn,$checkAttendance);


                // OLD DATE

                if($date < $today)
                {

                    if(mysqli_num_rows($attendanceResult) > 0)
                    {
                        $show_students = true;
                        $edit_mode = true;
                    }

                    else
                    {
                        echo "
                        <script>
                            alert('No attendance found for this date and session');
                        </script>
                        ";
                    }

                }

                // TODAY DATE

                else
                {

                    if(mysqli_num_rows($attendanceResult) > 0)
                    {
                        $show_students = true;
                        $edit_mode = true;
                    }

                    else
                    {
                        $show_students = true;
                    }

                }

            }

        }

        // SESSION 1

        else
        {

            $checkAttendance = "SELECT * FROM attendance

                                WHERE subject_id='$subject_id'
                                AND attendance_date='$date'
                                AND session_no='$session_no'

                                LIMIT 1";

            $attendanceResult = mysqli_query($conn,$checkAttendance);


            // OLD DATE

            if($date < $today)
            {

                if(mysqli_num_rows($attendanceResult) > 0)
                {
                    $show_students = true;
                    $edit_mode = true;
                }

                else
                {
                    echo "
                    <script>
                        alert('No attendance found for this date and session');
                    </script>
                    ";
                }

            }

            // TODAY DATE

            else
            {

                if(mysqli_num_rows($attendanceResult) > 0)
                {
                    $show_students = true;
                    $edit_mode = true;
                }

                else
                {
                    $show_students = true;
                }

            }

        }

    }
}


if(isset($_POST['saveAttendance']))
{
    $date = $_POST['attendance_date'];
    $session_no = $_POST['session_no'];

    foreach($_POST['attendance'] as $student_id => $status)
    {

        $checkAttendance = "SELECT * FROM attendance

                            WHERE subject_id='$subject_id'
                            AND student_id='$student_id'
                            AND attendance_date='$date'
                            AND session_no='$session_no'";

        $checkResult = mysqli_query($conn,$checkAttendance);


        if(mysqli_num_rows($checkResult) > 0)
        {

            $update = "UPDATE attendance SET

                        status='$status'

                        WHERE subject_id='$subject_id'
                        AND student_id='$student_id'
                        AND attendance_date='$date'
                        AND session_no='$session_no'";

            mysqli_query($conn,$update);

        }
        else
        {

            $insert = "INSERT INTO attendance

                        (subject_id,student_id,attendance_date,session_no,status)

                        VALUES

                        ('$subject_id','$student_id','$date','$session_no','$status')";

            mysqli_query($conn,$insert);

        }
    }

    echo "
    <script>
        alert('Attendance Saved Successfully');
        window.location='mark.php?subject_id=$subject_id';
    </script>
    ";
}


$studentQuery = "SELECT * FROM student
                WHERE class_id='".$subject['class_id']."'";

$studentResult = mysqli_query($conn,$studentQuery);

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
            <a class="back-button"title="Previous Page" href="../facultydashboard.php"><img src="../../images_svg/box-arrow-left.svg" alt="back-button"></a>
        </div>

        <h1>Mark Attendance</h1>

        <a class="btn btn-danger" href="../faculty_logout.php">LogOut</a>

    </div>

</header>


<form action="#" method="POST">

<nav>

    <div class="subject-bar d-flex justify-content-between align-items-center p-3">
        <h3><?php echo $subject['name']; ?> - <?php echo $subject['class_name']; ?></h3>
        <a class="btn btn-secondary" href="report.php?subject_id=<?php echo $subject_id; ?>">View Report</a>
    </div>


    <div class="time-date-session d-flex justify-content-between align-items-center bg-success">
        <div class="ms-3 text-white">
            <h4>Date : <?php echo date("l, F d, Y"); ?></h4>
            <h4>Time : <?php echo date("h:i:s a"); ?></h4>
        </div>

        <div class="date-session">
            <input class="fs-4 form-control" type="date" name="attendance_date" required value="<?php echo $date; ?>">
            <select class="form-select fs-4" name="session_no" required>
                <option value="">-- session no --</option>
                <option value="1">1</option>
                <option value="2">2</option>
                <option value="3">3</option>
                <option value="4">4</option>
            </select>

            <button class="btn btn-primary" type="submit" name="startAttendance">Mark Attendance</button>
        </div>
    </div>

</nav>


<?php

if($show_students)
{

?>

<main>

    <table class="table table-dark text-center align-middle table-bordered fs-3">

        <tr>
            <th rowspan="2">Sl. No</th>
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

        while($student = mysqli_fetch_assoc($studentResult))
        {

        ?>

        <tr class="table-light align-middle fs-2">

            <td><?php echo $sl_no; ?></td>

            <td><?php echo $student['code']; ?></td>

            <td><?php echo $student['name']; ?></td>

            <td><input class="attendanceStatusPresent" type="radio" name="attendance[<?php echo $student['id']; ?>]" value="Present" checked></td>

            <td><input class="attendanceStatusAbsent" type="radio" name="attendance[<?php echo $student['id']; ?>]" value="Absent"></td>

        </tr>

        <?php

        $sl_no++;

        }

        ?>

    </table>

</main>


<footer>

    <div class="save-btn">
        <button class="btn btn-success" type="submit" name="saveAttendance">Save & End Class</button>
    </div>

</footer>

<?php

}

?>

</form>

<script src="../../index.js"></script>

</body>
</html>
