<?php

session_start();
include '../../db_connection.php';

if(!isset($_SESSION['admin_id']))
{
    header("Location: admin_login.html");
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
    <link rel="stylesheet" href="../css/view.css">
</head>
<body>
    <div>        
        <div class="total-data bg-warning">
            <a href="../admindashboard.php"><img src="../../images_svg/box-arrow-left.svg" alt=""></a>
            <a class="btn btn-primary" href="add.php">+ Add Student</a>
        </div>

        <nav>
            <form action="#" method="post">
                <div class="select-class">
                    <select class="form-select fs-3" name="selectedClass" id="selectedClass">
                        <?php
                            $sql = "SELECT * FROM classes";

                            $result = mysqli_query($conn, $sql);
                            ?>

                            <option value="">Select Class</option>

                            <?php
                                while($row = mysqli_fetch_assoc($result))
                                {
                                ?>

                                    <option value="<?php echo $row['id']; ?>"><?php echo $row['name']; ?></option>

                                <?php
                                }
                            ?>
                    </select>
                    <button class="btn btn-success fs-3" name="viewStudents">View</button>
                </div>
            </form>
        </nav>


        <main>
            <section>
            <?php

                if(isset($_POST['viewStudents']))
                {   
                if(empty($_POST['selectedClass'])){
                ?>
                    <script>window.alert('Select Class to View');</script>
                <?php
                }
                else
                {
                    $class_id = $_POST['selectedClass'];
                    $sql = "SELECT 
                            student.id,
                            student.code,
                            student.name,
                            student.email,
                            student.contact,
                            student.gender,

                            COUNT(attendance.id) AS total_classes,

                            SUM(
                                CASE 
                                    WHEN attendance.status = 'Present' 
                                    THEN 1 
                                    ELSE 0 
                                END
                            ) AS total_present,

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
            <h1 class="text-center p-2 fw-bold"><?php echo $row2['name']; ?></h1>
                <table class="table table-bordered text-center align-middle">
                    <tr class="table-dark fs-3">
                        <th>Sl. No</th>
                        <th>Student Code</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Contact</th>
                        <th>Gender</th>
                        <th>Total Classes</th>
                        <th>Present</th>
                        <th>Attendance %</th>
                        <th colspan="2">Operations</th>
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
                        <td><?php echo $row['email']; ?></td>
                        <td><?php echo $row['contact']; ?></td>
                        <td><?php echo $row['gender']; ?></td>
                        <td><?php echo $row['total_classes']; ?></td>
                        <td><?php echo $row['total_present']; ?></td>
                        <td><?php echo round($row['attendance_percentage'],2); ?></td>
                        <td><a href="edit.php?student_id=<?php echo $row['id']; ?>"><img src="../../images_svg/pencil-square.svg" alt="edit-logo"></a></td>
                        <td><a href="delete.php?student_id=<?php echo $row['id']; ?>" onclick="window.confirm('You Want to delete this record?')"><img src="../../images_svg/trash-fill.svg" alt="delete-logo"></a></td>
                    </tr>
                    <?php
                    $sl_no++;
}
?>
                </table>
                <div class="report-box">
                    <a class="btn btn-secondary fs-3" href="report.php?class_id=<?php echo $class_id; ?>">View Report</a>
                </div>
            </section>
        </main>
        <?php
                }
            }
        ?>
    </div>
</body>
</html>