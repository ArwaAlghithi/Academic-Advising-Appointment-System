function ValidateForm(){
    let email = document.getElementById("email").value;
    let password = document.getElementById("Password").value;

    if (email === "" || password === "") {
        alert("Please fill in all required fields");
        return false;
    }

    let emailPattern = /^[a-zA-Z]+(\.[a-zA-Z]+)*@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
    let passwordPattren = /^(?=(.*[a-zA-Z]){6,})(?=(.*\d){2,})[^\s]+$/;

    if (!emailPattern.test(email)) {
        alert("Invalid Email");
        return false;
    }
    
    if (!passwordPattren.test(password)) {
        alert("Invalid Password, Password must contain at least 6 letters and two numbers.");
        return false;
    }

    alert("Form Submitted Successfully");
    return true;

};