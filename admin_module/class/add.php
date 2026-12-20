<?php

session_start();
include "../../db_connection.php";

if(!isset($_SESSION['admin_id']))
{
    header("Location: admin_login.html");
    exit();
}


if(isset($_POST['addClass'])){

    $name = $_POST['className'];

    $sql = "INSERT INTO classes(name)

            VALUES('$name')";

    $result = mysqli_query($conn,$sql);

    if($result){

        echo "<script>
                alert('Class Added Successfully');
                window.location='view.php';
              </script>";
    }
    else{

        echo "<script>
                alert('Failed to Add Class');
              </script>";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Class</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="../css/add-edit.css">

</head>

<body>

<main>

    <form action="#" method="post">

        <div class="heading-section">

            <h1 class="heading">
                Add Class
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
            required>

        </div>

        <div class="mt-5 d-flex flex-column gap-4">

            <button class="btn btn-danger" type="reset">
                Clear
            </button>

            <button class="btn btn-success"
            type="submit"
            name="addClass">

                Save Class

            </button>

        </div>

    </form>

</main>

</body>
</html>