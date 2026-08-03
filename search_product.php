<?php
include 'connection.php';

$search = $_POST['search'] ?? '';

$query = "SELECT * FROM tbl_prd 
          WHERE prd_name LIKE '%$search%'";

$result = mysqli_query($con, $query);

if (mysqli_num_rows($result) == 0) {
    echo "<h4 class='text-muted ml-3'>No products found...</h4>";
    exit;
}

while ($a = mysqli_fetch_assoc($result)) { ?>
    
    <div class="col-4 mb-5">
        <div class="card border-dark">
            <img class="card-img-top" src="<?= $a['prd_pic'] ?>" height="270px" />
            <div class="card-body">
                <h4 class="card-title"><?= $a['prd_name'] ?></h4>
                <p class="card-text">₹. <?= $a['prd_price'] ?></p>

                <a class="btn btn-warning"
                   href="addcart.php?id=<?= $a['prd_id'] ?>">Add To Cart...</a>

                <a class="text-muted ml-5" 
                   href="seemore.php?id=<?= $a['prd_id'] ?>">See More</a>
            </div>
        </div>
    </div>

<?php } ?>
