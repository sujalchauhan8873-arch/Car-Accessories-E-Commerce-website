<?php

include 'connection.php';

$query="update tbl_order SET status=1  ";

$result=mysqli_query($con,$query);
if($result>0){
    echo "<script>alert('Order Confirmed')</script>";
     header("location:design.html");
}