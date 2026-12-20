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
    <title>Class List</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="../css/view.css">

</head>

<body>

<div>

    <div class="total-data bg-warning">

        <a href="../admindashboard.php">
            <img src="../../images_svg/box-arrow-left.svg" alt="">
        </a>

        <a class="btn btn-primary p-3 fs-4" href="add.php">
            + Add Class
        </a>

    </div>

    <main>

        <section>

            <table class="table table-bordered text-center align-middle">

                <tr class="table-dark fs-3">

                    <th>Sl. No</th>
                    <th>Class Name</th>
                    <th>Total Subjects</th>
                    <th colspan="2">Operations</th>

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

                    <td>

                        <a href="edit.php?class_id=<?php echo $row['id']; ?>">

                            <img src="../../images_svg/pencil-square.svg" alt="">

                        </a>

                    </td>

                    <td>

                        <a href="delete.php?class_id=<?php echo $row['id']; ?>"
                        onclick="return confirm('You Want to delete this record?')">

                            <img src="../../images_svg/trash-fill.svg" alt="">

                        </a>

                    </td>

                </tr>

                <?php

                $sl_no++;

                }

                ?>

            </table>

            <div class="report-box">

                <a class="btn btn-secondary fs-3" href="report.php">
                    View Report
                </a>

            </div>

        </section>

    </main>

</div>

</body>
</html>