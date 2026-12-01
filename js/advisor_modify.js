window.onload = function () {
    const params = new URLSearchParams(window.location.search);
    document.getElementById("studentName").value = params.get("student") || "Student";
    document.getElementById("studentId").value = params.get("id") || "";
};

function sendModifiedAppointment() {
    let student = document.getElementById("studentName").value;
    let studentId = document.getElementById("studentId").value;
    let newDate = document.getElementById("newDate").value;
    let newTime = document.getElementById("newTime").value;

    if (newDate === "" || newTime === "") {
        alert("Please select both a new date and time.");
        return false;
    }

    const body = new URLSearchParams({
        studentId: studentId,
        newDate: newDate,
        newTime: newTime
    });

    fetch("php/update_appointment.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: body.toString()
    })
        .then(res => res.json())
        .then(data => {
            if (data.ok) {
                alert("The appointment for " + student + " has been updated to " + newDate + " at " + newTime + ", and a notification has been sent to the student.");
                window.location.href = "AdvisorDashboard.php";
            } else {
                alert("Update failed: " + (data.message || "Unknown error"));
            }
        })
        .catch(() => {
            alert("Network or server error while updating appointment.");
        });

    return false;
}