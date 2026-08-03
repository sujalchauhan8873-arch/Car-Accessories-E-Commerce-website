<?php

include 'u_header.php';
include 'connection.php';
$query = "SELECT * FROM `tbl_category`";

$result = mysqli_query($con, $query);
$arr = [];

while ($row = mysqli_fetch_assoc($result)) {
    $arr[] = $row;
}



?>
<style>
    :root {
        --primary: #f8c8dc;
        --secondary: #a5a6f6;
        --dark: #3d3b8e;
        --light: #f9f9f9;
    }

    body {
        font-family: 'Poppins', sans-serif;
        color: #333;
        background-color: #fafafa;
        /* padding-top: 80px; */
    }

    h1,
    h2,
    h3,
    h4,
    h5 {
        font-family: 'Playfair Display', serif;
        font-weight: 600;
    }

    /* .navbar {
        background-color: rgba(255, 255, 255, 0.95) !important;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        padding: 15px 0;
    }

    .navbar-brand {
        font-family: 'Playfair Display', serif;
        font-size: 28px;
        color: var(--dark) !important;
    }

    .nav-link {
        color: #555 !important;
        font-weight: 500;
        margin: 0 10px;
        transition: all 0.3s;
    }

    .nav-link:hover {
        color: var(--secondary) !important;
    } */

    .btn-warning {
        background-color: var(--secondary);
        border-color: var(--secondary);
        color: white;
        padding: 10px 20px;
        border-radius: 30px;
        font-weight: 500;
        transition: all 0.3s;
    }

    .btn-warning:hover {
        background-color: var(--dark);
        border-color: var(--dark);
        transform: translateY(-2px);
        color: white;
    }

    .page-header {
        text-align: center;
        margin-bottom: 40px;
        position: relative;
        padding-bottom: 15px;
    }

    .page-header h3 {
        font-size: 2.5rem;
        color: var(--dark);
        margin-bottom: 15px;
    }

    .page-header::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 80px;
        height: 3px;
        background: var(--secondary);
    }

    .category-card {
        border: none;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        transition: all 0.4s ease;
        margin-bottom: 30px;
        background: white;
        height: 100%;
    }

    .category-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.12);
    }

    .category-img {
        height: 220px;
        overflow: hidden;
        position: relative;
    }

    .category-img img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .category-card:hover .category-img img {
        transform: scale(1.1);
    }

    .category-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(to bottom, rgba(61, 59, 142, 0.1), rgba(61, 59, 142, 0.5));
        opacity: 0;
        transition: opacity 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .category-card:hover .category-overlay {
        opacity: 1;
    }

    .category-content {
        padding: 20px;
        text-align: center;
    }

    .category-title {
        font-size: 1.4rem;
        color: var(--dark);
        margin-bottom: 15px;
        font-weight: 600;
    }

    .search-section {
        background: white;
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
        margin-bottom: 40px;
    }

    /* Wrap input + button side by side */
    .search-box-container {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    /* Keep your existing input + icon styling */
    .search-box {
        position: relative;
        flex: 1;
        /* ensures input takes full width */
    }

    /* Your existing styles stay same */
    .search-box input {
        width: 100%;
        padding: 15px 20px;
        border-radius: 50px;
        border: 1px solid #ddd;
        font-size: 1rem;
        padding-left: 50px;
    }

    .search-box i {
        position: absolute;
        left: 20px;
        top: 50%;
        transform: translateY(-50%);
        color: #777;
    }

    /* Green Search Button */
    .search-btn-green {
        background: #7ED957;
        /* Peach Green */
        color: white;
        border: none;
        padding: 12px 22px;
        border-radius: 30px;
        font-weight: 600;
        font-size: 15px;
        cursor: pointer;
        transition: 0.3s ease;
        white-space: nowrap;
        box-shadow: 0 3px 8px rgba(0, 128, 0, 0.2);
    }

    .search-btn-green:hover {
        background: #69c947;
        transform: translateY(-2px);
    }

    .search-btn-green:active {
        background: #5ab83d;
        transform: scale(0.96);
    }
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
    border-color: #28a745;        /* Pitch Green Border */
    box-shadow: 0 0 8px rgba(40, 167, 69, 0.4); /* Soft green glow */
    background-color: #f2fff5;    /* Very light green background */
}

/* SEARCH ICON also turns green when active */
.search-box input:focus + i,
.search-box i.active {
    color: #28a745;
}

    .filter-buttons {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 30px;
    }

    .filter-btn {
        background: white;
        border: 1px solid #ddd;
        padding: 8px 20px;
        border-radius: 30px;
        font-weight: 500;
        transition: all 0.3s;
    }

    .filter-btn:hover,
    .filter-btn.active {
        background: var(--secondary);
        color: white;
        border-color: var(--secondary);
    }

    footer {
        background: var(--dark);
        color: white;
        padding: 60px 0 30px;
        margin-top: 60px;
    }

    .social-icons a {
        color: white;
        font-size: 18px;
        margin-right: 15px;
        transition: all 0.3s;
    }

    .social-icons a:hover {
        color: var(--primary);
    }

    .footer-links {
        list-style: none;
        padding: 0;
    }

    .footer-links li {
        margin-bottom: 10px;
    }

    .footer-links a {
        color: rgba(255, 255, 255, 0.8);
        text-decoration: none;
        transition: all 0.3s;
    }

    .footer-links a:hover {
        color: var(--primary);
        padding-left: 5px;
    }


    @media (max-width: 768px) {
        .category-card {
            margin-bottom: 20px;
        }

        .filter-buttons {
            gap: 5px;
        }

        .filter-btn {
            padding: 6px 15px;
            font-size: 0.9rem;
        }
    }
</style>


<!-- Main Content -->
<div class="container">
    <!-- Page Header -->
    <div class="page-header">
        <h3>Explore Our Categories</h3>
        <p class="text-muted">Discover our wide range of car services and products</p>
    </div>

    <!-- Search and Filter Section -->
    <div class="search-box-container">
        <div class="search-box">
            <i class="fas fa-search"></i>
            <input type="text" id="search" placeholder="Search categories..." onkeyup="liveSearch()">
        </div>

        <button class="search-btn-green" onclick="liveSearch()">Search</button>
    </div>


    <!-- Categories Grid -->
    <div class="row" style="margin-top: 75px;" id="categoryData">

        <?php
        foreach ($arr as $a) { ?>

            <!-- Category 1 -->
            <div class="col-md-4 mb-4" >
                <div class="category-card">
                    <div class="category-img">
                        <img src="<?= $a['cat_img'] ?>" alt="Classic Manicure">
                        <div class="category-overlay">
                            <a href="uproduct.php?name=<?= $a['cat_name'] ?>"
                                class="btn btn-light"><?= $a['cat_name'] ?></a>
                        </div>
                    </div>
                    <div class="category-content">
                        <h4 class="category-title"><?= $a['cat_name'] ?></h4>
                        <a href="uproduct.php?name=<?= $a['cat_name'] ?>" class="btn btn-warning">Explore</a>
                    </div>
                </div>
            </div>
            <?php
        } ?>

    </div>
</div>

<script>
    function liveSearch() {
        let query = document.getElementById('search').value;

        // If input empty -> load all categories
        if (query.length === 0) {
            fetch('search_category.php?query=')
                .then(res => res.text())
                .then(data => {
                    document.getElementById('categoryData').innerHTML = data;
                });
            return;
        }

        fetch('search_category.php?query=' + encodeURIComponent(query))
            .then(response => response.text())
            .then(data => {
                document.getElementById('categoryData').innerHTML = data;
            });
    }
</script>

<!-- Footer -->
<?php

include 'U_FOOTER.php';
?>