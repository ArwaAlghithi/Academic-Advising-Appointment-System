window.addEventListener("load" , function() {
    alert("Welcome to the Academic Appointment Booking Page!")
});
document.querySelector("form").addEventListener("submit", function(event) {
    let confirmBooking = confirm("Are you sure you want to send your appointment request?");

    if (!confirmBooking) {
        event.preventDefault();
    } else {
        alert("Your appointment request is ready!");
    }
});
document.querySelectorAll('input[name="advisor"]').forEach(function(radio) {
    radio.addEventListener("change", function() {

        document.querySelectorAll('input[name="advisor"]').forEach(function(item) {
            item.closest("tr").style.backgroundColor = "";
        });

        if (this.checked) {
            this.closest("tr").style.backgroundColor = "#EAF4FF";
        }

    });
} );

function updateBookingSummary() {
    let selectedAdvisor = document.querySelector('input[name="advisor"]:checked');
    let summary = document.getElementById("bookingDetails");

    if (!selectedAdvisor) {
        summary.innerHTML = `
            <h3>Appointment Summary</h3>
            <p>Please select an academic advisor.</p>
        `;
        return;
    }

    let row = selectedAdvisor.closest("tr");
    let advisorName = row.querySelector(".advisor-name").textContent;
    let day = row.querySelectorAll("select")[0].value;
    let time = row.querySelectorAll("select")[1].value;

    summary.innerHTML = `
        <h3>Appointment Summary</h3>
        <p><strong>Academic Advisor:</strong> ${advisorName}</p>
        <p><strong>Available Day:</strong> ${day}</p>
        <p><strong>Available Time:</strong> ${time}</p>
    `;
}

document.querySelectorAll('input[name="advisor"], select').forEach(function(item) {
    item.addEventListener("change", updateBookingSummary);
});
let submitButton = document.querySelector('input[type="submit"]');

submitButton.addEventListener("mouseover", function() {
    this.style.backgroundColor = "#102A56";
    this.style.transform = "scale(1.05)";
});

submitButton.addEventListener("mouseout", function() {
    this.style.backgroundColor = "";
    this.style.transform = "";
});
document.querySelectorAll("select").forEach(function(select) {
    select.addEventListener("keyup", updateBookingSummary);
});