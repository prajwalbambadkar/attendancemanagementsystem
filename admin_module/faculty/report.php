<?php

session_start();
include "../../db_connection.php";

if(!isset($_SESSION['admin_id']))
{
    header("Location: admin_login.html");
    exit();
}

$sql = "SELECT 
        faculty.id,
        faculty.code,
        faculty.name,
        faculty.email,
        faculty.contact,
        faculty.gender,
        COUNT(subject.id) AS total_subjects

        FROM faculty

        LEFT JOIN subject
        ON faculty.id = subject.faculty_id

        GROUP BY faculty.id";

$result = mysqli_query($conn,$sql);
$row = mysqli_fetch_assoc($result);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faculty Report</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="../css/report.css">
</head>
<body>      
    <main>
        <nav>
            <a class="back-btn" title="Previous Page" href="view.php"><img src="../../images_svg/box-arrow-left.svg" alt="back-button"></a>
            <h1 class="report">Faculty Report</h1>
            <div></div>
        </nav>
    <main>
        <table class="table table-bordered text-center align-middle">
                    <tr class="table-dark fs-3">
                        <th>Sl. No</th>
                        <th>Faculty ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Contact</th>
                        <th>Gender</th>
                        <th>No. Subjects Teaching</th>
                    </tr>
                    <?php
                        $sl_no = 1;
                        while($row = mysqli_fetch_assoc($result))
                        {

                        ?>

                        <tr class="table-warning fs-3">

                            <td><?php echo $sl_no; ?></td>

                            <td><?php echo $row['code']; ?></td>

                            <td><?php echo $row['name']; ?></td>

                            <td><?php echo $row['email']; ?></td>

                            <td><?php echo $row['contact']; ?></td>

                            <td><?php echo $row['gender']; ?></td>

                            <td><?php echo $row['total_subjects']; ?></td>
                            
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