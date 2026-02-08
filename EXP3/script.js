document.getElementById('registrationForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const username = document.getElementById('username').value.trim();
    const email = document.getElementById('email').value.trim();
    const phone = document.getElementById('phone').value.trim();
    const password = document.getElementById('password').value;
    const confirmPassword = document.getElementById('confirmPassword').value;
    const errorDisplay = document.getElementById('errorMessage');

    // 1. Check for empty fields (trim handled above)
    if (!username || !email || !phone || !password || !confirmPassword) {
        errorDisplay.innerText = "All fields are required.";
        return;
    }

    // 2. Phone number validation (10 digits, numeric only)
    const phoneRegex = /^[0-9]{10}$/;
    if (!phoneRegex.test(phone)) {
        errorDisplay.innerText = "Phone number must be exactly 10 digits.";
        return;
    }

    /* 3. Email validation: 
       - letters before @
       - 3 letters between @ and .
       - 2 or 3 letters after .
    */
    const emailRegex = /^[a-zA-Z]+@[a-zA-Z]{3}\.[a-zA-Z]{2,3}$/;
    if (!emailRegex.test(email)) {
        errorDisplay.innerText = "Email format: letters@abc.xyz (3 chars after @, 2-3 after dot).";
        return;
    }

    /* 4. Password validation:
       - min length 7
       - 1 capital letter
       - 1 digit
       - 1 special character from (&,$,#,@)
    */
    const passRegex = /^(?=.*[A-Z])(?=.*\d)(?=.*[&@$#])[A-Za-z\d&@$#]{7,}$/;
    if (!passRegex.test(password)) {
        errorDisplay.innerText = "Password: min 7 chars, 1 uppercase, 1 digit, 1 special (&,$,#,@).";
        return;
    }

    // 5. Password match
    if (password !== confirmPassword) {
        errorDisplay.innerText = "Passwords do not match.";
        return;
    }

    // If all pass
    errorDisplay.style.color = "#27ae60";
    errorDisplay.innerText = "Registration Successful!";
    this.reset();
});