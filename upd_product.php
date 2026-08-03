<?php
$id=$_GET['id'];
include 'connection.php';
$squery="SELECT * FROM `tbl_prd` WHERE prd_id=$id";
$result=mysqli_query($con,$squery);
$row1=mysqli_fetch_assoc( $result );

$qry = "SELECT * from tbl_category";
$result = mysqli_query($con, $qry);
$carr=[];
while ($row = mysqli_fetch_assoc($result)) {
    $carr[]=$row;
}

if (isset($_POST['prdsubmit'])) {
    $txtpname = $_POST['txtpname'];
    $txtprd_desc=$_POST['txtprd_desc'];  
    $txtprdcat = $_POST['txtprdcat'];
    $txtp_price = $_POST['txtp_price'];
    $txtpcolor= $_POST['txtpcolor'];
    $txtpbrand= $_POST['txtpbrand'];
    $txtpmfname=$_POST['txtpmfname'];

    if(empty($_FILES['txtpimg']['tmp_name'])){
        $name=$row1['prd_pic'];
    }
    else{
        $tmp_name = $_FILES['txtpimg']['tmp_name'];
        $name = "images/".$_FILES['txtpimg']['name'];
    }
    if (empty($txtpname) && $name && $txtprd_desc && $txtprdcat && $txtp_price && $txtpcolor && $txtpbrand && $txtpmfname) {
        echo "<script>alert('Enter Product Name')</script>";
    }
    else{
        $query="UPDATE `tbl_prd` SET `prd_name` = '$txtpname', `prd_pic` = '$name', `prd_desc` = '$txtprd_desc', `category` = '$txtprdcat', `prd_price` = '$txtp_price', `color` = '$txtpcolor', `brand` = '$txtpbrand', `mfg_name` = '$txtpmfname' WHERE `tbl_prd`.`prd_id` = $id;";

    $result =mysqli_query($con,$query);
        if ($result > 0) {
        echo "<script>alert('Data Updated')</script>";
        move_uploaded_file($tmp_name, $name);
        header("location:product.php");
    } else {
        echo "<script>alert('Not Updated')</script>";
    }
    }

  
}
?>
<?php
include 'admin_header.php';
?>
<link rel="stylesheet" href="./css/button.css">


<div class="card text-start mt-5 p-5">
    <div class="card">
        <form action="" method="post" enctype="multipart/form-data">
            <div class="card-header bg-dark text-white">Update Product</div>
            <div class="card-body">
                Product Name: <input type="text" class="form-control" placeholder="product Name" name="txtpname" value="<?=$row1['prd_name'];?>">
                Product Image :<input type="file" class="form-control" Name="txtpimg">
                Product Description : <textarea name="txtprd_desc" id=""class="form-control" ><?=$row1['prd_desc'];?></textarea>
                Category :<select name="txtprdcat" class="form-control" value="<?=$row['category'];?>">
                    <?php
                        foreach ($carr as $c) {?>
                        <option value="<?=$c['cat_name']?>"><?=$c['cat_name']?></option>
                        <?php }
                    ?>
                </select>
                Product_price :  <input type="text" class="form-control" name="txtp_price" value="<?=$row1['prd_price'];?>">
                color :  <input type="color" class="form-control" name="txtpcolor" value="<?=$row1['color'];?>">
                Brand :  <input type="text" class="form-control" name="txtpbrand" value="<?=$row1['brand'];?>">
                Mfg_name :  <input type="text" class="form-control" name="txtpmfname" value="<?=$row1['mfg_name'];?>">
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
