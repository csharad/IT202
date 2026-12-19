var representatives = [
    {
        firstName: "Chiya",
        lastName: "Sharad",
        password: "&Axe433",
        repID: "7599",
        phone: "856-928-8524 ext 333",
        email: "csharad@mou.com"
    },
    {
        firstName: "Karlie",
        lastName: "Doen",
        password: "!Br668",
        repID: "3867",
        phone: "728-572-9547 ext 294",
        email: "kdoes@mou.com"
    },
    {
        firstName: "Bailey",
        lastName: "Smith",
        password: "*Thi222",
        repID: "9528",
        phone: "859-284-7164 ext 953",
        email: "bsmith@mou.com"
    },
    {
        firstName: "Bob",
        lastName: "Smith",
        password: "$Ty934",
        repID: "9014",
        phone: "816-482-0471 ext 374",
        email: "bsmith2@mou.com"
    },
    {
        firstName: "Polly",
        lastName: "Parton",
        password: "!Yes467",
        repID: "7349",
        phone: "930-285-7361 ext 482",
        email: "pparton@mou.com"
    },
    {
        firstName: "Sabrina",
        lastName: "Reiner",
        password: "#Esp863",
        repID: "7295",
        phone: "834-501-9538 ext 524",
        email: "sreiner@mou.com"
    },
    {
        firstName: "Taylor",
        lastName: "Grande",
        password: "&Wi304",
        repID: "2940",
        phone: "827-493-7566 ext 483",
        email: "tgrande@mou.com"
    },
    {
        firstName: "Ariana",
        lastName: "Swift",
        password: "%Pi950",
        repID: "7945",
        phone: "849-375-0013 ext 299",
        email: "aswift@mou.com"
    },
    {
        firstName: "Finn",
        lastName: "Lock",
        password: "*Th330",
        repID: "8294",
        phone: "827-509-3817 ext 508",
        email: "flock@mou.com"
    },
    {
        firstName: "Kim",
        lastName: "Burton",
        password: "&Hor222",
        repID: "6759",
        phone: "475-928-5761 ext 366",
        email: "kburton@mou.com"
    }
];

var loginForm = document.getElementById("loginForm");
loginForm.addEventListener("submit", validate);
loginForm.addEventListener("reset", resetLogin);

function validate(e) {
    e.preventDefault();
    var firstName = document.getElementById("firstName");
    var lastName = document.getElementById("lastName");
    var password = document.getElementById("password");
    var repID = document.getElementById("repID");
    var phone = document.getElementById("phone");
    var email = document.getElementById("email");
    var confirmation = document.getElementById("confirmation").checked;
    var transaction = document.getElementById("transaction").value;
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
    verify(firstName.value, lastName.value, password.value, repID.value,
        phone.value, email.value, confirmation, transaction);

    return false;
}

function verify(firstName, lastName, password, repID, phone, email, confirmation, transaction) {
    for (var i = 0; i < representatives.length; i++) {
        var rep = representatives[i];

        if (firstName.toLowerCase() == rep.firstName.toLowerCase() &&
            lastName.toLowerCase() == rep.lastName.toLowerCase() &&
            password == rep.password &&
            repID == rep.repID &&
            phone.replace(/[^0-9]/g, "") == rep.phone.replace(/[^0-9]/g, "")) {

            if (confirmation == false || email.toLowerCase() == rep.email.toLowerCase()) {
                alert("Welcome, " + firstName + " " + lastName +
                    "! You have entered the system. Transaction: " + transaction);
                return true;
            }
        }
    }
    alert("An account for " + firstName + " " + lastName + " could not be found.");
    return false;
}

function togglePassword() {
    var password = document.getElementById("password");
    var icon = document.getElementById("passwordIcon");
    if (password.type == "password") {
        password.type = "text";
        icon.innerHTML = "⊘";
    } else {
        password.type = "password";
        icon.innerHTML = "👁";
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
    document.getElementById("passwordIcon").innerHTML = "👁";
    document.getElementById("emailRequired").innerHTML = "";
}
