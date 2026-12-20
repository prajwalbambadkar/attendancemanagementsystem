<?php

session_start();
include "../../db_connection.php";

if(!isset($_SESSION['admin_id']))
{
    header("Location: admin_login.html");
    exit();
}

$class_id = $_GET['class_id'];

$select = "SELECT * FROM classes WHERE id='$class_id'";

$result = mysqli_query($conn,$select);

$row = mysqli_fetch_assoc($result);


if(isset($_POST['editClass'])){

    $name = $_POST['className'];

    $sql = "UPDATE classes SET

            name='$name'

            WHERE id='$class_id'";

    $update = mysqli_query($conn,$sql);

    if($update){

        echo "<script>
                alert('Class Updated Successfully');
                window.location='view.php';
              </script>";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Class</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="../css/add-edit.css">

</head>

<body>

<main>

    <form action="#" method="post">

        <div class="heading-section">

            <h1 class="heading">
                Edit Class
            </h1>

        </div>

        <div class="mb-3">

            <label class="form-label" for="className">
                Class Name :
            </label>

            <input class="form-control"
            type="text"
            name="className"
            id="className"
            required
            value="<?php echo $row['name']; ?>">

        </div>

        <div class="mt-5 d-flex flex-column gap-4">

            <button class="btn btn-danger" type="reset">
                Clear
            </button>

            <button class="btn btn-success"
            type="submit"
            name="editClass">

                Update Class

            </button>

        </div>

    </form>

</main>

</body>
</html>