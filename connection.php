<?php
$conn= new mysqli("localhost", "root", "", "chglobalshop");

if(isset($_POST['register'])){
    $a=$_POST['shopkeeperid'];
    $b=$_POST['username'];
    $c=$_POST['password'];

    $sql="INSERT INTO shopkeeper VALUES('$a', '$b','$c')";
     $result=mysqli_query($conn, $sql);
    if($result==true){
        echo"<script>alert('done');
        window.location.href='login.php';
        </script>";
    
    }else{
         echo"<script>alert('failed');
        window.location.href='register.php';
        </script>";
    }

}

if(isset($_POST['login'])){
      session_start();
    $b=$_POST['username'];
    $c=$_POST['password'];

    $sql="SELECT * FROM shopkeeper WHERE username='$b' AND password='$c'";
     $result=mysqli_query($conn, $sql);
    if($row= mysqli_fetch_array($result)){
        $_SESSION['username']=$row['username'];
        $_SESSION['password']=$row['password'];
        echo"<script>alert('done');
        window.location.href='dashboard.php';
        </script>";
    
    }else{
         echo"<script>alert('failed');
        window.location.href='login.php';
        </script>";
    }

}

if(isset($_POST['import'])){
    $ab=$_POST['productcode'];
    $a=$_POST['productname'];
    $b=$_POST['date'];
    $c=$_POST['quantiity'];
    $d=$_POST['uniqueprice'];
    $e=$c*$d;
    $f="Import";

    $sql= "INSERT INTO productin(productcode, productname,date, quantiity, uniqueprice,totalprice, status) VALUES('$ab','$a','$b','$c','$d','$e','$f')";
    $result=mysqli_query($conn, $sql);
    if($result==true){
        echo"<script>alert('done');
        window.location.href='import.php';
        </script>";
    
    }else{
         echo"<script>alert('failed');
        window.location.href='import.php';
        </script>";
    }
}

if(isset($_POST['add'])){
    $ab=$_POST['productcode'];
    $a=$_POST['productname'];

    $sql= "INSERT INTO view(productcode, productname) VALUES('$ab','$a')";
    $result=mysqli_query($conn, $sql);
    if($result==true){
        echo"<script>alert('done');
        window.location.href='view.php';
        </script>";
    
    }else{
         echo"<script>alert('failed');
        window.location.href='view.php';
        </script>";
    }
}
if(isset($_POST['updateimport'])){
    $ab=$_POST['productcode'];
    $a=$_POST['productname'];
    $b=$_POST['date'];
    $c=$_POST['quantiity'];
    $d=$_POST['uniqueprice'];
    $e=$c*$d;
    $f="Import";

    $sql= "UPDATE productin SET productcode='$ab', productname='$a',date='$b', quantiity='$c', uniqueprice='$d',totalprice='$e', status='$f' WHERE productcode='$ab'";
    $result=mysqli_query($conn, $sql);
    if($result==true){
         echo"<script>alert('done');
        window.location.href='import.php';
        </script>";
    
    }else{
         echo"<script>alert('Failed');
        window.location.href='updateimport.php';
        </script>";
    }
}
?>