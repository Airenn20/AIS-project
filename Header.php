<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>iPrint</title>
    <link rel="stylesheet" href="Header.css">
</head>
<body>

    <div class="header-container">
        <img src="LOGO.png" alt="iPrint Logo" class="logo">
        
        <div class="header-right">
            <button id="openModal" class="login-btn">Account</button>
        </div>
    </div>

    <!-- Account Selection Modal -->
    <div id="authModal" class="modal">
        <div class="modal-content modal-upper-right">
            <span class="close">&times;</span>
            <h2>Access iPrint</h2>
            <div class="modal-links">
                <button class="modal-link" id="showLogin">Login</button>
                <button class="modal-link" id="showSignup">Sign up</button>
            </div>
        </div>
    </div>

    <!-- Login Form Modal -->
    <div id="loginModal" class="modal">
        <div class="modal-content login-form-modal">
            <button class="back-btn" id="backFromLogin">← Back</button>
            <span class="close-login">&times;</span>
            
            <div class="login-logo-container">
                <img src="LOGO.png" alt="iPrint Logo" class="login-logo">
            </div>
            
            <h2>Login</h2>
            
            <form action="Login.php" method="POST">
                <div class="form-group">
                    <input type="text" id="username" name="username" placeholder="Enter Username" required>
                </div>
                
                <div class="form-group">
                    <input type="password" id="password" name="password" placeholder="Enter Password" required>
                </div>
                
                <button type="submit" class="login-submit-btn">Login</button>
            </form>
            
            <p class="signup-link"><a href="#" id="switchToSignup">Sign Up</a></p>
        </div>
    </div>

    <!-- Sign Up Form Modal -->
 <div id="signupModal" class="modal">
    <div class="modal-content login-form-modal">
        <button class="back-btn" id="backFromSignup">← Back</button>
        <span class="close-signup">&times;</span>

        <div class="login-logo-container">
            <img src="LOGO.png" alt="iPrint Logo" class="login-logo">
        </div>

        <h2>Sign Up</h2>

        <!-- SHOW ERROR -->
        <?php if(isset($_SESSION['signup_error'])): ?>
            <p style="color:red; text-align:center; font-size:14px;">
                <?= $_SESSION['signup_error']; ?>
            </p>
        <?php endif; ?>
        <form action="Signup.php" method="POST" id="signupForm">

            <div class="form-group">
                <input type="text" name="fullname" placeholder="Enter Full Name"
                    value="<?= $_SESSION['signup_data']['fullname'] ?? '' ?>"
                    pattern="^[A-Za-z]+(?: [A-Za-z]+)+$"
                    title="Please enter your full name (at least first and last name)"
                    minlength="3"
                    maxlength="100" required>
            </div>

            <div class="form-group">
                <input type="email" name="email" placeholder="Enter Email Address"
                    pattern="[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$"
                    title="Please enter a valid email address"
                    value="<?= $_SESSION['signup_data']['email'] ?? '' ?>" required>
            </div>

            <div class="form-group">
                <input type="tel" name="contact" placeholder="Enter Contact Number (11 digits)"
                    pattern="^09[0-9]{9}$"
                    title="Please enter a valid Philippine mobile number (e.g., 09123456789)"
                    maxlength="11"
                    value="<?= $_SESSION['signup_data']['contact'] ?? '' ?>" required>
            </div>

            <div class="form-group">
                <input type="text" name="address" placeholder="Enter Complete Address"
                    value="<?= $_SESSION['signup_data']['address'] ?? '' ?>"
                    minlength="10"
                    maxlength="200"
                    title="Please enter your complete address"
                    required>
            </div>

            <div class="form-group">
                <input type="password" name="password" id="signupPassword" placeholder="Enter Password"
                    pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$"
                    title="Password must be at least 8 characters with uppercase, lowercase, number, and special character"
                    minlength="8"
                    maxlength="50" required>
                <span class="password-hint">Must contain: 8+ characters, uppercase, lowercase, number, and special character</span>
            </div>

            <div class="form-group">
                <input type="password" name="confirm_password" id="confirmPassword" placeholder="Confirm Password"
                    minlength="8"
                    maxlength="50" required>
                <span class="password-match" id="passwordMatch"></span>
            </div>

            <button type="submit" class="login-submit-btn">Sign Up</button>
        </form>

        <p class="signup-link"><a href="#" id="switchToLogin">Login</a></p>
    </div>
</div>

<!-- AUTO-OPEN SIGNUP MODAL IF ERROR -->
<?php if (isset($_SESSION['signup_error'])): ?>
<script>
    document.getElementById("signupModal").style.display = "block";
</script>
<?php endif; ?>

<!-- UNSET SESSION AFTER DISPLAYING -->
<?php
unset($_SESSION['signup_error']);
unset($_SESSION['signup_data']);
?>

    <!-- JavaScript -->
    <script>
        // Get modals
        const authModal = document.getElementById('authModal');
        const loginModal = document.getElementById('loginModal');
        const signupModal = document.getElementById('signupModal');
        const openModalBtn = document.getElementById('openModal');

        const showLoginBtn = document.getElementById('showLogin');
        const showSignupBtn = document.getElementById('showSignup');

        const closeAuth = document.getElementsByClassName('close')[0];
        const closeLogin = document.getElementsByClassName('close-login')[0];
        const closeSignup = document.getElementsByClassName('close-signup')[0];

        const switchToSignup = document.getElementById('switchToSignup');
        const switchToLogin = document.getElementById('switchToLogin');

        const backFromLogin = document.getElementById('backFromLogin');
        const backFromSignup = document.getElementById('backFromSignup');

        // Password matching validation for signup form
        const signupPassword = document.getElementById('signupPassword');
        const confirmPassword = document.getElementById('confirmPassword');
        const passwordMatch = document.getElementById('passwordMatch');
        const signupForm = document.getElementById('signupForm');

        // Real-time password match checking
        function checkPasswordMatch() {
            if (confirmPassword.value === '') {
                passwordMatch.textContent = '';
                passwordMatch.className = 'password-match';
            } else if (signupPassword.value === confirmPassword.value) {
                passwordMatch.textContent = '✓ Passwords match';
                passwordMatch.className = 'password-match match';
            } else {
                passwordMatch.textContent = '✗ Passwords do not match';
                passwordMatch.className = 'password-match no-match';
            }
        }

        confirmPassword.addEventListener('input', checkPasswordMatch);
        signupPassword.addEventListener('input', checkPasswordMatch);

        // Form validation on submit - STRICT PASSWORD CHECK
        signupForm.addEventListener('submit', function(e) {
            // Trim whitespace for comparison
            const pass1 = signupPassword.value.trim();
            const pass2 = confirmPassword.value.trim();
            
            // Check if passwords match
            if (pass1 !== pass2) {
                e.preventDefault();
                alert('Passwords do not match. Please try again.');
                confirmPassword.focus();
                return false;
            }
            
            // Check password length
            if (pass1.length < 8) {
                e.preventDefault();
                alert('Password must be at least 8 characters long.');
                signupPassword.focus();
                return false;
            }

            // Check for uppercase
            if (!/[A-Z]/.test(pass1)) {
                e.preventDefault();
                alert('Password must contain at least one uppercase letter.');
                signupPassword.focus();
                return false;
            }

            // Check for lowercase
            if (!/[a-z]/.test(pass1)) {
                e.preventDefault();
                alert('Password must contain at least one lowercase letter.');
                signupPassword.focus();
                return false;
            }

            // Check for number
            if (!/[0-9]/.test(pass1)) {
                e.preventDefault();
                alert('Password must contain at least one number.');
                signupPassword.focus();
                return false;
            }

            // Check for special character
            if (!/[@$!%*?&]/.test(pass1)) {
                e.preventDefault();
                alert('Password must contain at least one special character (@$!%*?&).');
                signupPassword.focus();
                return false;
            }
        });

        // Open Account Selection
        openModalBtn.onclick = () => authModal.style.display = 'block';

        // Show Login
        showLoginBtn.onclick = () => {
            authModal.style.display = 'none';
            loginModal.style.display = 'block';
        }

        // Show Signup
        showSignupBtn.onclick = () => {
            authModal.style.display = 'none';
            signupModal.style.display = 'block';
        }

        // Back buttons
        backFromLogin.onclick = () => {
            loginModal.style.display = 'none';
            authModal.style.display = 'block';
        }

        backFromSignup.onclick = () => {
            signupModal.style.display = 'none';
            authModal.style.display = 'block';
        }

        // Switch login ↔ signup
        switchToSignup.onclick = (e) => {
            e.preventDefault();
            loginModal.style.display = 'none';
            signupModal.style.display = 'block';
        }

        switchToLogin.onclick = (e) => {
            e.preventDefault();
            signupModal.style.display = 'none';
            loginModal.style.display = 'block';
        }

        // Close buttons
        closeAuth.onclick = () => authModal.style.display = 'none';
        closeLogin.onclick = () => loginModal.style.display = 'none';
        closeSignup.onclick = () => signupModal.style.display = 'none';

        // Close when clicking outside
        window.onclick = (event) => {
            if (event.target === authModal) authModal.style.display = 'none';
            if (event.target === loginModal) loginModal.style.display = 'none';
            if (event.target === signupModal) signupModal.style.display = 'none';
        }
    </script>

</body>
</html>