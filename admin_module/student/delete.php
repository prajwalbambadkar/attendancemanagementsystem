<?php

session_start();
include "../../db_connection.php";

if(!isset($_SESSION['admin_id']))
{
    header("Location: admin_login.html");
    exit();
}

$student_id = $_GET['student_id'];

$sql = "DELETE FROM student WHERE id='$student_id'";

$result = mysqli_query($conn,$sql);

if($result){

    echo "<script>
            alert('Student Deleted Successfully');
            window.location='view.php';
          </script>";
}
else{

    echo "<script>
            alert('Failed to Delete Student');
          </script>";
}

?>