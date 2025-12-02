<?php
$conn= new mysqli("localhost", "root", "", "chglobalshop");
$productcode=$_GET['del'];
$sql="DELETE FROM productin WHERE productcode='$productcode'";
$result=mysqli_query($conn, $sql);
    if($result==true){
        echo"done";
    
    }else{
        echo"failed";
    }
?>