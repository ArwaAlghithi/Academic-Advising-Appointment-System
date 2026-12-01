function ValidateForm(){
    let name = document.getElementById("name").value;
    let id = document.getElementById("ID").value;
    let email = document.getElementById("email").value;
    let phone = document.getElementById("number").value;
    let password = document.getElementById("Password").value;

    if (name === "" || id === "" ||email === "" || phone === "" || password === "") {
        alert("Please fill in all required fields");
        return false;
    }

    let idPattern = /^\d{9}$/;
    let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    let phonePattern = /^05\d{8}$/;
    let passwordPattren = /^(?=(.*[a-zA-Z]){6,})(?=(.*\d){2,})[^\s]+$/;

    if (!idPattern.test(id)) {
        alert("Student ID must be 9 digits");
        return false;
    }

    if (!emailPattern.test(email)) {
        alert("Invalid Email");
        return false;
    }

    if (!phonePattern.test(phone)) {
        alert("Invalid Phone Number");
        return false;
    }

    if (!passwordPattren.test(password)) {
        alert("Invalid Password, Password must contain at least 6 letters and two numbers.");
        return false;
    }

    alert("Form Submitted Successfully");
    return true;

};