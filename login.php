<?php
session_start();
include_once "config/connect.php";
include_once "util/function.php";

$contact = contact_us();

// Initialize variables
$error = '';
$success = '';
$email = '';

// Check if user is already logged in
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

// Check for remember me cookie
if (isset($_COOKIE['remember_token']) && !isset($_SESSION['user_id'])) {
    $token = mysqli_real_escape_string($conn, $_COOKIE['remember_token']);
    $query = "SELECT * FROM users WHERE remember_token = '$token' LIMIT 1";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'] . ' ' . $user['last_name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_mobile'] = $user['mobile'];

        header("Location: dashboard.php");
        exit();
    }
}

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $password = $_POST['password'];
    $remember = isset($_POST['remember']) ? true : false;

    // Validation
    if (empty($email) || empty($password)) {
        $error = "Please fill in all fields";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address";
    } else {
        // Check user credentials
        $query = "SELECT * FROM users WHERE email = '$email' LIMIT 1";
        $result = mysqli_query($conn, $query);

        if (mysqli_num_rows($result) > 0) {
            $user = mysqli_fetch_assoc($result);

            // Verify password
            if (password_verify($password, $user['password'])) {
                // Set session variables
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'] . ' ' . $user['last_name'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_mobile'] = $user['mobile'];
                $_SESSION['user_profile'] = $user['profile_pic'];

                // Handle remember me
                if ($remember) {
                    $token = bin2hex(random_bytes(32));
                    $expiry = time() + (86400 * 30); // 30 days

                    // Store token in database
                    $update_query = "UPDATE users SET remember_token = '$token' WHERE id = '{$user['id']}'";
                    mysqli_query($conn, $update_query);

                    // Set cookie
                    setcookie('remember_token', $token, $expiry, '/', '', false, true);
                }

                $success = "Login successful! Redirecting...";
                echo "<script>
                    setTimeout(function() {
                        window.location.href = 'dashboard.php';
                    }, 1500);
                </script>";

            } else {
                $error = "Invalid email or password";
            }
        } else {
            $error = "Invalid email or password";
        }
    }
}
?>
<!doctype html>
<html class="no-js" lang="zxx">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Login | <?= htmlspecialchars($contact['company_name']) ?></title>
    <meta name="description" content="">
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
                            <h2 class="breadcrumb__title">Login</h2>
                            <div class="breadcrumb__menu">
                                <nav>
                                    <ul>
                                        <li><span><a href="<?= htmlspecialchars($site) ?>">Home</a></span></li>
                                        <li><span>Login</span></li>
                                    </ul>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Breadcrumb area end  -->

        <!-- LOGIN SECTION START -->
        <section class="login-section">
            <div class="login-container">
                <div class="login-box">
                    <h2>Login to Your Account</h2>
                    <p>Welcome back! Please enter your details</p>

                    <!-- Display error message -->
                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger"
                            style="background: #f8d7da; color: #721c24; padding: 12px; border-radius: 5px; margin-bottom: 20px; border: 1px solid #f5c6cb;">
                            <?= htmlspecialchars($error) ?>
                        </div>
                    <?php endif; ?>

                    <!-- Display success message -->
                    <?php if (!empty($success)): ?>
                        <div class="alert alert-success"
                            style="background: #d4edda; color: #155724; padding: 12px; border-radius: 5px; margin-bottom: 20px; border: 1px solid #c3e6cb;">
                            <?= htmlspecialchars($success) ?>
                        </div>
                    <?php endif; ?>

                    <form action="" method="POST">
                        <div class="input-group">
                            <label>Email Address</label>
                            <input type="email" name="email" placeholder="Enter your email"
                                value="<?= htmlspecialchars($email) ?>" required>
                        </div>

                        <div class="input-group">
                            <label>Password</label>
                            <input type="password" name="password" placeholder="Enter your password" required>
                        </div>

                        <div class="extra-options">
                            <label>
                                <input type="checkbox" name="remember"> Remember me
                            </label>
                            <a href="forgot-password.php">Forgot Password?</a>
                        </div>

                        <button type="submit" class="login-btn">Login</button>

                        <p class="signup-text">
                            Don't have an account? <a href="register.php">Sign Up</a>
                        </p>
                    </form>
                </div>
            </div>
        </section>
        <!-- LOGIN SECTION END -->

    </main>
    <!-- Body main wrapper end -->

    <!-- Footer area start -->
    <?php include('footer.php') ?>
</body>

</html>