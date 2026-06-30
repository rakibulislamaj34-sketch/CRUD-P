<?php
include("db_config.php");

if (isset($_POST['btn_submit'])) {

    $id = $_POST['id'];
    $name = $_POST['name'];
    $location = $_POST['location'];

    $sql = "CALL insert_data('$id','$name','$location')";

    if ($db->query($sql)) {
        header("Location:index.php");
        exit();
    } else {
        echo $db->error;
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Add Manufacturer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container mt-5">


    </div>

</body>

</html>