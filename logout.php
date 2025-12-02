<?php
$conn= new mysqli("localhost", "root", "", "chglobalshop");

session_start();
session_destroy();
unset($_SESSION['password']);
echo "<script>alert('Logout Successfully!!!');
window.location.href='login.php';
</script>";
exit();
?>