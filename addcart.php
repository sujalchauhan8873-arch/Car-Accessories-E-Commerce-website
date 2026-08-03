<?php
include 'connection.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $order_no = "ORD" . rand(100000, 999999);
    // Fetch product details
    $query = "SELECT * FROM tbl_prd WHERE prd_id=$id";
    $result = mysqli_query($con, $query);
    $product = mysqli_fetch_assoc($result);

    if (!$product) {
        die("Product not found");
    }

    // Check if product exists in cart
    $check = mysqli_query($con, "SELECT * FROM tbl_order WHERE pid='$id' AND status=0");
    if (mysqli_num_rows($check) > 0) {
        // Product exists → increase quantity
        mysqli_query($con, "UPDATE tbl_order SET qty = qty + 1 WHERE pid='$id' AND status=0");
    } else {
        // Insert new product into cart
        $pid = $product['prd_id'];
        $pname = $product['prd_name'];
        $pic = $product['prd_pic'];
        $price = $product['prd_price'];

        $ins_query = "INSERT INTO tbl_order (oid,pid, pname, pic, status, qty, price,ordernumb) 
                      VALUES (NULL,'$pid', '$pname', '$pic', 0, 1, '$price','$order_no')";
        mysqli_query($con,$ins_query);
    }
    
    echo "
    <script>
        alert('$product[prd_name] added to cart');
        window.location.href='uproduct.php';
    </script>";
exit();
}
?>
