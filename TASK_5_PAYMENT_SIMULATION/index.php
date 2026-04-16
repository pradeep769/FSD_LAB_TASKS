<?php
include "db.php";

$result = mysqli_query($conn,"SELECT * FROM accounts");

?>

<!DOCTYPE html>
<html>
<head>
<title>Payment Simulation</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="box">

<h2>Online Payment Simulation</h2>

<h3>Account Balances</h3>

<table>

<tr>
<th>Account</th>
<th>Balance</th>
</tr>

<?php
while($row = mysqli_fetch_assoc($result)){
echo "<tr>
<td>".$row['name']."</td>
<td>₹".$row['balance']."</td>
</tr>";
}
?>

</table>

<h3>Make Payment</h3>

<form action="process_payment.php" method="POST">

<input type="number" name="amount" placeholder="Enter Amount" required>

<button type="submit">Pay Now</button>

</form>

</div>

</body>
</html>