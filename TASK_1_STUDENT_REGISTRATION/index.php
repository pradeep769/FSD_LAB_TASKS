<!DOCTYPE html>
<html>
<head>
    <title>Student Registration</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="container">
        <h2>Student Registration</h2>

        <form action="save_student.php" method="POST">
            <input type="text" name="name" placeholder="Enter Name" required>

            <input type="email" name="email" placeholder="Enter Email" required>

            <input type="date" name="dob" required>

            <select name="department" required>
                <option value="">Select Department</option>
                <option>Computer Science</option>
                <option>IT</option>
                <option>Mechanical</option>
                <option>Civil</option>
                <option>Electronics</option>
            </select>

            <input type="text" name="phone" placeholder="Enter Phone" required>

            <button type="submit">Register</button>

            <br><br>
            <a href="view.php">View Students</a>
        </form>
    </div>

</body>
</html>