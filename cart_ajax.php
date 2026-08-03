<?php
include 'connection.php';

$action = isset($_GET['action']) ? $_GET['action'] : 'view';
$id = isset($_GET['id']) ? $_GET['id'] : 0;

if ($action == 'inc' && $id) {
    mysqli_query($con, "UPDATE tbl_order SET qty = qty + 1 WHERE oid='$id' AND status=0");
}
elseif ($action == 'dec' && $id) {
    $row = mysqli_query($con, "SELECT qty FROM tbl_order WHERE oid='$id' AND status=0");
    $r = mysqli_fetch_assoc($row);
    if ($r['qty'] > 1) {
        mysqli_query($con, "UPDATE tbl_order SET qty = qty - 1 WHERE oid='$id' AND status=0");
    }
    // Else do nothing, quantity stays at 1
}
elseif ($action == 'delete' && $id) {
    mysqli_query($con, "DELETE FROM tbl_order WHERE oid='$id' AND status=0");
}
elseif ($action == 'clear') {
    mysqli_query($con, "DELETE FROM tbl_order WHERE status=0");
}

// Fetch updated cart
$query = "SELECT * FROM tbl_order WHERE status=0";
$result = mysqli_query($con, $query);
$arr = [];
$total = 0;
while ($row = mysqli_fetch_assoc($result)) {
    $arr[] = $row;
    $total += $row['price'] * $row['qty'];
}

// Display cart
echo '<table class="table table-light table-bordered text-center align-middle">
        <thead class="table-success">
            <tr>
                <th>Sr No.</th>
                <th>Product</th>
                <th>Price</th>
                <th>Qty</th>
                <th>Delete</th>
            </tr>
        </thead>
        <tbody>';

$i = 1;
foreach($arr as $a) {
    echo '<tr>
        <td>'.$i++.'</td>
        <td>
            <img src="'.$a['pic'].'" class="rounded-circle mb-2" style="width:80px; height:80px;">
            <br>'.$a['pname'].'
        </td>
        <td>'.$a['price'].'</td>
        <td>
            <button class="btn btn-warning btn-sm rounded-circle" onclick="decQty('.$a['oid'].')">-</button>
            <span class="mx-2">'.$a['qty'].'</span>
            <button class="btn btn-success btn-sm rounded-circle" onclick="incQty('.$a['oid'].')">+</button>
        </td>
        <td>
            <button class="btn btn-danger btn-sm rounded" onclick="deleteItem('.$a['oid'].')">Delete</button>
        </td>
    </tr>';
}

echo '</tbody></table>';

echo '<h4 >Total Amount: ₹'.$total.'</h4>';

echo '<div class="mt-3 mb-5">
        <a href="uproduct.php" class="btn btn-primary rounded mr-2 p-2">Add More Products</a>
        <button class="btn btn-danger rounded mr-2 p-2" onclick="clearCart()">Clear Cart</button>
        <a href="bill.php" class="btn btn-success rounded p-2">Confirm Order</a>
      </div>';
?>
