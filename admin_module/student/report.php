<?php

session_start();
include "../../db_connection.php";

if(!isset($_SESSION['admin_id']))
{
    header("Location: admin_login.html");
    exit();
}

$class_id = $_GET['class_id'];

$sql = "SELECT 
                            student.code,
                            student.name,
                            student.contact,
                            (
                                SUM(
                                    CASE 
                                        WHEN attendance.status = 'Present' 
                                        THEN 1 
                                        ELSE 0 
                                    END
                                ) * 100.0 / COUNT(attendance.id)
                            ) AS attendance_percentage

                            FROM student

                            LEFT JOIN attendance
                            ON student.id = attendance.student_id

                            WHERE student.class_id = '$class_id'

                            GROUP BY student.id";

$sql2 = "SELECT name from classes WHERE id = '$class_id' ";
$result2 = mysqli_query($conn, $sql2);
$row2 = mysqli_fetch_assoc($result2);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="../css/report.css">
</head>
<body>      
    <main>
        <nav>
            <a class="back-btn" title="Previous Page" href="view.php"><img src="../../images_svg/box-arrow-left.svg" alt="back-button"></a>
            <h1 class="report">Attendance Report - <?php echo $row2['name']; ?></h1>
            <div></div>
        </nav>
    <main>
        <table class="table table-bordered text-center align-middle">
            <tr class="table-dark fs-3">
                <th>Sl. No</th>
                <th>Student Code</th>
                <th>Name</th>
                <th>Attendance %</th>
            </tr>
            <?php
            $result = mysqli_query($conn, $sql);
            
            $sl_no = 1 ;
            while($row = mysqli_fetch_assoc($result))
            {
            ?>
            <tr class="table-warning fs-3">
                <td><?php echo $sl_no; ?></td>
                <td><?php echo $row['code']; ?></td>
                <td><?php echo $row['name']; ?></td>
                <td><?php echo round($row['attendance_percentage'],2); ?>%</td>
            </tr>
            <?php
            $sl_no++;
            }
            ?>
        </table>
        <div class="download-box">
            <button onclick="window.print()" class="btn btn-primary">Download Report</button>
        </div>
    </main>
</body>
</html>