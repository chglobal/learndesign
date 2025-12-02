<?php
$conn= new mysqli("localhost","root","","chglobalshop");
session_start();
if($_SESSION ['password']){
    
}
else{
    header("location:login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Import</title>
    <link rel="stylesheet" href="style1.css">
</head>
<body>
    <nav>
        <img src="1234.jpg" alt="">
        <input type="Search" placeholder="Search Anything Here...">
        <h3>Hello🖐</h3>
    </nav>
    <div class="container1" style="display: flex;">
    <div class="class1"><br><br>
        <a href="dashboard.php">Dashboard</a><br><br><br>
        <a href="#">View Product</a><br><br><br>
        <a href="import.php">Import</a><br><br><br>
        <a href="#">Export</a><br><br><br>
        <a href="#">Histortical</a><br><br><br>
        <a href="#">Settings</a><br><br><br>
        <a href="logout.php">Logout</a><br><br><br>
    </div><br><br>
    <div class="class3" style="display: flex;">
         <div class="tables" >
                <h2 style="margin-left: 35px;">View-Product</h2>
                <table border="0">
                    <tr>
                        <th>No</th>
                        <th>Productcode</th>
                        <th>Product-name</th>
                        <th>Modify</th>
                    </tr>
                    <?php
                    $conn= new mysqli("localhost", "root", "", "chglobalshop");
                    $sql="SELECT * FROM view";
                    $result= mysqli_query($conn, $sql);
                    $no=1;
                    while($row=mysqli_fetch_array($result)){
                        ?>
                      <tr>
                        <td><?= $no++;?></td>
                        <td><?= $row['productcode'];?></td>
                        <td><?= $row['productname'];?></td>
                      
                         <td>
                            <a href="updateimport.php?up=<?= $row['productcode'];?>"><button style="height: 30px; background-color: blue; border-radius: 7px; color: white;">Update</button></a>
                            <a href="deleteimport.php?del=<?= $row['productcode'];?>"><button style="height: 30px; background-color: red; border-radius: 7px; color: white;">Delete</button></a>
                        </td>
                    </tr>
                    <?php
                    }
                    ?>
                   
                </table>
                </div>
                <div class="class3a" style="margin-left: 30px;">

                    <form action="connection.php" method="POST">
                        <h3>Add Product Here</h3><hr><br><br>
                        <input type="number" name="productcode" placeholder="Enter Productcode "> <br><br>
                        <input type="text" name="productname" placeholder="Enter Productname "> <br><br>
                        
                        <button type="submit" name="add">Add</button>
                    </form>
                </div>
                </div>
        </div>
    <footer>
        <div class="class2">
            <h3>Designed And Developed By <a href="">CHGLOBAL TECHNOLOGY</a></h3>
        </div>
    </footer>
</body>
</html>