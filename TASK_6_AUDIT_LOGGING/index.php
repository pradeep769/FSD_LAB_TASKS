<?php
include "db.php";

$result = mysqli_query($conn,"SELECT * FROM daily_activity_report");
?>

<!DOCTYPE html>
<html>
<head>
<title>Audit Logging Report</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="box">

<h2>Daily Activity Report</h2>

<table>

<tr>
<th>Date</th>
<th>Action</th>
<th>Total Actions</th>
</tr>

<?php
while($row = mysqli_fetch_assoc($result)){
echo "<tr>
<td>".$row['activity_date']."</td>
<td>".$row['action_type']."</td>
<td>".$row['total_actions']."</td>
</tr>";
}
?>

</table>

</div>

</body>
</html>