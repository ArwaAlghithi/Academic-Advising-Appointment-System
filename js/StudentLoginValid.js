function ValidateForm(){
    let id = document.getElementById("ID").value;
    let password = document.getElementById("Password").value;
    
    if (id === "" || password === "") {
        alert("Please fill in all required fields");
        return false;
    }
    let idPattern = /^\d{9}$/;
    let passwordPattren = /^(?=(.*[a-zA-Z]){6,})(?=(.*\d){2,})[^\s]+$/;

    if (!idPattern.test(id)) {
        alert("Student ID must be 9 digits");
        return false;
    }

    if (!passwordPattren.test(password)) {
        alert("Invalid Password, Password must contain at least 6 letters and two numbers.");
        return false;
    }

    alert("Form Submitted Successfully");
    return true;

};