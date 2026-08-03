<?php
include 'admin_header.php';

include 'connection.php';

$qry = "SELECT * FROM tbl_user";
$result = mysqli_query($con, $qry);
$users = [];
while ($row = mysqli_fetch_assoc($result)) {
    $users[] = $row;
}
?>
<link rel="stylesheet" href="./css/button.css">
<div class="main-content mt-lg-5 p-5">
    <div class="row mt-1">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h2 class="mb-3 mt-5"><i class="fa-solid fa-user"></i>  List Of User</h2>

            </div>
            <hr class="mt-1">
        </div>
    </div>

    <a href="home1.php" class="btn btn-secondary mb-3 btn-3d-back">Back</a>
    <div class="table caption-top table-responsive">

        <table class="table table-borderless mt-3">
            <thead>
                <tr>
                    <th scope="col" class="">ID</th>
                    <th scope="col" class="">UserName</th>
                    <th scope="col" class="">Email</th>
                    <th scope="col" class="">Pic</th>
                    <th scope="col" class="">Mobile No.</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $i = 0;

                foreach ($users as $u) { ?>
                    <tr class="">
                        <td scope="row"><?= ++$i ?></td>
                        <td scope="row"><?= $u['user_name'] ?></td>
                        <td scope="row"><?= $u['email'] ?></td>
                        <td scope="row"><img src="<?= $u['pic']; ?>" alt="" height="80" width="80" class="rounded-circle">
                        </td>
                        <td scope="row"><?= $u['mobileno'] ?></td>
                    </tr>
                <?php }
                ?>

            </tbody>
        </table>
    </div>
</div>


<?php
include 'admin_footer.php';
?>