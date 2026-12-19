function validate() {
    var firstName = document.getElementById("firstName");
    var lastName = document.getElementById("lastName");
    var password = document.getElementById("password");
    var repID = document.getElementById("repID");
    var phone = document.getElementById("phone");
    var email = document.getElementById("email");
    var confirmation = document.getElementById("confirmation").checked;
    var namePattern = /^[A-Za-z]+([ '-][A-Za-z]+)*$/;
    var passwordLength = /^.{1,7}$/;
    var specialCharacter = /^[^A-Za-z0-9\s]/;
    var uppercase = /[A-Z]/;
    var number = /[0-9]/;
    var idPattern = /^[0-9]{4}$/;
    var phonePattern = /^([0-9]{10}|[0-9]{3}-[0-9]{3}-[0-9]{4}|[0-9]{3} [0-9]{3} [0-9]{4}) ext\.? [0-9]+$/i;
    var emailPattern = /^[A-Za-z0-9_%+-]+(\.[A-Za-z0-9_%+-]+)*@[A-Za-z0-9]+([.-][A-Za-z0-9]+)*\.[A-Za-z]{2,5}$/;

    if (!namePattern.test(firstName.value)) {
        alert("Enter a valid first name using letters, spaces, apostrophes or hyphens.");
        firstName.focus();
        firstName.select();
        return false;
    }

    if (!namePattern.test(lastName.value)) {
        alert("Enter a valid last name using letters, spaces, apostrophes or hyphens.");
        lastName.focus();
        lastName.select();
        return false;
    }

    if (!passwordLength.test(password.value)) {
        alert("Your password must contain 1 to 7 characters. Please re-enter.");
        password.focus();
        password.select();
        return false;
    }

    if (!specialCharacter.test(password.value)) {
        alert("Your password must begin with a special character. Please re-enter.");
        password.focus();
        password.select();
        return false;
    }

    if (!uppercase.test(password.value)) {
        alert("Your password must contain at least one uppercase letter. Please re-enter.");
        password.focus();
        password.select();
        return false;
    }

    if (!number.test(password.value)) {
        alert("Your password must contain at least one number. Please re-enter.");
        password.focus();
        password.select();
        return false;
    }

    if (!idPattern.test(repID.value)) {
        alert("Moving Representative's ID should consist of only numbers and be 4 digits in length. Please re-enter.");
        repID.focus();
        repID.select();
        return false;
    }

    if (!phonePattern.test(phone.value)) {
        alert("Enter a 10-digit phone number with spaces, dashes or no separators, followed by ext and an extension number.");
        phone.focus();
        phone.select();
        return false;
    }

    if (confirmation == true) {
        if (!emailPattern.test(email.value)) {
            alert("Enter a valid email address containing @ and a domain ending in 2 to 5 letters.");
            email.focus();
            email.select();
            return false;
        }
    }
    return true;
}

function togglePassword() {
    var password = document.getElementById("password");
    var icon = document.getElementById("passwordIcon");
    if (password.type == "password") {
        password.type = "text";
        icon.value = "⊘";
    } else {
        password.type = "password";
        icon.value = "👁";
    }
}

function emailRequired() {
    var confirmation = document.getElementById("confirmation").checked;
    if (confirmation == true) {
        document.getElementById("emailRequired").innerHTML = "REQUIRED";
    } else {
        document.getElementById("emailRequired").innerHTML = "";
    }
}

function resetLogin() {
    document.getElementById("password").type = "password";
    document.getElementById("passwordIcon").value = "👁";
    document.getElementById("emailRequired").innerHTML = "";
}

var loginForm = document.getElementById("loginForm");
loginForm.addEventListener("reset", resetLogin);