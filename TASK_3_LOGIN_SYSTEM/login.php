<?php

include "db.php";

$username = $_POST['username'];
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";

$result = mysqli_query($conn,$sql);

if(mysqli_num_rows($result) > 0){

header("Location: dashboard.php");

}else{

echo "<script>
alert('Invalid username or password');
window.location.href='index.php';
</script>";

}

?>