<?php
include "db.php";

$department = "";
$sort = "";
$order_by = "id DESC";

if (isset($_GET['department']) && $_GET['department'] != "") {
    $department = $_GET['department'];
}

if (isset($_GET['sort']) && $_GET['sort'] != "") {
    $sort = $_GET['sort'];

    if ($sort == "name_asc") {
        $order_by = "name ASC";
    } elseif ($sort == "name_desc") {
        $order_by = "name DESC";
    } elseif ($sort == "dob_asc") {
        $order_by = "dob ASC";
    } elseif ($sort == "dob_desc") {
        $order_by = "dob DESC";
    }
}

$sql = "SELECT * FROM students";

if ($department != "") {
    $sql .= " WHERE department='$department'";
}

$sql .= " ORDER BY $order_by";
$result = mysqli_query($conn, $sql);

$count_sql = "SELECT department, COUNT(*) AS total FROM students GROUP BY department";
$count_result = mysqli_query($conn, $count_sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>Student Data Retrieval & Sorting Dashboard</h1>

    <form method="GET" class="filter-box">
        <select name="department">
            <option value="">All Departments</option>
            <option value="Computer Science" <?php if($department=="Computer Science") echo "selected"; ?>>Computer Science</option>
            <option value="IT" <?php if($department=="IT") echo "selected"; ?>>IT</option>
            <option value="Mechanical" <?php if($department=="Mechanical") echo "selected"; ?>>Mechanical</option>
            <option value="Civil" <?php if($department=="Civil") echo "selected"; ?>>Civil</option>
        </select>

        <select name="sort">
            <option value="">Default Sort</option>
            <option value="name_asc" <?php if($sort=="name_asc") echo "selected"; ?>>Name A-Z</option>
            <option value="name_desc" <?php if($sort=="name_desc") echo "selected"; ?>>Name Z-A</option>
            <option value="dob_asc" <?php if($sort=="dob_asc") echo "selected"; ?>>DOB Old-New</option>
            <option value="dob_desc" <?php if($sort=="dob_desc") echo "selected"; ?>>DOB New-Old</option>
        </select>

        <button type="submit">Apply</button>
    </form>

    <h2>Student Records</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>DOB</th>
            <th>Department</th>
            <th>Phone</th>
        </tr>

        <?php
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['name']}</td>
                        <td>{$row['email']}</td>
                        <td>{$row['dob']}</td>
                        <td>{$row['department']}</td>
                        <td>{$row['phone']}</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='6'>No records found</td></tr>";
        }
        ?>
    </table>

    <h2>Count of Students Per Department</h2>

    <div class="cards">
        <?php
        if (mysqli_num_rows($count_result) > 0) {
            while ($count = mysqli_fetch_assoc($count_result)) {
                echo "<div class='card'>
                        <h3>{$count['department']}</h3>
                        <p>Total Students: {$count['total']}</p>
                      </div>";
            }
        } else {
            echo "<p>No department data found</p>";
        }
        ?>
    </div>
</div>

</body>
</html>