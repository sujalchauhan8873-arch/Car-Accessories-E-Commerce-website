<?PHP
session_start();
include('admin_header.php');

include 'connection.php';
$c_query = "SELECT * FROM tbl_category";
$p_query = "SELECT * FROM tbl_prd";
$u_query = "SELECT * FROM tbl_user";
$o_query = "SELECT * FROM tbl_order WHERE status=1";



$result_c = mysqli_query($con, $c_query);
$result_p = mysqli_query($con, $p_query);
$result_u = mysqli_query($con, $u_query);
$result_o = mysqli_query($con, $o_query);

$count_cat = mysqli_num_rows($result_c);
$count_prod = mysqli_num_rows($result_p);
$count_users = mysqli_num_rows($result_u);
$count_order = mysqli_num_rows($result_o);


if (!isset($_SESSION['user_name'])) {
	// If session doesn't exist, redirect to login
	echo "<script>window.location.href='login.php';</script>";
	exit;
}
?>
<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>

<link rel="stylesheet" href="./css/dashboard.css">
<div class="main-content">
    <div class="section__content section__content--p30">
        <div class="container-fluid">
            <div class="row">
                <div class="col-3">

                    <div class="card category">

                        <div class="card-body">
                            <div class="row">
                                <div class="col-7">
                                    <blockquote class="blockquote mb-0">
                                        <p class="card-text"> Category</p>
                                        <p class="card-text mt-2"><?= $count_cat ?></p>
                                        <cite title="Source title"></cite>
                                    </blockquote>
                                </div>
                                <div class="col-5">
                                    <i class="fa-solid fa-layer-group fa-fade fa-2xl ml-5 mt-5"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="col-3">
                    <div class="card product">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-7">
                                    <blockquote class="blockquote mb-0">
                                        <p class="card-text">Product</p>
                                        <p class="card-text mt-2"><?= $count_prod ?></p>

                                        <cite title="Source title"></cite>
                                    </blockquote>
                                </div>
                                <div class="col-5">
                                    <i class="fa-brands fa-product-hunt fa-fade fa-2xl ml-5 mt-5"></i>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>

                <div class="col-3">
                    <div class="card user">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-7">
                                    <blockquote class="blockquote mb-0">
                                        <p class="card-text">Users</p>
                                        <p class="card-text mt-2"><?= $count_users ?></p>

                                        <cite title="Source title"></cite>
                                    </blockquote>
                                </div>
                                <div class="col-5">
                                    <i class="fa-solid fa-user-astronaut fa-fade fa-2xl ml-5 mt-5"></i>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>

                <div class="col-3">
                    <div class="card order">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-7">
                                    <blockquote class="blockquote mb-0">
                                        <p class="card-text">Orders</p>
                                        <p class="card-text mt-2"><?= $count_order ?></p>

                                        <cite title="Source title"></cite>
                                    </blockquote>
                                </div>
                                <div class="col-5">
                                    <i class="fa-solid fa-sort fa-fade fa-xl ml-5 mt-5"></i>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>
            </div>

            <div class="row">
                <div class="col-6">
                    <div class="chart-container p-4">
                        <div id="piechart_3d" style="width: 600px; height: 400px;"></div>
                    </div>
                </div>

                <div class="col-6">
                    <div id="carouselExampleInterval" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-inner">
                            <div class="carousel-item active" data-ds-interval="1000">
                                <img src="./images/carint1.jpg" class="d-block w-100" alt="...">
                            </div>
                            <div class="carousel-item" data-bs-interval="2000">
                                <img src="./images/carint4.jpg" class="d-block w-100" alt="...">
                            </div>
                            <div class="carousel-item">
                                <img src="./images/carint3.jpg" class="d-block w-100" alt="...">
                            </div>
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleInterval" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden"></span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleInterval" data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden"></span>
                        </button>
                    </div>
                </div>
            </div>


        </div>
    </div>
</div>
<?php
include('admin_footer.php')
?>
<script type="text/javascript">
    // Load the Visualization API and the corechart package.
    google.charts.load('current', {
        'packages': ['corechart']
    });

    // Set a callback to run when the Google Visualization API is loaded.
    google.charts.setOnLoadCallback(drawChart);

    function drawChart() {
        // Create the data table.
        var data = google.visualization.arrayToDataTable([
            ['Category', 'Value'],
            ['Interior', 11],
            ['Exterior', 2],
            ['Service', 2],
            ['Garage', 2],
            ['Tyres', 7]
        ]);

        // Set chart options
        var options = {
            is3D: true,
            backgroundColor: 'transparent',
            chartArea: {
                backgroundColor: 'transparent'
            },
            width: 800,
            height: 500
        };

        // Instantiate and draw our chart, passing in some options.
        var chart = new google.visualization.PieChart(document.getElementById('piechart_3d'));
        chart.draw(data, options);
    }
</script>