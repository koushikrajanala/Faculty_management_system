// Form validation

function validateForm() {

    let name = document.getElementById("name").value.trim();

    let email = document.getElementById("email").value.trim();

    let phone = document.getElementById("phone").value.trim();

    let emailPattern =
        /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    let phonePattern = /^[0-9]{10,15}$/;

    if (name.length < 3) {
        alert("Please enter a valid faculty name.");
        return false;
    }

    if (!emailPattern.test(email)) {
        alert("Please enter a valid email address.");
        return false;
    }

    if (!phonePattern.test(phone)) {
        alert("Please enter a valid phone number.");
        return false;
    }

    return true;
}


// Search faculty records

function searchFaculty() {

    let input = document
        .getElementById("search")
        .value.toLowerCase();

    let table = document
        .getElementById("facultyTable");

    let rows = table
        .getElementsByTagName("tr");

    for (let i = 1; i < rows.length; i++) {

        let text = rows[i]
            .textContent.toLowerCase();

        rows[i].style.display =
            text.includes(input) ? "" : "none";
    }
}