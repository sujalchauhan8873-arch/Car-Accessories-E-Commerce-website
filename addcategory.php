<?php

include 'connection.php';

if (isset($_POST['catsubmit'])) {
    $txtname = $_POST['txtname'];
    $tmp_name = $_FILES['txtimg']['tmp_name'];
    $name = "images/" . $_FILES['txtimg']['name'];

    if (empty($txtname)) {
        echo "<script>alert('Enter Category Name')</script>";
    } else {
        $query = "INSERT INTO `tbl_category` (`cat_id`, `cat_img`, `cat_name`) VALUES (NULL, '$name', '$txtname');";

        $result = mysqli_query($con, $query);
        if ($result > 0) {
            echo "<script>alert('Data Inserted')</script>";
            move_uploaded_file($tmp_name, $name);
            header("location:category.php");
        } else {
            echo "<script>alert('Not Inserted')</script>";
        }
    }


}
?>
<?php
include 'admin_header.php';
?>
<link rel="stylesheet" href="./css/button.css">
<div class="card text-start mt-5 p-5">
    .<div class="card">
        <form action="" method="post" enctype="multipart/form-data">
            <div class="card-header bg-dark text-white">Add Category</div>
            <div class="card-body">
                Category Name:<input type="text" class="form-control" placeholder="Category Item" name="txtname">
                Category Photo:<input type="file" class="form-control" Name="txtimg">
            </div>
            <div class="card-footer text-muted">
                <input type="submit" value="Add" Name="catsubmit" class="btn btn-primary btn-3d-add">
                <a href="category.php" class="btn btn-danger btn-3d-delete ml-2">Back category</a>

            </div>
        </form>
    </div>
</div>



<?php
include 'admin_footer.php';
?>