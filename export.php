<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Export</title>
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
        <a href="dashboard.html">Dashboard</a><br><br><br>
        <a href="#">View Product</a><br><br><br>
        <a href="import.html">Import</a><br><br><br>
        <a href="#">Export</a><br><br><br>
        <a href="#">Histortical</a><br><br><br>
        <a href="#">Settings</a><br><br><br>
        <a href="#">Logout</a><br><br><br>
    </div><br><br>
    <div class="class3" style="display: flex;">
         <div class="tables" >
                <h2 style="margin-left: 35px;">Records-Exported-Product</h2>
                <table border="0">
                    <tr>
                        <th>No</th>
                        <th style="width: 120px;">Product-name</th>
                        <th style="width: 100px;">Date</th>
                        <th>Quantity</th>
                        <th>Uniqueprice</th>
                        <th>Totalprice</th>
                        <th>Status</th>
                        <th>Modify</th>
                    </tr>
                      <tr>
                        <td>1</td>
                        <td>Amata</td>
                        <td>18/05</td>
                        <td>2L</td>
                        <td>2000</td>
                        <td>4000</td>
                        <td style="background-color: rgb(241, 110, 110);  border-radius: 8px; color: white; height: 7px;">Exported</td>
                         <td>
                            <a href=""><button style="height: 30px; background-color: blue; border-radius: 7px; color: white;">Update</button></a>
                            <a href=""><button style="height: 30px; background-color: red; border-radius: 7px; color: white;">Delete</button></a>
                        </td>
                    </tr>
                      <tr>
                        <td>2</td>
                        <td>capati</td>
                        <td>18/05</td>
                        <td>50</td>
                        <td>100</td>
                        <td>5000</td>
                        <td style="background-color: rgb(241, 110, 110);  border-radius: 8px; color: white; height: 7px;">Exported</td>
                        <td>
                            <a href=""><button style="height: 30px; background-color: blue; border-radius: 7px; color: white;">Update</button></a>
                            <a href=""><button style="height: 30px; background-color: red; border-radius: 7px; color: white;">Delete</button></a>
                        </td>
                    </tr>
                </table>
                </div>
                <div class="class3a" style="margin-left: 30px;">
                    <form action="">
                        <h3>Add Export Product Here</h3><hr><br><br>
                        <input type="text" name="" placeholder="Enter Productname "> <br><br>
                        <input type="date" name="" placeholder="Enter Date "> <br><br>
                        <input type="number" name="" placeholder="Enter Quantity "> <br><br>
                        <input type="number" name="" placeholder="Enter Uniqueprice "> <br><br>
                        
                        <button>Export</button>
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