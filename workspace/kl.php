<?php
include 'db.php';

$con = new mysqli("localhost", "root", " ", "inventory");
if ($con->connect_error) {


    die("Connection failed: " . $con->connect_error);
}

$itemno = $_POST['itemno'];
 $itemname = $_POST['itemname'];
 $itemprice = $_POST['itemprice'];
$stock = $_POST['stock'];
$sql = "INSERT INTO `vegistocks`(`ITEM_NO`, `ITEM_NAME`, `PRICE`, `CURRENT_STOCK`, `UPDATING_TIME`)
 VALUES ('$itemno','$itemname','$itemprice','$stock','now()
')";

$result = mysqli_query($con, $sql);
$con->close();


?>