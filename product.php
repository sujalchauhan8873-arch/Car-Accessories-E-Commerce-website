<?php
include "admin_header.php";

?>
<link rel="stylesheet" href="./css/button.css">
<div class="main-contain mt-lg-5 p-5">
    <div class="row mt-1">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h2 class="mb-3 mt-5"><i class="fas fa-boxes me-2"></i> Product Management</h2>
                
            </div>
            <hr class="mt-2">
        </div>
    </div>
     <a href="addproduct.php" class="btn btn-primary btn-3d-edit">Add Product</a>
    <a href="home1.php" class="btn btn-danger btn-3d-delete ml-2">Back</a>

    <div
        class="table-responsive mt-4">
        <table
            class="table table-secondary table-borderless">
            <thead>
                <tr>
                    <th scope="col">Product Id</th>
                    <th scope="col">Product Name</th>
                    <th scope="col">product Image</th>
                    <th scope="col">Category</th>
                    <th scope="col">Price</th>
                    <th scope="col">Brand</th>
                    <th scope="col">Action</th>



                </tr>
            </thead>
            <tbody>
                <?php
                include 'connection.php';
                $qry = "SELECT * from tbl_prd";
                $result = mysqli_query($con, $qry);
                $i=0;
                while ($row = mysqli_fetch_assoc($result)) { ?>
                    <tr class=''>
                        <td><?= ++$i ?></td>
                        <td><?= $row['prd_name']; ?></td>
                        <td><img src="<?= $row['prd_pic']; ?>" style='height: 90px; width=90px;'> </td>
                        <td><?= $row['category']; ?></td>
                        <td><?= $row['prd_price']; ?></td>
                        <td><?= $row['brand']; ?></td>
                        <td>
                    <a href="upd_product.php?id=<?=$row['prd_id'];?>" class="btn-3d-edit">Edit</a>
                    <a href="del_product.php?id=<?=$row['prd_id']; ?>" class="btn-3d-delete">Delete</a>
                </td>
                    </tr>

                
                <?php }
                ?>




            </tbody>
        </table>
    </div>
</div>
   

<?php
include "admin_footer.php";

?>