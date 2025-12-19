<?php
session_start();

// Preserve errors and active form
$errors = [
    'login'    => $_SESSION['login_error'] ?? '',
    'register' => $_SESSION['register_error'] ?? ''
];
$activeForm = $_SESSION['active_form'] ?? 'login';

// Clear session messages after displaying (so they don't persist forever)
unset($_SESSION['login_error'], $_SESSION['register_error'], $_SESSION['active_form']);

function showError($error) {
    return !empty($error) ? "<p class='error-message'>$error</p>" : '';
}

function isActiveForm($formName, $activeForm) {
    return $formName === $activeForm ? 'active' : '';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EMS - Employee Management System</title>

    <!-- Google Font for formal look -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Your CSS with cache busting -->
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">

    <!-- Fallback if Font Awesome needed later -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

    <div class="container">

        <!-- Login Form -->
        <div class="form-box <?= isActiveForm('login', $activeForm); ?>" id="login-form">
            <form action="login_register.php" method="post" novalidate>
                <h2>Welcome Back</h2>
                <p style="text-align:center; color:#64748b; margin-bottom:20px;">Login to your account</p>
                
                <?= showError($errors['login']); ?>

                <input type="email" name="email" placeholder="Email Address" required autocomplete="email">
                <input type="password" name="password" placeholder="Password" required autocomplete="current-password">

                <button type="submit" name="login">Login</button>

                <p>Don't have an account? 
                    <a href="#" onclick="showForm('register-form')">Register here</a>
                </p>
            </form>
        </div>

        <!-- Register Form -->
        <div class="form-box <?= isActiveForm('register', $activeForm); ?>" id="register-form">
            <form action="login_register.php" method="post" novalidate>
                <h2>Create Account</h2>
                <p style="text-align:center; color:#64748b; margin-bottom:20px;">Join the Employee Management System</p>
                
                <?= showError($errors['register']); ?>

                <input type="text" name="name" placeholder="Full Name" required autocomplete="name">
                <input type="email" name="email" placeholder="Email Address" required autocomplete="email">
                <input type="password" name="password" placeholder="Create Password" required minlength="6" autocomplete="new-password">

                <select name="role" required>
                    <option value="">---- Select Role ----</option>
                    <option value="employee">Employee</option>
                    <!-- Remove or hide admin option in production -->
                    <!-- <option value="admin">Administrator</option> -->
                </select>

                <button type="submit" name="register">Register</button>

                <p>Already have an account? 
                    <a href="#" onclick="showForm('login-form')">Login here</a>
                </p>
            </form>
        </div>

    </div>

    <!-- Form Switch Script -->
    <script>
        function showForm(formId) {
            // Hide all forms
            document.querySelectorAll('.form-box').forEach(box => {
                box.classList.remove('active');
            });
            // Show selected form
            document.getElementById(formId).classList.add('active');
        }
    </script>

</body>
</html>