<?php

include "db.php";

$amount = $_POST['amount'];

mysqli_begin_transaction($conn);

try{

$user_query = "SELECT balance FROM accounts WHERE name='User Account'";
$user_result = mysqli_query($conn,$user_query);
$user = mysqli_fetch_assoc($user_result);

if($user['balance'] < $amount){
throw new Exception("Insufficient balance");
}

/* deduct from user */

mysqli_query($conn,"
UPDATE accounts
SET balance = balance - $amount
WHERE name='User Account'
");

/* add to merchant */

mysqli_query($conn,"
UPDATE accounts
SET balance = balance + $amount
WHERE name='Merchant Account'
");

/* commit */

mysqli_commit($conn);

echo "<script>
alert('Payment Successful');
window.location.href='index.php';
</script>";

}

catch(Exception $e){

mysqli_rollback($conn);

echo "<script>
alert('Payment Failed');
window.location.href='index.php';
</script>";

}

?>