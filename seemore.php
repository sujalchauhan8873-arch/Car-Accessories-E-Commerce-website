<?php
include 'connection.php';
include 'U_HEADER.php';
$id = $_GET['id'];
$qry = "SELECT * FROM tbl_prd WHERE prd_id=$id";
$result = mysqli_query($con, $qry);
$row = mysqli_fetch_assoc($result)
?>
<div class="container mt-5 p-5">
    <h1 class="text-center text-info">Product Details</h1>
    <div class="row mb-3 mt-5">
        <div class="col-4 ml-5">
            <img class="card-img-top" src="<?= $row['prd_pic'] ?>" height="300px" width="200px" alt="photo" style="border-radius: 8px; margin-left: 35px;">
        </div>
        <div class="col-7 ml-4">
            <h2> <?=$row['prd_name']?></h2>
            <hr>
            <p class="text-dark"><?=$row['prd_desc']?></p>
            <h4>Price : <?=$row['prd_price']?> ₹</h4>
            <h4>Category : <?=$row['category']?> </h4>
            <a class="btn btn-warning mt-4"
                                href="addcart.php?id=<?= $row['prd_id'] ?>">Add To Cart...</a>
        </div>
    </div>
</div>
<?php
include 'U_FOOTER.php'
?>