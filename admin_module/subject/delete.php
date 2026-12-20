<?php

session_start();
include "../../db_connection.php";

if(!isset($_SESSION['admin_id']))
{
    header("Location: admin_login.html");
    exit();
}

$subject_id = $_GET['subject_id'];

$sql = "DELETE FROM subject WHERE id='$subject_id'";

$result = mysqli_query($conn,$sql);

if($result){

    echo "<script>
            alert('Subject Deleted Successfully');
            window.location='view.php';
          </script>";
}
else{

    echo "<script>
            alert('Failed to Delete Subject');
            window.location='view.php';
          </script>";
}

?>