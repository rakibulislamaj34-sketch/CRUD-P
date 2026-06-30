<?php
include("db_config.php");

if (isset($_POST['btn_submit'])) {

    $name = $_POST['name'];
    $location = $_POST['location'];

    $sql = "CALL insertmenufacturer('$name','$location')";

    if ($db->query($sql)) {
        header("Location:index.php");
        exit();
    } else {
        echo $db->error;
    }

}

    $stmt=$db->query("select * from displayData1");
    $products = array_map(fn($item) =>(object)$item ,$stmt->fetch_all(MYSQLI_ASSOC));

     $stmt=$db->query("select * from manufacturer");
    $allmenu = array_map(fn($item) =>(object)$item ,$stmt->fetch_all(MYSQLI_ASSOC));


    // print_r($products);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product List</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">


        <div class="card shadow">

            <div class="card-header bg-primary text-white">
                <h3>Add Manufacturer</h3>
            </div>

            <div class="card-body">

                <form method="post">
                    <div class="mb-3">
                        <label>Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Location</label>
                        <input type="text" name="location" class="form-control" required>
                    </div>

                    <button type="submit" name="btn_submit" class="btn btn-success">
                        Save
                    </button>

                    <a href="index.php" class="btn btn-secondary">
                        View Data
                    </a>

                </form>

            </div>
        </div>

        <hr>

    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h3 class="mb-0">Product List</h3>
        </div>

        <div class="card-body">

            <table class="table table-bordered table-hover table-striped text-center align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>location</th>
                    
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                <?php 

                foreach($allmenu as $value){
                    
                echo "
                    <tr>
                        <td>$value->id</td>
                        <td>$value->name</td>
                        <td>$value->location</td>
                    
                        <td>
                            <a href='index.php?deleteid=$value->id' class='btn btn-danger btn-sm'>Delete</a>
                        </td>
                    </tr>
                    " ;

                } ?>
                    
                </tbody>
            </table>

        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>