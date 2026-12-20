<?php

session_start();
include "../../db_connection.php";

if(!isset($_SESSION['faculty_id']))
{
    header("Location: faculty_login.php");
    exit();
}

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
            <a class="back-btn" title="Previous Page" href="mark.php"><img src="../../images_svg/box-arrow-left.svg" alt="back-button"></a>
            <h1 class="report">Attendance Report</h1>
            <div></div>
        </nav>
        <h2 class="subject-name">Artificial Intelligence - BCA3</h2>
        <table class="table table-bordered text-center align-middle">
            <tr class="table-dark fs-3">
                <th>Sl. No</th>
                <th>Student Code</th>
                <th>Name</th>
                <th>Attendance %</th>
            </tr>
            <tr class="table-warning fs-3">
                <td>1</td>
                <td>U02AR23S0004</td>
                <td>Prajwal Bambadkar</td>
                <td>85%</td>
            </tr>
        </table>
        <div class="download-box">
            <button onclick="window.print()" class="btn btn-primary">Download Report</button>
        </div>
    </main>
</body>
</html>