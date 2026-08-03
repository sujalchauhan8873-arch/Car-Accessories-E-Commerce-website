<?php
$id=$_GET['id'];
include 'connection.php';
$squery="SELECT * FROM `tbl_category` WHERE cat_id=$id";
$result=mysqli_query($con,$squery);
$row=mysqli_fetch_assoc( $result );

if (isset($_POST['catsubmit'])) {
    $txtname = $_POST['txtname'];
    $tmp_name = $_FILES['txtimg']['tmp_name'];
    $name = "images/" . $_FILES['txtimg']['name'];

    if(isset($_FILES['txtimg']['tmp_name'])){
         $tmp_name = $_FILES['txtimg']['tmp_name'];
    $name = "images/" . $_FILES['txtimg']['name'];
    }
    else{
        $name=$row['cat_pic'];
    }
    if (empty($txtname)) {
        echo "<script>alert('Enter Category Name')</script>";
    }
    else{
          $query = "UPDATE `tbl_category` SET `cat_img` = '$name', `cat_name` = '$txtname' WHERE `tbl_category`.`cat_id` = $id";


    $result =mysqli_query($con,$query);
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
            <div class="card-header bg-dark text-white">Update Category</div>
            <div class="card-body">
                Category Name:<input type="text" class="form-control" placeholder="Category Item" name="txtname" value="<?=$row['cat_name'];?>">
                Category Photo:<input type="file" class="form-control" Name="txtimg">
            </div>
            <div class="card-footer text-muted">
                <input type="submit" value="Update" Name="catsubmit" class="btn btn-primary btn-3d-edit">
                <a href="category.php" class="btn btn-danger btn-3d-delete">Back Category</a>

            </div>
        </form>
    </div>
</div>



<?php
include 'admin_footer.php';
?>
