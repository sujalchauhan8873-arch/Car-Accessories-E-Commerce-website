<?php

$id=$_GET['id'];
include 'connection.php';

$query="DELETE FROM `tbl_category` WHERE `tbl_category`.`cat_id` = $id";

$result=mysqli_query($con,$query);
if($result>0){
    header("location:category.php");
}
else{
    echo "<script>alert('Not deleted')</script>";
}
?>