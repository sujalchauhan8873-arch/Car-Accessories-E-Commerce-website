<?php

$id=$_GET['id'];
include 'connection.php';

$query="DELETE FROM `tbl_prd` WHERE `tbl_prd`.`prd_id` = $id";

$result=mysqli_query($con,$query);
if($result>0){
    header("location:product.php");
}
else{
    echo "<script>alert('Not deleted')</script>";
}
?>