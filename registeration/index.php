<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Registration Form</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #eef2f3;
            padding: 20px;
        }
        .container {
            width: 480px;
            margin: auto;
            background: #fff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h2 { text-align: center; }

        .alert {
            padding: 12px;
            background: #ffdddd;
            border-left: 5px solid red;
            margin-bottom: 15px;
            display: none;
        }
        .success {
            padding: 12px;
            background: #ddffdd;
            border-left: 5px solid green;
            margin-bottom: 15px;
            display: none;
        }

        .form-group { margin-bottom: 15px; }
        label { font-weight: bold; display: block; }

        input, select {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .error {
            color: red;
            font-size: 13px;
        }

        .btn {
            width: 100%;
            padding: 10px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .btn:disabled {
            background: gray;
        }

    </style>

</head>

<body>

    <div class="container">
        <h2>Registration Form</h2>

        <div id="topError" class="alert"></div>
        <div id="successMsg" class="success"></div>

        <form id="regForm" action="submit.php" method="POST">

            <div class="form-group">
                <label>First Name *</label>
                <input type="text" name="first_name" id="first_name" required />
                <div class="error"></div>
            </div>

            <div class="form-group">
                <label>Last Name *</label>
                <input type="text" name="last_name" id="last_name" required />
                <div class="error"></div>
            </div>

            <div class="form-group">
                <label>Email *</label>
                <input type="email" name="email" id="email" required />
                <div class="error"></div>
            </div>

            <div class="form-group">
                <label>Phone Number *</label>
                <input type="text" name="phone" id="phone" required />
                <div class="error"></div>
            </div>

            <div class="form-group">
                <label>Age</label>
                <input type="number" name="age" />
            </div>

            <div class="form-group">
                <label>Gender *</label>
                <input type="radio" name="gender" value="Male" /> Male
                <input type="radio" name="gender" value="Female" /> Female
                <input type="radio" name="gender" value="Other" /> Other
            </div>

            <div class="form-group">
                <label>Address</label>
                <input type="text" name="address" />
            </div>

            <div class="form-group">
                <label>Country</label>
                <select name="country" id="country">
                    <option value="India">India</option>
                    <option value="USA">USA</option>
                </select>
            </div>

            <div class="form-group">
                <label>State</label>
                <select name="state">
                    <option value="Telangana">Telangana</option>
                    <option value="Maharashtra">Maharashtra</option>
                </select>
            </div>

            <div class="form-group">
                <label>City</label>
                <select name="city">
                    <option value="Hyderabad">Hyderabad</option>
                    <option value="Mumbai">Mumbai</option>
                </select>
            </div>

            <div class="form-group">
                <label>Password *</label>
                <input type="password" name="password" id="password" required />
                <div class="error"></div>
            </div>

            <div class="form-group">
                <label>Confirm Password *</label>
                <input type="password" name="confirm_password" id="confirm_password" required />
                <div class="error"></div>
            </div>

            <div class="form-group">
                <input type="checkbox" id="terms" /> I agree to Terms & Conditions
            </div>

            <button type="submit" id="submitBtn" class="btn" disabled>Register</button>

        </form>
    </div>

<script>
    const form = document.getElementById("regForm");
    const submitBtn = document.getElementById("submitBtn");
    const topError = document.getElementById("topError");
    const successMsg = document.getElementById("successMsg");

    const disposableDomains = ["tempmail.com", "10minmail.com", "yopmail.com"];

    function showError(input, message) {
        input.style.border = "1px solid red";
        const errorBox = input.parentElement.querySelector(".error");
        errorBox.textContent = message;
    }

    function clearError(input) {
        input.style.border = "1px solid #ccc";
        const errorBox = input.parentElement.querySelector(".error");
        errorBox.textContent = "";
    }

    function validateRequired(input) {
        if (input.value.trim() === "") {
            showError(input, "This field is required");
            return false;
        }
        clearError(input);
        return true;
    }

    function validateEmail() {
        let email = document.getElementById("email");
        let value = email.value.trim();
        if (!value.includes("@")) {
            showError(email, "Enter a valid email");
            return false;
        }

        let domain = value.split("@")[1];
        if (disposableDomains.includes(domain)) {
            showError(email, "Disposable emails are not allowed");
            return false;
        }
        clearError(email);
        return true;
    }

    function validatePhone() {
        let phone = document.getElementById("phone");
        if (!phone.value.startsWith("+")) {
            showError(phone, "Phone must start with country code (e.g. +91)");
            return false;
        }
        clearError(phone);
        return true;
    }

    function validatePasswordStrength() {
        let pass = document.getElementById("password");
        let value = pass.value;

        let strength = "Weak";
        if (value.length >= 6 && /[A-Z]/.test(value) && /[0-9]/.test(value)) strength = "Medium";
        if (value.length >= 10 && /[^A-Za-z0-9]/.test(value)) strength = "Strong";

        showError(pass, "Password Strength: " + strength);
        return true;
    }

    function validatePasswordMatch() {
        let pass = document.getElementById("password");
        let cpass = document.getElementById("confirm_password");

        if (pass.value !== cpass.value) {
            showError(cpass, "Passwords do not match");
            return false;
        }
        clearError(cpass);
        return true;
    }

    function validateGender() {
        const gender = document.querySelectorAll("input[name='gender']:checked");
        return gender.length > 0;
    }

    function validateTerms() {
        return document.getElementById("terms").checked;
    }

    function checkAll() {
        let valid =
            validateRequired(document.getElementById("first_name")) &&
            validateRequired(document.getElementById("last_name")) &&
            validateEmail() &&
            validatePhone() &&
            validatePasswordMatch();

        submitBtn.disabled = !valid;
    }

    document.querySelectorAll("input").forEach(inp => {
        inp.addEventListener("input", checkAll);
    });

    document.getElementById("password").addEventListener("input", validatePasswordStrength);

    form.addEventListener("submit", function (e) {
        e.preventDefault();

        topError.style.display = "none";
        successMsg.style.display = "none";

        if (
            !validateRequired(document.getElementById("first_name")) ||
            !validateRequired(document.getElementById("last_name")) ||
            !validateEmail() ||
            !validatePhone() ||
            !validatePasswordMatch() ||
            !validateGender() ||
            !validateTerms()
        ) {
            topError.style.display = "block";
            topError.textContent = "❌ Please correct the highlighted errors.";
            return;
        }

        successMsg.style.display = "block";
        successMsg.textContent =
            "✔️ Registration Successful! Your profile has been submitted successfully.";

        form.reset();
        submitBtn.disabled = true;
    });
</script>

</body>
</html>
