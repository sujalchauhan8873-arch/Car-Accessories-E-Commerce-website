<?php
include "connection.php";

$query = isset($_GET['query']) ? $_GET['query'] : '';

if ($query == '') {
    $sql = "SELECT * FROM tbl_category";
} else {
    $sql = "SELECT * FROM tbl_category WHERE cat_name LIKE '%$query%'";
}

$result = mysqli_query($con, $sql);

if (mysqli_num_rows($result) > 0) {

    while ($a = mysqli_fetch_assoc($result)) {
        ?>
        <div class="col-md-4 mb-4">
            <div class="category-card">
                <div class="category-img">
                    <img src="<?= $a['cat_img'] ?>" alt="<?= $a['cat_name'] ?>">
                    <div class="category-overlay">
                        <a href="uproduct.php?name=<?= $a['cat_name'] ?>" class="btn btn-light"><?= $a['cat_name'] ?></a>
                    </div>
                </div>
                <div class="category-content">
                    <h4 class="category-title"><?= $a['cat_name'] ?></h4>
                    <a href="uproduct.php?name=<?= $a['cat_name'] ?>" class="btn btn-warning">Explore</a>
                </div>
            </div>
        </div>
        <?php
    }

} else {
    echo "<h4 class='text-center'>No categories found</h4>";
}
?>
