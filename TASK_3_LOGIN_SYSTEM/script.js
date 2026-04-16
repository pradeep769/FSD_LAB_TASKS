function validateForm(){

let username = document.getElementById("username").value;
let password = document.getElementById("password").value;

let userError = document.getElementById("userError");
let passError = document.getElementById("passError");

userError.innerHTML="";
passError.innerHTML="";

if(username==""){
userError.innerHTML="Username is required";
return false;
}

if(password==""){
passError.innerHTML="Password is required";
return false;
}

if(password.length < 4){
passError.innerHTML="Password must be at least 4 characters";
return false;
}

return true;
}