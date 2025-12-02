<?php
$conn= new mysqli("localhost", "root", "","chglobalshop");

session_start();
if($_SESSION['password']){

}
else{
    header("location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav>
        <img src="1234.jpg" alt="">
        <input type="Search" placeholder="Search Anything Here...">
        <h3>Hello🖐<?php
        $conn= new mysqli("localhost", "root", "","chglobalshop");
        if(isset($_SESSION['username'])){
            $username=$_SESSION['username'];
            $sql="SELECT * FROM shopkeeper WHERE username='$username'";
            $result= mysqli_query($conn, $sql);
            if($row= mysqli_fetch_array($result)){
                echo $row['username'];
            }
        }
        ?></h3>
    </nav>
    <div class="container1" style="display: flex;">
    <div class="class1"><br><br>
        <a href="dashboard.html">Dashboard</a><br><br><br>
        <a href="view.php">View Product</a><br><br><br>
        <a href="import.php">Import</a><br><br><br>
        <a href="export.php">Export</a><br><br><br>
        <a href="#">Histortical</a><br><br><br>
        <a href="#">Settings</a><br><br><br>
        <a href="logout.php">Logout</a><br><br><br>
    </div>
    <div class="class2">
     <div class="cards" style="display: flex;">
            <div class="card1">
                <h3>Products</h3>
                <p>6</p>
            </div>
             <div class="card1">
                <h3>Imports</h3>
                <?php
                $conn= new mysqli("localhost", "root", "", "chglobalshop");
                $sql="SELECT COUNT(*) as total FROM productin";
                $result=mysqli_query($conn, $sql);
                if($row = mysqli_fetch_array($result)){
                  echo "<p>" . $row['total'] . "<p>";
                }
                ?>
                
            </div>
             <div class="card1">
                <h3>Exports</h3>
                <p>8</p>
            </div>
             <div class="card1">
                <h3>Histortical</h3>
                <p>7</p>
            </div>
            </div><br><br>
            <div class="class3" style="display: flex;">
            <div class="table" >
                <h3 style="margin-left: 35px;">Recently-Imported-Product</h3>
                <table border="0">
                    <tr>
                        <th>No</th>
                        <th style="width: 120px;">Product-name</th>
                        <th style="width: 100px;">Date</th>
                        <th>Quantity</th>
                        <th>Uniqueprice</th>
                        <th>Totalprice</th>
                        <th>Status</th>
                    </tr>
                      <tr>
                        <td>1</td>
                        <td>Amata</td>
                        <td>18/05</td>
                        <td>2L</td>
                        <td>2000</td>
                        <td>4000</td>
                        <td style="background-color: green;  border-radius: 8px; color: white;">Imported</td>
                    </tr>
                      <tr>
                        <td>2</td>
                        <td>capati</td>
                        <td>18/05</td>
                        <td>50</td>
                        <td>100</td>
                        <td>5000</td>
                        <td style="background-color: green; border-radius: 8px; color: white;">Imported</td>
                    </tr>
                </table>
                </div>
                <div class="table" >
                <h3 style="margin-left: 35px;">Recently-Exported-Product</h3>
                <table border="0">
                    <tr>
                        <th>No</th>
                        <th style="width: 120px;">Product-name</th>
                        <th style="width: 100px;">Date</th>
                        <th>Quantity</th>
                        <th>Uniqueprice</th>
                        <th>Totalprice</th>
                        <th>Status</th>
                    </tr>
                    <tr>
                        <td>1</td>
                        <td>Amata</td>
                        <td>18/05</td>
                        <td>2L</td>
                        <td>2000</td>
                        <td>4000</td>
                        <td style="background-color: red;  border-radius: 8px; color: white;">Exported</td>
                    </tr>
                      <tr>
                        <td>2</td>
                        <td>Amandazi</td>
                        <td>18/05</td>
                        <td>20</td>
                        <td>100</td>
                        <td>2000</td>
                        <td style="background-color: red;  border-radius: 8px; color: white;">Exported</td>
                    </tr>
                </table>
                </div>
           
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