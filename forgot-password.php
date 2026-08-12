<?php
session_start();
include_once "config/connect.php";
include_once "util/function.php";

$contact = contact_us();

// Initialize variables
$error = '';
$success = '';
$email = '';

// Process forgot password form
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));

    // Validation
    if (empty($email)) {
        $error = "Please enter your email address";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address";
    } else {
        // Check if email exists
        $query = "SELECT * FROM users WHERE email = '$email' LIMIT 1";
        $result = mysqli_query($conn, $query);

        if (mysqli_num_rows($result) > 0) {
            $user = mysqli_fetch_assoc($result);

            // Generate reset token
            $token = bin2hex(random_bytes(32));
            $expiry = date('Y-m-d H:i:s', strtotime('+1 hour'));

            // Add reset_token and reset_expiry columns if not exists
            // Run this SQL once:
            // ALTER TABLE users ADD COLUMN reset_token VARCHAR(255) NULL, ADD COLUMN reset_expiry DATETIME NULL;

            // Store token in database
            $update_query = "UPDATE users SET 
                            reset_token = '$token',
                            reset_expiry = '$expiry' 
                            WHERE id = '{$user['id']}'";

            if (mysqli_query($conn, $update_query)) {
                // Send reset email
                $reset_link = $site . "/reset-password.php?token=" . $token;

                $to = $user['email'];
                $subject = "Password Reset Request - " . $contact['company_name'];

                $message = "
                <html>
                <head>
                    <title>Password Reset</title>
                </head>
                <body>
                    <div style='max-width: 600px; margin: 0 auto; padding: 20px;'>
                        <h2 style='color: #667eea;'>" . $contact['company_name'] . "</h2>
                        <h3>Hello " . htmlspecialchars($user['name']) . ",</h3>
                        <p>We received a request to reset your password. Click the link below to create a new password:</p>
                        <p><a href='" . $reset_link . "'>Reset Password</a></p>
                        <p>Or copy and paste this link: " . $reset_link . "</p>
                        <p>This link will expire in 1 hour.</p>
                        <p>If you didn't request this, please ignore this email.</p>
                        <hr>
                        <p>&copy; " . date('Y') . " " . $contact['company_name'] . "</p>
                    </div>
                </body>
                </html>
                ";

                // Headers
                $headers = "MIME-Version: 1.0" . "\r\n";
                $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
                $headers .= "From: " . $contact['company_name'] . " <noreply@" . $_SERVER['HTTP_HOST'] . ">" . "\r\n";

                if (mail($to, $subject, $message, $headers)) {
                    $success = "Password reset link has been sent to your email address.";
                } else {
                    // If mail fails, show link for demo
                    $success = "DEMO MODE: <a href='$reset_link'>Click here to reset your password</a>";
                }
            } else {
                $error = "Something went wrong. Please try again.";
            }
        } else {
            // Don't reveal if email exists or not for security
            $success = "If your email is registered, you will receive a password reset link shortly.";
        }
    }
}
?>
<!doctype html>
<html class="no-js" lang="zxx">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Forgot Password |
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
                            <h2 class="breadcrumb__title">Forgot Password</h2>
                            <div class="breadcrumb__menu">
                                <nav>
                                    <ul>
                                        <li><span><a href="<?= htmlspecialchars($site) ?>">Home</a></span></li>
                                        <li><span>Forgot Password</span></li>
                                    </ul>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Breadcrumb area end  -->

        <!-- FORGOT PASSWORD SECTION START -->
        <section class="forgot-section" style="padding: 80px 0;">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-6">
                        <div class="forgot-box"
                            style="background: white; padding: 40px; border-radius: 10px; box-shadow: 0 0 20px rgba(0,0,0,0.1);">
                            <h2 style="text-align: center; margin-bottom: 20px;">Forgot Password?</h2>
                            <p style="text-align: center; margin-bottom: 30px; color: #666;">
                                Enter your email address and we'll send you a link to reset your password.
                            </p>

                            <!-- Display error message -->
                            <?php if (!empty($error)): ?>
                                <div
                                    style="background: #f8d7da; color: #721c24; padding: 12px; border-radius: 5px; margin-bottom: 20px; border: 1px solid #f5c6cb;">
                                    <?= htmlspecialchars($error) ?>
                                </div>
                            <?php endif; ?>

                            <!-- Display success message -->
                            <?php if (!empty($success)): ?>
                                <div
                                    style="background: #d4edda; color: #155724; padding: 12px; border-radius: 5px; margin-bottom: 20px; border: 1px solid #c3e6cb;">
                                    <?= $success ?>
                                </div>
                            <?php endif; ?>

                            <form action="" method="POST">
                                <div style="margin-bottom: 25px;">
                                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Email
                                        Address</label>
                                    <input type="email" name="email" placeholder="Enter your email"
                                        value="<?= htmlspecialchars($email) ?>" required
                                        style="width: 100%; padding: 12px; border: 2px solid #e1e5e9; border-radius: 5px;">
                                </div>

                                <button type="submit"
                                    style="width: 100%; padding: 14px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none; border-radius: 5px; font-size: 16px; font-weight: 600; cursor: pointer; margin-bottom: 20px;">
                                    Send Reset Link
                                </button>

                                <p style="text-align: center;">
                                    <a href="login.php" style="color: #667eea;">Back to Login</a>
                                </p>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- FORGOT PASSWORD SECTION END -->

    </main>
    <!-- Body main wrapper end -->

    <!-- Footer area start -->
    <?php include('footer.php') ?>
</body>

</html>