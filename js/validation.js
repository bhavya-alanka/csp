/*=========================================
        validation.js
=========================================*/

function validateAppointment() {

    let name = document.getElementById("name").value.trim();

    let mobile = document.getElementById("mobile").value.trim();

    if (name === "") {

        alert("Please Enter Patient Name");

        return false;

    }

    if (!/^\d{10}$/.test(mobile)) {

        alert("Enter Valid 10-Digit Mobile Number");

        return false;

    }

    return true;

}
