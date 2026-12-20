function confirmLogout() {

    return confirm("Are you sure you want to Logout?");
}

function confirmDelete() {

    return confirm("Are you sure you want to delete?");
}



function validateDate() {

    let selectedDate = document.getElementById("attendance_date").value;

    let today = new Date().toISOString().split('T')[0];

    if(selectedDate > today){

        alert("Cannot mark attendance for future date");

        return false;
    }

    return true;
}



function validateForm() {

    let name = document.getElementById("name").value;

    if(name == ""){

        alert("Name is required");

        return false;
    }

    return true;
}



function checkPassword() {

    let pass = document.getElementById("password").value;

    let cpass = document.getElementById("confirm_password").value;

    if(pass != cpass){

        alert("Passwords do not match");

        return false;
    }

    return true;
}



function validateContact() {

    let contact = document.getElementById("contact").value;

    if(contact.length != 10){

        alert("Enter valid contact number");

        return false;
    }

    return true;
}