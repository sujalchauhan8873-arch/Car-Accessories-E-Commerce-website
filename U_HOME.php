<?php
session_start();
include('U_HEADER.php');
include 'connection.php';


if (!isset($_SESSION['user_name'])) {
	// If session doesn't exist, redirect to login
	echo "<script>window.location.href='login.php';</script>";
	exit;
}

$username = $_SESSION['user_name'];

$query = "SELECT * FROM `tbl_category`
WHERE `cat_name` IN ('Interior', 'Exterior', 'Cleaning & Maintenance');";

$result = mysqli_query($con, $query);
$arr = [];

while ($row = mysqli_fetch_assoc($result)) {
	$arr[] = $row;
}


$qryprd = "SELECT * FROM tbl_prd WHERE prd_price >=10000";


$result1 = mysqli_query($con, $qryprd);
$arr1 = [];

while ($row = mysqli_fetch_assoc($result1)) {
	$arr1[] = $row;
}



?>

<section class="ftco-section ftco-about">
	<div class="container">
		<div class="row no-gutters">
			<div class="col-md-6 p-md-5 img img-2 d-flex justify-content-center align-items-center"
				style="background-image: url(images/about.jpg);">
			</div>
			<div class="col-md-6 wrap-about ftco-animate">
				<div class="heading-section heading-section-white pl-md-5">
					<span class="subheading">About us</span>
					<h2 class="mb-4">Welcome, <?php echo htmlspecialchars($username); ?>!</h2> <!-- Display username -->

					<p>GearUp Garage is an innovative platform designed to offer a wide range of car accessories that
						enhance style, comfort, performance, and safety for vehicle owners. The project aims to simplify
						the process of discovering, selecting, and purchasing quality accessories by providing a
						user-friendly interface, detailed product information, and customization options.</p>
					<p><a href="uproduct.php" class="btn btn-primary py-3 px-4">Click to Explore</a></p>
					<!-- Styled logout button -->
				</div>
			</div>
		</div>
	</div>
</section>

<section id="exploreproduct">
	<div class="container">
		<div class="page-header">
			<h3 class="mt-5">Our Top Categories</h3>
			<p class="text-muted">Discover our wide range of nail services and products</p>
		</div>

		<div class="row">

			<?php
			foreach ($arr as $a) { ?>

				<!-- Category 1 -->
				<div class="col-md-4 mb-4">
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
		<div class="row">
			<div class="col-4"></div>
			<div class="col-4 text-center">
				<a href="ucategory.php" class="explorecat-btn">More Categories</a>
			</div>
			<div class="col-4"></div>
		</div>



	</div>
</section>

<section id="exploreprod">
	<div class="container">
		<div class="page-header">
			<h2 class="mt-4">Top Products</h2>

		</div>
		<br>
		<div class="row ">
			<?php
			foreach ($arr1 as $a):
				?>

				<div class="col-4 mb-5">
					<div class="card border-dark">
						<img class="card-img-top" src="<?= $a['prd_pic'] ?>" alt="Title" height="270px" width="150px" />
						<div class="card-body">
							<h4 class="card-title"><?= $a['prd_name'] ?></h4>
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
		<div class="row">
			<div class="col-4"></div>
			<div class="col-4 text-center">
				<a href="uproduct.php" class="exploreprd-btn mb-5">More Products</a>
			</div>
			<div class="col-4"></div>
		</div>
	</div>
</section>

<?php
include('u_footer.php');
?>