<?php
include "connection.php";


$qry = "SELECT * from tbl_category";
$result = mysqli_query($con, $qry);
$carr=[];
while ($row = mysqli_fetch_assoc($result)) {
    $carr[]=$row;
}
if (isset($_POST['prdsubmit'])) {
    $pname = $_POST['txtpname'];
    $tmp_name = $_FILES['txtpimg']['tmp_name'];
    $imgname = "images/".$_FILES['txtpimg']['name'];
    $desc = $_POST['txtprd_desc'];
    $category = $_POST['txtprdcat'];
    $price = $_POST['txtp_price'];
    $color = $_POST['txtpcolor'];
    $brand = $_POST['txtpbrand'];
    $mfname = $_POST['txtpmfname'];


    if (empty($pname && $imgname  && $desc  && $category  && $price  && $color  && $brand  && $mfname)) {
        echo "<script>alert('Please fill all the fields')</script>";
        if (empty($pname)) {
            echo "<script>alert('Enter Product Name')</script>";
        }

        if (empty($imgname)) {
            echo "<script>alert('Select Image')</script>";
        }
        if (empty($desc)) {
            echo "<script>alert('Write a brief about product')</script>";
        }
        if (empty($category)) {
            echo "<script>alert('Enter Category Name')</script>";
        }
        if (empty($price)) {
            echo "<script>alert('Enter Price')</script>";
        }
        if (empty($color)) {
            echo "<script>alert('Select Color')</script>";
        }
        if (empty($brand)) {
            echo "<script>alert('Enter Brand Name')</script>";
        }
        if (empty($mfname)) {
            echo "<script>alert('Enter Mfg Name')</script>";
        }
    } else {
        $qry = "INSERT INTO `tbl_prd` (`prd_id`, `prd_name`, `prd_pic`, `prd_desc`, `category`, `prd_price`, `color`, `brand`, `mfg_name`) VALUES (NULL, '$pname', '$imgname', '$desc', '$category', '$price', '$color', '$brand', '$mfname');";
        $result = mysqli_query($con, $qry);

        if ($result > 0) {
            echo "<script>alert('Product Added')</script>";
            move_uploaded_file($tmp_name,$imgname);
            header("location:product.php");
        } else {
            echo "<script>alert('Product Not Added')</script>";
        }
    }
}
?>

?>
<?php
include 'admin_header.php';
?>
<link rel="stylesheet" href="./css/button.css">
<div class="card text-start mt-5 p-5">
    <div class="card">
        <form action="" method="post" enctype="multipart/form-data">
            <div class="card-header bg-dark text-white">Add Product</div>
            <div class="card-body">
                Product Name: <input type="text" class="form-control" placeholder="product Name" name="txtpname">
                Product Image :<i class="fa-solid fa-image"></i><input type="file" class="form-control" Name="txtpimg">
                Product Description : <textarea name="txtprd_desc" id=""class="form-control"></textarea>
                Category :<select name="txtprdcat" class="form-control">
                    <?php
                        foreach ($carr as $c) {?>
                        <option value="<?=$c['cat_name']?>"><?=$c['cat_name']?></option>
                        <?php }
                    ?>
                </select>
                Product_price :  <input type="text" class="form-control" name="txtp_price">
                color :  <input type="color" class="form-control" name="txtpcolor">
                Brand :  <input type="text" class="form-control" name="txtpbrand">
                Mfg_name :  <input type="text" class="form-control" name="txtpmfname">
            </div>
            <div class="card-footer text-muted">
                <input type="submit" value="Submit" Name="prdsubmit" class="btn btn-primary btn-3d-edit ">
                <a href="product.php" class="btn btn-danger btn-3d-delete">Back Product</a>
            </div>
        </form>
    </div>
</div>

<?php
include 'admin_footer.php';
?>
