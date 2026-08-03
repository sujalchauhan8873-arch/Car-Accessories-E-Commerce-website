<?php

include 'U_HEADER.php';
include 'connection.php';

if (isset($_GET['name'])) {
    $name = $_GET['name'];
    $query = "SELECT * FROM tbl_prd WHERE category='$name'";
} else {
    $query = "SELECT * FROM tbl_prd";
}

$result = mysqli_query($con, $query);
$arr = [];

while ($row = mysqli_fetch_assoc($result)) {
    $arr[] = $row;
}

?>
<style>
    /* SEARCH BAR CONTAINER */
    .search-section {
        background: white;
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
        margin-bottom: 40px;
    }

    /* SEARCH BOX (INPUT + ICON) */
    .search-box {
        position: relative;
    }

    /* SEARCH INPUT */
    .search-box input {
        width: 100%;
        padding: 15px 20px;
        border-radius: 50px;
        border: 1px solid #ddd;
        font-size: 1rem;
        padding-left: 50px;
        /* space for icon */
        outline: none;
    }

    /* SEARCH ICON */
    .search-box i {
        position: absolute;
        left: 20px;
        top: 50%;
        transform: translateY(-50%);
        color: #777;
        font-size: 18px;
    }

    /* GREEN SEARCH BUTTON */
    .search-btn {
        width: 100%;
        padding: 15px;
        background: #28a745;
        /* Pitch Green */
        color: white;
        border: none;
        border-radius: 30px;
        font-size: 1rem;
        cursor: pointer;
        transition: 0.3s ease;
    }

    .search-btn:hover {
        background: #1e7c34;
    }

    .search-btn:active {
        background: #155d27;
    }

    /* SEARCH BOX (default) */
    .search-box input {
        width: 100%;
        padding: 15px 20px;
        border-radius: 50px;
        border: 2px solid #ddd;
        font-size: 1rem;
        padding-left: 50px;
        outline: none;
        transition: all 0.3s ease;
    }

    .search-box input:focus {
        border-color: #28a745;
        /* Pitch Green Border */
        box-shadow: 0 0 8px rgba(40, 167, 69, 0.4);
        /* Soft green glow */
        background-color: #f2fff5;
        /* Very light green background */
    }

    /* SEARCH ICON also turns green when active */
    .search-box input:focus+i,
    .search-box i.active {
        color: #28a745;
    }
</style>

<div class="container">
    <div class="page-header">
        <h2>Explore Our Products</h2>

        <p class="text-muted">Discover our wide range of car products</p>
    </div>
    <!-- PRODUCT SEARCH BAR -->
    <div class="search-section">
        <div class="row">
            <div class="col-md-10">
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" id="productSearch" placeholder="Search products...">
                </div>
            </div>

            <div class="col-md-2">
                <button id="searchBtn" class="search-btn">Search</button>
            </div>
        </div>
    </div>

    
    <br>
    <div class="row mb-3" id="productResults">
        <?php
        foreach ($arr as $a):
            ?>

            <div class="col-4 mb-5">
                <div class="card border-dark">
                    <img class="card-img-top" src="<?= $a['prd_pic'] ?>" alt="Title" height="270px" width="150px" />
                    <div class="card-body">
                        <h4 class="card-title"><?= $a['prd_name'] ?></h4>
                        <p class="card-text text-secondary"> <?= $a['category'] ?></p>
                        <p class="card-text">₹. <?= $a['prd_price'] ?></p>

                        <a class="btn btn-warning" value="<?php echo $row['prd_id']; ?>"
                            href="addcart.php?id=<?= $a['prd_id'] ?>">Add To Cart...</a>
                        <a class="text-muted ml-5" href="seemore.php?id=<?= $a['prd_id'] ?>">See More</a>
                    </div>
                </div>
            </div>
            <?php
        endforeach;
        ?>
    </div>

</div>


<script>
    document.getElementById("productSearch").addEventListener("keyup", function () {
        let search = this.value;

        let xhr = new XMLHttpRequest();
        xhr.open("POST", "search_product.php", true);
        xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

        xhr.onload = function () {
            document.getElementById("productResults").innerHTML = this.responseText;
        };

        xhr.send("search=" + search);
    });

    document.getElementById("searchBtn").addEventListener("click", function () {
        let search = document.getElementById("productSearch").value;

        let xhr = new XMLHttpRequest();
        xhr.open("POST", "search_product.php", true);
        xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

        xhr.onload = function () {
            document.getElementById("productResults").innerHTML = this.responseText;
        };

        xhr.send("search=" + search);
    });
</script>


<?php

include 'U_FOOTER.php';
?>