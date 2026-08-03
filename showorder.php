<?php
include "admin_header.php";

?>
<link rel="stylesheet" href="./css/button.css">
<div class="main-contain mt-lg-5 p-5">
    <div class="row mt-1">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h2 class="mb-3 mt-5"><i class="fa-solid fa-basket-shopping"></i></i> Order Management</h2>
                
            </div>
            <hr class="mt-2">
        </div>
    <a href="home1.php" class="btn btn-secondary mb-3 btn-3d-back">Back</a>

    </div>


    <div
        class="table-responsive mt-4">
        <table
            class="table table-secondary table-borderless">
            <thead>
                <tr >
                    <th scope="col" class="p-3">Sr No.</th>
                    <th scope="col" class="p-3">Order Number</th>
                    <th scope="col" class="p-3">Product Name</th>
                    <th scope="col" class="p-3">Quantity</th>
                    <th scope="col" class="p-3">Price</th>
                   



                </tr>
            </thead>
            <tbody>
                <?php
                include 'connection.php';
                $qry = "SELECT * from tbl_order";
                $result = mysqli_query($con, $qry);
                $i=0;
                while ($row = mysqli_fetch_assoc($result)) { ?>
                    <tr class=''>
                        <td class="p-3"><?= ++$i ?></td>
                        <td class="p-3"><?= $row['ordernumb']; ?></td>
                        <td class="p-3"><?= $row['pname']; ?></td>
                        <td class="p-3"><?= $row['qty']; ?></td>
                        <td class="p-3"><?= $row['price']; ?></td>
                       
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