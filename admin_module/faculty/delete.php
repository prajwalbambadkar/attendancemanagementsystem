<?php

include '../../db_connection.php';

$faculty_id = $_GET['faculty_id'];

$sql = "DELETE FROM faculty WHERE id='$faculty_id'";

$result = mysqli_query($conn,$sql);

if($result){

    echo "<script>
            alert('Faculty Deleted Successfully');
            window.location='view.php';
          </script>";
}
else{

    echo "<script>
            alert('Failed to Delete Faculty');
          </script>";
}

?>