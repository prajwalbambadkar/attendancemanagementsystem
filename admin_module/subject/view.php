<?php

session_start();
include "../../db_connection.php";

if(!isset($_SESSION['admin_id']))
{
    header("Location: admin_login.html");
    exit();
}


$sql = "SELECT

        subject.id,
        subject.code,
        subject.name AS subject_name,

        faculty.name AS faculty_name,
        faculty.code AS faculty_code

        FROM subject

        LEFT JOIN faculty
        ON subject.faculty_id = faculty.id";

$result = mysqli_query($conn,$sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subject List</title>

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
                + Add Subject
            </a>

        </div>

        <main>

            <section>

                <table class="table table-bordered text-center">

                    <tr class="table-dark fs-3">

                        <th>Sl. No</th>
                        <th>Subject Code</th>
                        <th>Subject Name</th>
                        <th>Teaching Faculty</th>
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
                            <?php echo $row['code']; ?>
                        </td>

                        <td>
                            <?php echo $row['subject_name']; ?>
                        </td>

                        <td>
                            <?php
                            echo $row['faculty_name'];
                            ?>
                            [
                            <?php
                            echo $row['faculty_code'];
                            ?>
                            ]
                        </td>

                        <td>

                            <a href="edit.php?subject_id=<?php echo $row['id']; ?>">

                                <img src="../../images_svg/pencil-square.svg" alt="">

                            </a>

                        </td>

                        <td>

                            <a href="delete.php?subject_id=<?php echo $row['id']; ?>"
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