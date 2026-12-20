<?php

session_start();
include "../../db_connection.php";

if(!isset($_SESSION['admin_id']))
{
    header("Location: admin_login.html");
    exit();
}

$sql = "SELECT

        classes.id,
        classes.name,
        COUNT(subject.id) AS total_subjects

        FROM classes

        LEFT JOIN subject
        ON classes.id = subject.class_id

        GROUP BY classes.id";

$result = mysqli_query($conn,$sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Class Report</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="../css/report.css">

</head>

<body>

<main>

    <nav>

        <a class="back-btn"
        title="Previous Page"
        href="view.php">

            <img src="../../images_svg/box-arrow-left.svg" alt="back-button">

        </a>

        <h1 class="report">
            Class Report
        </h1>

        <div></div>

    </nav>

<main>

    <table class="table table-bordered text-center align-middle">

        <tr class="table-dark fs-3">

            <th>Sl. No</th>
            <th>Class Name</th>
            <th>Total Subjects</th>

        </tr>

        <?php

        $sl_no = 1;

        while($row = mysqli_fetch_assoc($result))
        {

        ?>

        <tr class="table-warning fs-3">

            <td>
                <?php echo $sl_no; ?>
            </td>

            <td>
                <?php echo $row['name']; ?>
            </td>

            <td>
                <?php echo $row['total_subjects']; ?>
            </td>

        </tr>

        <?php

        $sl_no++;

        }

        ?>

    </table>

    <div class="download-box">

        <button onclick="window.print()"
        class="btn btn-primary">

            Download Report

        </button>

    </div>

</main>

</body>
</html>