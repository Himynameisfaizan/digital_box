<?php
session_start();
include_once "config/connect.php";
include_once "util/function.php";

$contact = contact_us();

// Initialize variables
$error = '';
$success = '';
$token = isset($_GET['token']) ? mysqli_real_escape_string($conn, $_GET['token']) : '';

// Verify token
if (empty($token)) {
    header("Location: forgot-password.php");
    exit();
}

// Check if token is valid
$query = "SELECT * FROM users WHERE reset_token = '$token' AND reset_expiry > NOW() LIMIT 1";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 0) {
    $error = "Invalid or expired reset link. Please request a new one.";
}

$user = mysqli_fetch_assoc($result);

// Process password reset form
if ($_SERVER['REQUEST_METHOD'] == 'POST' && empty($error)) {
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Validation
    $errors = [];

    if (empty($password)) {
        $errors[] = "Password is required";
    } elseif (strlen($password) < 8) {
        $errors[] = "Password must be at least 8 characters";
    }

    if ($password !== $confirm_password) {
        $errors[] = "Passwords do not match";
    }

    if (empty($errors)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $update_query = "UPDATE users SET 
                        password = '$hashed_password',
                        reset_token = NULL,
                        reset_expiry = NULL 
                        WHERE id = '{$user['id']}'";

        if (mysqli_query($conn, $update_query)) {
            $success = "Password reset successfully! You can now login with your new password.";

            // Redirect to login after 3 seconds
            echo "<script>
                setTimeout(function() {
                    window.location.href = 'login.php';
                }, 3000);
            </script>";
        } else {
            $error = "Something went wrong. Please try again.";
        }
    } else {
        $error = implode("<br>", $errors);
    }
}
?>
<!doctype html>
<html class="no-js" lang="zxx">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Reset Password |
        <?= htmlspecialchars($contact['company_name']) ?>
    </title>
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
                            <h2 class="breadcrumb__title">Reset Password</h2>
                            <div class="breadcrumb__menu">
                                <nav>
                                    <ul>
                                        <li><span><a href="<?= htmlspecialchars($site) ?>">Home</a></span></li>
                                        <li><span>Reset Password</span></li>
                                    </ul>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Breadcrumb area end  -->

        <!-- RESET PASSWORD SECTION START -->
        <section class="reset-section" style="padding: 80px 0;">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-6">
                        <div class="reset-box"
                            style="background: white; padding: 40px; border-radius: 10px; box-shadow: 0 0 20px rgba(0,0,0,0.1);">
                            <h2 style="text-align: center; margin-bottom: 20px;">Reset Password</h2>

                            <!-- Display error message -->
                            <?php if (!empty($error)): ?>
                                <div
                                    style="background: #f8d7da; color: #721c24; padding: 12px; border-radius: 5px; margin-bottom: 20px; border: 1px solid #f5c6cb;">
                                    <?= $error ?>
                                </div>
                            <?php endif; ?>

                            <!-- Display success message -->
                            <?php if (!empty($success)): ?>
                                <div
                                    style="background: #d4edda; color: #155724; padding: 12px; border-radius: 5px; margin-bottom: 20px; border: 1px solid #c3e6cb;">
                                    <?= htmlspecialchars($success) ?>
                                </div>
                            <?php endif; ?>

                            <?php if (empty($error) && empty($success)): ?>
                                <p style="text-align: center; margin-bottom: 30px; color: #666;">
                                    Enter your new password below.
                                </p>

                                <form action="" method="POST">
                                    <div style="margin-bottom: 25px;">
                                        <label style="display: block; margin-bottom: 8px; font-weight: 600;">New
                                            Password</label>
                                        <input type="password" name="password" placeholder="Enter new password" required
                                            style="width: 100%; padding: 12px; border: 2px solid #e1e5e9; border-radius: 5px;">
                                        <small style="color: #666;">Minimum 8 characters</small>
                                    </div>

                                    <div style="margin-bottom: 25px;">
                                        <label style="display: block; margin-bottom: 8px; font-weight: 600;">Confirm
                                            Password</label>
                                        <input type="password" name="confirm_password" placeholder="Confirm new password"
                                            required
                                            style="width: 100%; padding: 12px; border: 2px solid #e1e5e9; border-radius: 5px;">
                                    </div>

                                    <button type="submit"
                                        style="width: 100%; padding: 14px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none; border-radius: 5px; font-size: 16px; font-weight: 600; cursor: pointer; margin-bottom: 20px;">
                                        Reset Password
                                    </button>
                                </form>
                            <?php endif; ?>

                            <p style="text-align: center;">
                                <a href="login.php" style="color: #667eea;">Back to Login</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- RESET PASSWORD SECTION END -->

    </main>
    <!-- Body main wrapper end -->

    <!-- Footer area start -->
    <?php include('footer.php') ?>
</body>

</html>