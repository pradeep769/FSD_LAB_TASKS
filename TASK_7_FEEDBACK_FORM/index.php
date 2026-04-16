<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Interactive Feedback Form</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Customer Feedback Form</h2>

    <form id="feedbackForm" action="save_feedback.php" method="POST">
        <label>Name</label>
        <input type="text" id="name" name="name" placeholder="Enter your name" onkeyup="validateName()">
        <span id="nameError" class="error"></span>

        <label>Email</label>
        <input type="text" id="email" name="email" placeholder="Enter your email" onkeyup="validateEmail()">
        <span id="emailError" class="error"></span>

        <label>Feedback</label>
        <textarea id="message" name="message" placeholder="Write your feedback" onkeyup="validateMessage()"></textarea>
        <span id="messageError" class="error"></span>

        <button type="button" ondblclick="submitForm()">Submit</button>
    </form>

    <p id="successMessage" class="success"></p>
</div>

<script src="script.js"></script>
</body>
</html>