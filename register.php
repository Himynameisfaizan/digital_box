<?php
session_start();
include_once "config/connect.php";
include_once "util/function.php";

$contact = contact_us();

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

// Initialize variables
$error = '';
$success = '';
$form_data = [
    'name' => '',
    'last_name' => '',
    'email' => '',
    'mobile' => '',
    'address' => '',
    'city' => '',
    'state' => '',
    'zip_code' => ''
];

// Handle registration form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize and collect form data
    $form_data['name'] = mysqli_real_escape_string($conn, trim($_POST['name'] ?? ''));
    $form_data['last_name'] = mysqli_real_escape_string($conn, trim($_POST['last_name'] ?? ''));
    $form_data['email'] = mysqli_real_escape_string($conn, trim($_POST['email'] ?? ''));
    $form_data['mobile'] = mysqli_real_escape_string($conn, trim($_POST['mobile'] ?? ''));

    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $terms = isset($_POST['terms']) ? true : false;

    // Validation
    $errors = [];

    // Name validation
    if (empty($form_data['name'])) {
        $errors[] = "First name is required";
    } elseif (strlen($form_data['name']) < 2) {
        $errors[] = "First name must be at least 2 characters";
    }

    // Email validation
    if (empty($form_data['email'])) {
        $errors[] = "Email address is required";
    } elseif (!filter_var($form_data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address";
    } else {
        // Check if email already exists
        $check_email = "SELECT id FROM users WHERE email = '{$form_data['email']}' LIMIT 1";
        $result = mysqli_query($conn, $check_email);
        if (mysqli_num_rows($result) > 0) {
            $errors[] = "This email is already registered. Please use a different email or <a href='login.php'>login here</a>";
        }
    }

    // Mobile validation
    if (empty($form_data['mobile'])) {
        $errors[] = "Phone number is required";
    } elseif (!preg_match('/^[0-9]{10,15}$/', $form_data['mobile'])) {
        $errors[] = "Please enter a valid phone number (10-15 digits)";
    } else {
        // Check if mobile already exists
        $check_mobile = "SELECT id FROM users WHERE mobile = '{$form_data['mobile']}' LIMIT 1";
        $result = mysqli_query($conn, $check_mobile);
        if (mysqli_num_rows($result) > 0) {
            $errors[] = "This phone number is already registered";
        }
    }

    // Password validation
    if (empty($password)) {
        $errors[] = "Password is required";
    } elseif (strlen($password) < 8) {
        $errors[] = "Password must be at least 8 characters long";
    } elseif (!preg_match('/[A-Z]/', $password)) {
        $errors[] = "Password must contain at least one uppercase letter";
    } elseif (!preg_match('/[a-z]/', $password)) {
        $errors[] = "Password must contain at least one lowercase letter";
    } elseif (!preg_match('/[0-9]/', $password)) {
        $errors[] = "Password must contain at least one number";
    }

    // Confirm password validation
    if ($password !== $confirm_password) {
        $errors[] = "Passwords do not match";
    }

    // Terms validation
    if (!$terms) {
        $errors[] = "You must agree to the Terms & Conditions";
    }

    // If no errors, insert into database
    if (empty($errors)) {
        // Hash the password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Insert query
        $insert_query = "INSERT INTO users (
            name, 
            last_name, 
            mobile, 
            email, 
            password,  
            created_at
        ) VALUES (
            '{$form_data['name']}',
            '{$form_data['last_name']}',
            '{$form_data['mobile']}',
            '{$form_data['email']}',
            '$hashed_password',
            NOW()
        )";

        if (mysqli_query($conn, $insert_query)) {
            $user_id = mysqli_insert_id($conn);

            // Set success message
            $success = "Registration successful! You can now login.";

            // Optionally auto login
            $_SESSION['user_id'] = $user_id;
            $_SESSION['user_name'] = $form_data['name'] . ' ' . $form_data['last_name'];
            $_SESSION['user_email'] = $form_data['email'];
            header("Location: ".$site."user/dashboard.php");
            exit();

            // Clear form data
            $form_data = array_fill_keys(array_keys($form_data), '');

            // Redirect to login after 3 seconds
            echo "<script>
                setTimeout(function() {
                    window.location.href = 'login.php';
                }, 3000);
            </script>";
        } else {
            $errors[] = "Registration failed: " . mysqli_error($conn);
        }
    }

    // Set error message if any
    if (!empty($errors)) {
        $error = implode("<br>", $errors);
    }
}
?>
<!doctype html>
<html class="no-js" lang="zxx">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Register | <?= htmlspecialchars($contact['company_name']) ?></title>
    <meta name="description" content="Create an account with <?= htmlspecialchars($contact['company_name']) ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php include('link.php') ?>
</head>

<body>

    <!-- Header area start -->
    <?php include('header.php') ?>
    <!-- Header area end -->

    <!-- Body main wrapper start -->
    <main>

        <!-- Breadcrumb area start  -->
        <div class="breadcrumb__area theme-bg-1 p-relative z-index-11 pt-95 pb-95">
            <div class="breadcrumb__thumb" data-background="assets/imgs/banner/page-bg.png"></div>
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xxl-12">
                        <div class="breadcrumb__wrapper text-center">
                            <h2 class="breadcrumb__title">Create Account</h2>
                            <div class="breadcrumb__menu">
                                <nav>
                                    <ul>
                                        <li><span><a href="<?= htmlspecialchars($site) ?>">Home</a></span></li>
                                        <li><span>Register</span></li>
                                    </ul>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Breadcrumb area end  -->

        <!-- REGISTER SECTION START -->
        <section class="register-section">
            <div class="register-container">
                <div class="register-box">
                    <h2>Create Account</h2>
                    <p>Join us today! Fill in your details</p>

                    <!-- Display error message -->
                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger"
                            style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px; margin-bottom: 20px; border: 1px solid #f5c6cb;">
                            <?= $error ?>
                        </div>
                    <?php endif; ?>

                    <!-- Display success message -->
                    <?php if (!empty($success)): ?>
                        <div class="alert alert-success"
                            style="background: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin-bottom: 20px; border: 1px solid #c3e6cb;">
                            <?= htmlspecialchars($success) ?>
                        </div>
                    <?php endif; ?>

                    <form action="" method="POST">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="register-group">
                                    <label>First Name *</label>
                                    <input type="text" name="name" placeholder="Enter first name"
                                        value="<?= htmlspecialchars($form_data['name']) ?>" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="register-group">
                                    <label>Last Name</label>
                                    <input type="text" name="last_name" placeholder="Enter last name"
                                        value="<?= htmlspecialchars($form_data['last_name']) ?>">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="register-group">
                                    <label>Email Address *</label>
                                    <input type="email" name="email" placeholder="Enter email"
                                        value="<?= htmlspecialchars($form_data['email']) ?>" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="register-group">
                                    <label>Phone Number *</label>
                                    <input type="tel" name="mobile" placeholder="Enter phone number"
                                        value="<?= htmlspecialchars($form_data['mobile']) ?>" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-6">
                                <div class="register-group">
                                    <label>Password *</label>
                                    <input type="password" name="password"
                                        placeholder="Create password (min. 8 characters)" required>
                                    <small style="color: #666; display: block; margin-top: 5px;">
                                        Password must contain at least 8 characters, one uppercase, one lowercase, and
                                        one
                                        number
                                    </small>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="register-group">
                                    <label>Confirm Password *</label>
                                    <input type="password" name="confirm_password" placeholder="Confirm password"
                                        required>
                                </div>
                            </div>
                        </div>

                        <div class="register-options">
                            <label>
                                <input type="checkbox" name="terms" required>
                                I agree to <a href="terms.php" target="_blank">Terms & Conditions</a> and
                                <a href="privacy.php" target="_blank">Privacy Policy</a> *
                            </label>
                        </div>

                        <button type="submit" class="register-btn">Create Account</button>

                        <p class="register-login-text">
                            Already have an account? <a href="login.php">Login here</a>
                        </p>
                    </form>

                    <hr style="margin: 20px 0; border-color: #eee;">

                    <p style="text-align: center; color: #666; font-size: 14px;">
                        By creating an account, you agree to receive marketing emails from us.
                        You can unsubscribe at any time.
                    </p>
                </div>
            </div>
        </section>
        <!-- REGISTER SECTION END -->

    </main>
    <!-- Body main wrapper end -->

    <!-- Footer area start -->
    <?php include('footer.php') ?>

    <script>
        // Optional: Add password strength indicator
        document.querySelector('input[name="password"]')?.addEventListener('input', function (e) {
            const password = e.target.value;
            const strengthIndicator = document.createElement('div');

            // You can add visual feedback here if needed
        });

        // Optional: Confirm password match on the fly
        document.querySelector('input[name="confirm_password"]')?.addEventListener('input', function (e) {
            const password = document.querySelector('input[name="password"]').value;
            const confirm = e.target.value;

            if (password !== confirm) {
                e.target.setCustomValidity('Passwords do not match');
            } else {
                e.target.setCustomValidity('');
            }
        });
    </script>
</body>

</html>