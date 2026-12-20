<?php

    session_start();
    include '../db_connection.php';


    if(!isset($_SESSION['admin_id']))
    {
        header("Location: admin_login.html");
        exit();
    }

    $sql = "SELECT

            (SELECT COUNT(*) FROM student) AS total_students,

            (SELECT COUNT(*) FROM faculty) AS total_faculty,

            (SELECT COUNT(*) FROM subject) AS total_subjects,

            (SELECT COUNT(*) FROM classes) AS total_classes
            ";

    $result = mysqli_query($conn, $sql);

    $row = mysqli_fetch_assoc($result);


    $sql2 = "SELECT 
            (
                SUM(CASE WHEN status='Present' THEN 1 ELSE 0 END)
                * 100.0 /
                COUNT(*)
            ) AS attendance_percentage
            FROM attendance
            WHERE attendance_date = CURDATE()";

    $result2 = mysqli_query($conn, $sql2);

    $row2 = mysqli_fetch_assoc($result2);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="css/admindashboard.css">
</head>
<body>
    <header>
        <div class="bg-warning admin">
            <h2>Admin : A09GAR018 (CSICC, Dharwad )</h2>
            <!-- <p>Date & Time : Saturday, April 18, 2026 01:34:50 pm</p> -->
            <a class="btn btn-danger" href="admin_logout.php"> LogOut </a>
        </div>
    </header>
    
    <main>
        <section>
            <h1 class="heading">Dashboard</h1>
            <div class="data-summary">
                <div class="card">
                    <h1>Total Students</h1>
                    <h2 class="data"><?php echo $row['total_students']; ?></h2>
                </div>
                <div class="card">
                    <h1>Total Faculty</h1>
                    <h2 class="data"><?php echo $row['total_faculty']; ?></h2>
                </div>
                <div class="card">
                    <h1>Total Subject</h1>
                    <h2 class="data"><?php echo $row['total_subjects']; ?></h2>
                </div>
                <div class="card">
                    <h1>Class Rooms</h1>
                    <h2 class="data"><?php echo $row['total_classes']; ?></h2>
                </div>
            </div>
            <div class="todayAttendancePercentage">
                <div class="card">
                    <h1>Today's Attendance Percentage</h1>
                    <h1 class="data fs-1 fw-bold text-success"><?php echo round($row2['attendance_percentage'],2)?>%</h1>
                </div>
            </div>
        </section>

        <section>
            <div class="record-section">
                <h1 class="heading">Manage</h1>
                <div class="recordContainer">
                    <a class="btn btn-primary" href="student/view.php">Student</a>
                    <a class="btn btn-primary" href="faculty/view.php">Faculty</a>
                    <a class=" btn btn-primary" href="subject/view.php">Subject</a>
                    <a class=" btn btn-primary" href="class/view.php">Classes</a>
                    <a class="btn btn-primary" href="editadmin.php">Admin</a>
                </div>
            </div>
        </section>
    </main>
    <!-- <footer>
        <section>
            <div class="action-section">
                <h1 class="section-name">Reset Semester Data</h1>
                <div class="actionContainer">
                    <button class="btn btn-danger" >Delete all records from Database?</button>
                </div>
            </div>
        </section>
    </footer> -->
</body>
</html>