function validateName() {
    let name = document.getElementById("name").value;
    let nameError = document.getElementById("nameError");

    if (name.trim() === "") {
        nameError.innerHTML = "Name is required";
        return false;
    } else if (name.length < 3) {
        nameError.innerHTML = "Name must be at least 3 characters";
        return false;
    } else {
        nameError.innerHTML = "";
        return true;
    }
}

function validateEmail() {
    let email = document.getElementById("email").value;
    let emailError = document.getElementById("emailError");
    let emailPattern = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;

    if (email.trim() === "") {
        emailError.innerHTML = "Email is required";
        return false;
    } else if (!email.match(emailPattern)) {
        emailError.innerHTML = "Enter a valid email";
        return false;
    } else {
        emailError.innerHTML = "";
        return true;
    }
}

function validateMessage() {
    let message = document.getElementById("message").value;
    let messageError = document.getElementById("messageError");

    if (message.trim() === "") {
        messageError.innerHTML = "Feedback is required";
        return false;
    } else if (message.length < 10) {
        messageError.innerHTML = "Feedback must be at least 10 characters";
        return false;
    } else {
        messageError.innerHTML = "";
        return true;
    }
}

function submitForm() {
    let isNameValid = validateName();
    let isEmailValid = validateEmail();
    let isMessageValid = validateMessage();

    if (isNameValid && isEmailValid && isMessageValid) {
        document.getElementById("feedbackForm").submit();
    } else {
        alert("Please fill all fields correctly.");
    }
}