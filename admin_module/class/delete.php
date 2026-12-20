<?php

session_start();
include "../../db_connection.php";

if(!isset($_SESSION['admin_id']))
{
    header("Location: admin_login.html");
    exit();
}

$class_id = $_GET['class_id'];

$sql = "DELETE FROM classes WHERE id='$class_id'";

$result = mysqli_query($conn,$sql);

if($result){

    echo "<script>
            alert('Class Deleted Successfully');
            window.location='view.php';
          </script>";
}
else{

    echo "<script>
            alert('Failed to Delete Class');
            window.location='view.php';
          </script>";
}

?>