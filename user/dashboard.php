<?php
session_start();
include_once __DIR__ . "/../config/connect.php";
include_once __DIR__ . "/../util/function.php";

$contact = contact_us();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Get user data from database
$user_id = $_SESSION['user_id'];
$query = "SELECT * FROM users WHERE id = '$user_id' LIMIT 1";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);

// If user not found in database, destroy session
if (!$user) {
    session_destroy();
    header("Location: login.php");
    exit();
}

// Handle profile update
$profile_message = '';
$profile_error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_profile'])) {
    $name = mysqli_real_escape_string($conn, trim($_POST['name']));
    $last_name = mysqli_real_escape_string($conn, trim($_POST['last_name']));
    $mobile = mysqli_real_escape_string($conn, trim($_POST['mobile']));
    $address = mysqli_real_escape_string($conn, trim($_POST['address']));
    $city = mysqli_real_escape_string($conn, trim($_POST['city']));
    $state = mysqli_real_escape_string($conn, trim($_POST['state']));
    $zip_code = mysqli_real_escape_string($conn, trim($_POST['zip_code']));

    $errors = [];

    // Validation
    if (empty($name)) {
        $errors[] = "First name is required";
    }

    if (empty($mobile)) {
        $errors[] = "Mobile number is required";
    } elseif (!preg_match('/^[0-9]{10,15}$/', $mobile)) {
        $errors[] = "Please enter a valid phone number";
    }

    // Check if mobile already exists for another user
    $check_mobile = "SELECT id FROM users WHERE mobile = '$mobile' AND id != '$user_id' LIMIT 1";
    $mobile_result = mysqli_query($conn, $check_mobile);
    if (mysqli_num_rows($mobile_result) > 0) {
        $errors[] = "This phone number is already registered with another account";
    }

    // Handle password change
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (!empty($new_password)) {
        if (strlen($new_password) < 8) {
            $errors[] = "New password must be at least 8 characters";
        } elseif ($new_password !== $confirm_password) {
            $errors[] = "New passwords do not match";
        }
    }

    // Handle profile picture upload
    $profile_pic = $user['profile_pic'];
    if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['profile_pic']['name'];
        $filesize = $_FILES['profile_pic']['size'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        if (!in_array($ext, $allowed)) {
            $errors[] = "Only JPG, JPEG, PNG & GIF files are allowed";
        } elseif ($filesize > 2 * 1024 * 1024) { // 2MB max
            $errors[] = "File size must be less than 2MB";
        } else {
            // Generate unique filename
            $new_filename = "user_" . $user_id . "_" . time() . "." . $ext;
            $upload_path = __DIR__ . "/../uploads/profile/" . $new_filename;

            // Create directory if not exists
            if (!is_dir(__DIR__ . "/../uploads/profile/")) {
                mkdir(__DIR__ . "/../uploads/profile/", 0777, true);
            }

            if (move_uploaded_file($_FILES['profile_pic']['tmp_name'], $upload_path)) {
                // Delete old profile pic if exists
                if (!empty($user['profile_pic']) && file_exists(__DIR__ . "/../uploads/profile/" . $user['profile_pic'])) {
                    unlink(__DIR__ . "/../uploads/profile/" . $user['profile_pic']);
                }
                $profile_pic = $new_filename;
            } else {
                $errors[] = "Failed to upload profile picture";
            }
        }
    }

    if (empty($errors)) {
        // Build update query
        $update_query = "UPDATE users SET 
            name = '$name',
            last_name = '$last_name',
            mobile = '$mobile',
            address = '$address',
            city = '$city',
            state = '$state',
            zip_code = '$zip_code',
            profile_pic = '$profile_pic'
            WHERE id = '$user_id'";

        if (!empty($new_password)) {
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $update_query = "UPDATE users SET 
                name = '$name',
                last_name = '$last_name',
                mobile = '$mobile',
                password = '$hashed_password',
                address = '$address',
                city = '$city',
                state = '$state',
                zip_code = '$zip_code',
                profile_pic = '$profile_pic'
                WHERE id = '$user_id'";
        }

        if (mysqli_query($conn, $update_query)) {
            $profile_message = "Profile updated successfully!";
            // Refresh user data
            $result = mysqli_query($conn, $query);
            $user = mysqli_fetch_assoc($result);

            // Update session
            $_SESSION['user_name'] = $user['name'] . ' ' . $user['last_name'];
            $_SESSION['user_profile'] = $user['profile_pic'];
        } else {
            $profile_error = "Failed to update profile: " . mysqli_error($conn);
        }
    } else {
        $profile_error = implode("<br>", $errors);
    }
}

// Handle logout
if (isset($_GET['logout'])) {
    // Clear remember me token
    if (!empty($user['remember_token'])) {
        $update_query = "UPDATE users SET remember_token = NULL WHERE id = '$user_id'";
        mysqli_query($conn, $update_query);
    }

    // Clear cookie
    setcookie('remember_token', '', time() - 3600, '/');

    // Destroy session
    session_destroy();
    header("Location: login.php");
    exit();
}

// Get wishlist items (you'll need to create these tables)
// For now, using sample data
$wishlist_items = [];
$cart_items = [];
$orders = [];

// You can create these tables later:
// CREATE TABLE wishlist (id INT AUTO_INCREMENT, user_id INT, product_id INT, added_at DATETIME)
// CREATE TABLE cart (id INT AUTO_INCREMENT, user_id INT, product_id INT, quantity INT, added_at DATETIME)
// CREATE TABLE orders (id INT AUTO_INCREMENT, user_id INT, order_number VARCHAR(50), total DECIMAL(10,2), status VARCHAR(50), created_at DATETIME)

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | <?= htmlspecialchars($contact['company_name']) ?></title>
    <!-- Bootstrap 5 + Font Awesome + Google Font for modern look -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz@14..32&display=swap" rel="stylesheet">
    <?php include('../link.php') ?>
    <style>
        * {
            font-family: 'Inter', sans-serif;
        }


        .content-panel {
            background: white;
            border-radius: 24px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            min-height: 500px;
        }

        .section-title {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f0f0f0;
        }

        .section-title i {
            font-size: 28px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .profile-pic-wrapper {
            display: flex;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .profile-pic-img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 40px;
            position: relative;
            overflow: hidden;
        }

        .profile-pic-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .profile-pic-img .camera-icon {
            position: absolute;
            bottom: 0;
            right: 0;
            background: rgba(0, 0, 0, 0.5);
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            cursor: pointer;
        }

        .wishlist-grid,
        .cart-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }

        .product-card {
            background: #f8fafc;
            border-radius: 16px;
            padding: 20px;
            text-align: center;
            transition: all 0.3s ease;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .product-icon {
            font-size: 48px;
            color: #667eea;
            margin-bottom: 15px;
        }

        .product-title {
            font-weight: 600;
            margin-bottom: 5px;
            color: #333;
        }

        .product-price {
            color: #667eea;
            font-weight: 700;
            font-size: 18px;
            margin-bottom: 15px;
        }

        .btn-small {
            padding: 8px 16px;
            font-size: 14px;
            border-radius: 12px;
        }

        .order-item {
            display: grid;
            grid-template-columns: 1.5fr 1fr 0.8fr 1fr;
            align-items: center;
            padding: 15px;
            background: #f8fafc;
            border-radius: 16px;
            margin-bottom: 10px;
            transition: all 0.3s ease;
        }

        .order-item:hover {
            background: #e9ecef;
        }

        .badge-order {
            background: #667eea;
            color: white;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
        }

        .logout-message {
            text-align: center;
            padding: 50px 20px;
        }

        .alert {
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 20px;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-danger {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .form-control,
        .form-select {
            border-radius: 14px;
            padding: 12px 16px;
            border: 2px solid #e1e5e9;
        }

        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 14px;
            padding: 12px 30px;
            font-weight: 600;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }

        @media (max-width: 768px) {
            .order-item {
                grid-template-columns: 1fr;
                gap: 10px;
                text-align: center;
            }

            .wishlist-grid,
            .cart-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <!-- preloader start -->
    <?php include('../header.php') ?>

    <!-- Breadcrumb area start  -->
    <div class="breadcrumb__area theme-bg-1 p-relative z-index-11 pt-95 pb-95">
        <div class="breadcrumb__thumb" data-background="assets/imgs/banner/page-bg.png"></div>
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xxl-12">
                    <div class="breadcrumb__wrapper text-center">
                        <h2 class="breadcrumb__title">Dashboard</h2>
                        <div class="breadcrumb__menu">
                            <nav>
                                <ul>
                                    <li><span><a href="<?= htmlspecialchars($site) ?>">Home</a></span></li>
                                    <li><span>Dashboard</span></li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Breadcrumb area end  -->

    <!-- Header area end -->
    <div class="container dashboard-section py-5">
        <div class="row g-4">
            <!-- LEFT COLUMN: navigation -->
            <div class="col-md-4">
                <div class="nav-panel">
                    <div class="d-flex align-items-center mb-4">
                        <div class="profile-pic-img me-3" style="width: 60px; height: 60px; font-size: 24px;">
                            <?php if (!empty($user['profile_pic'])): ?>
                                <img src="../uploads/profile/<?= htmlspecialchars($user['profile_pic']) ?>" alt="Profile">
                            <?php else: ?>
                                <i class="fas fa-user-circle"></i>
                            <?php endif; ?>
                        </div>
                        <div>
                            <h5 class="mb-1"><?= htmlspecialchars($user['name'] . ' ' . $user['last_name']) ?></h5>
                            <small class="text-muted"><i
                                    class="fas fa-envelope me-1"></i><?= htmlspecialchars($user['email']) ?></small>
                        </div>
                    </div>

                    <h6 class="mb-3" style="color: #0d2c41;"><i class="fas fa-bolt me-2"
                            style="color: #3a6d8c;"></i>Menu</h6>
                    <button class="nav-btn active" id="btnProfile"><i class="fas fa-user-circle"></i> Profile</button>
                    <button class="nav-btn" id="btnWishlist"><i class="fas fa-heart"></i> Wishlist</button>
                    <button class="nav-btn" id="btnCart"><i class="fas fa-shopping-cart"></i> Cart</button>
                    <button class="nav-btn" id="btnOrders"><i class="fas fa-history"></i> Order History</button>
                    <a href="?logout=1" class="nav-btn" id="btnLogout"><i class="fas fa-sign-out-alt"></i> Logout</a>

                    <br>
                    <!-- extra modern touch -->
                    <div class="mt-4 pt-2 small text-secondary badge badge-success">
                        <i class="fas fa-shield-check me-1 text-success fs-2"></i> secure dashboard
                    </div>
                </div>
            </div>

            <!-- RIGHT COLUMN: dynamic content -->
            <div class="col-md-8">
                <div class="content-panel" id="dynamicContent">
                    <!-- profile form - default active -->
                    <div id="profileSection">
                        <div class="section-title">
                            <i class="fas fa-id-card"></i>
                            <h2 class="mb-0">Edit Profile</h2>
                        </div>

                        <?php if (!empty($profile_message)): ?>
                            <div class="alert alert-success"><?= $profile_message ?></div>
                        <?php endif; ?>

                        <?php if (!empty($profile_error)): ?>
                            <div class="alert alert-danger"><?= $profile_error ?></div>
                        <?php endif; ?>

                        <form method="POST" enctype="multipart/form-data">
                            <input type="hidden" name="update_profile" value="1">

                            <div class="profile-pic-wrapper mb-4">
                                <div class="profile-pic-img">
                                    <?php if (!empty($user['profile_pic'])): ?>
                                        <img src="../uploads/profile/<?= htmlspecialchars($user['profile_pic']) ?>"
                                            alt="Profile" id="profilePreview">
                                    <?php else: ?>
                                        <i class="fas fa-user-circle" id="profilePreview"></i>
                                    <?php endif; ?>
                                    <label class="camera-icon" for="profile_pic">
                                        <i class="fas fa-camera"></i>
                                    </label>
                                </div>
                                <div>
                                    <input type="file" name="profile_pic" id="profile_pic" accept="image/*"
                                        style="display: none;">
                                    <button class="btn btn-outline-primary btn-sm" type="button"
                                        onclick="document.getElementById('profile_pic').click();">
                                        <i class="fas fa-upload"></i> change photo
                                    </button>
                                    <p class="text-muted small mt-2 mb-0">PNG or JPG, max 2MB</p>
                                </div>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="fw-semibold mb-1">First Name *</label>
                                    <input type="text" class="form-control" name="name"
                                        value="<?= htmlspecialchars($user['name']) ?>" placeholder="Your first name"
                                        required>
                                </div>
                                <div class="col-md-6">
                                    <label class="fw-semibold mb-1">Last Name</label>
                                    <input type="text" class="form-control" name="last_name"
                                        value="<?= htmlspecialchars($user['last_name'] ?? '') ?>"
                                        placeholder="Your last name">
                                </div>
                                <div class="col-md-6">
                                    <label class="fw-semibold mb-1">Mobile Number *</label>
                                    <input type="tel" class="form-control" name="mobile"
                                        value="<?= htmlspecialchars($user['mobile']) ?>"
                                        placeholder="Enter mobile number" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="fw-semibold mb-1">Email Address</label>
                                    <input type="email" class="form-control"
                                        value="<?= htmlspecialchars($user['email']) ?>" readonly disabled>
                                    <small class="text-muted">Email cannot be changed</small>
                                </div>
                                <div class="col-12">
                                    <label class="fw-semibold mb-1">Address</label>
                                    <textarea class="form-control" name="address" rows="2"
                                        placeholder="Enter your address"><?= htmlspecialchars($user['address'] ?? '') ?></textarea>
                                </div>
                                <div class="col-md-4">
                                    <label class="fw-semibold mb-1">City</label>
                                    <input type="text" class="form-control" name="city"
                                        value="<?= htmlspecialchars($user['city'] ?? '') ?>" placeholder="City">
                                </div>
                                <div class="col-md-4">
                                    <label class="fw-semibold mb-1">State</label>
                                    <input type="text" class="form-control" name="state"
                                        value="<?= htmlspecialchars($user['state'] ?? '') ?>" placeholder="State">
                                </div>
                                <div class="col-md-4">
                                    <label class="fw-semibold mb-1">ZIP Code</label>
                                    <input type="text" class="form-control" name="zip_code"
                                        value="<?= htmlspecialchars($user['zip_code'] ?? '') ?>" placeholder="ZIP code">
                                </div>

                                <div class="col-12 mt-3">
                                    <hr>
                                    <h6><i class="fas fa-lock me-2"></i>Change Password (optional)</h6>
                                </div>

                                <div class="col-md-6">
                                    <label class="fw-semibold mb-1">New Password</label>
                                    <input type="password" class="form-control" name="new_password"
                                        placeholder="Enter new password">
                                </div>
                                <div class="col-md-6">
                                    <label class="fw-semibold mb-1">Confirm Password</label>
                                    <input type="password" class="form-control" name="confirm_password"
                                        placeholder="Confirm new password">
                                </div>

                                <div class="col-12 mt-4">
                                    <button type="submit" class="btn btn-primary px-5">
                                        <i class="fas fa-save me-2"></i>Save Changes
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <!-- wishlist section (dynamic) -->
                    <div id="wishlistSection" style="display: none;">
                        <div class="section-title">
                            <i class="fas fa-heart"></i>
                            <h2 class="mb-0">My Wishlist (<?= count($wishlist_items) ?> items)</h2>
                        </div>

                        <?php if (empty($wishlist_items)): ?>
                            <div class="text-center py-5">
                                <i class="fas fa-heart-broken fa-4x mb-3" style="color: #ccc;"></i>
                                <h5>Your wishlist is empty</h5>
                                <p class="text-muted">Start adding items to your wishlist</p>
                                <a href="shop.php" class="btn btn-primary">Browse Products</a>
                            </div>
                        <?php else: ?>
                            <div class="wishlist-grid">
                                <?php foreach ($wishlist_items as $item): ?>
                                    <div class="product-card">
                                        <i class="fas <?= $item['icon'] ?? 'fa-box' ?> product-icon"></i>
                                        <div class="product-title"><?= htmlspecialchars($item['title']) ?></div>
                                        <div class="product-price">₹<?= number_format($item['price']) ?></div>
                                        <button class="btn btn-outline-primary btn-small move-to-cart"
                                            data-id="<?= $item['id'] ?>">
                                            <i class="fas fa-shopping-cart me-1"></i>move to cart
                                        </button>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- cart section -->
                    <div id="cartSection" style="display: none;">
                        <div class="section-title">
                            <i class="fas fa-shopping-cart"></i>
                            <h2 class="mb-0">Shopping Cart (<?= count($cart_items) ?> items)</h2>
                        </div>

                        <?php if (empty($cart_items)): ?>
                            <div class="text-center py-5">
                                <i class="fas fa-shopping-cart fa-4x mb-3" style="color: #ccc;"></i>
                                <h5>Your cart is empty</h5>
                                <p class="text-muted">Add items to your cart to continue shopping</p>
                                <a href="shop.php" class="btn btn-primary">Start Shopping</a>
                            </div>
                        <?php else: ?>
                            <div class="cart-grid">
                                <?php foreach ($cart_items as $item): ?>
                                    <div class="product-card">
                                        <i class="fas <?= $item['icon'] ?? 'fa-box' ?> product-icon"></i>
                                        <div class="product-title"><?= htmlspecialchars($item['title']) ?></div>
                                        <div class="product-price">₹<?= number_format($item['price']) ?></div>
                                        <button class="btn btn-outline-danger btn-small remove-from-cart"
                                            data-id="<?= $item['id'] ?>">
                                            <i class="fas fa-trash-alt"></i> remove
                                        </button>
                                    </div>
                                <?php endforeach; ?>
                            </div>

                            <?php
                            $total = array_sum(array_column($cart_items, 'price'));
                            ?>
                            <div class="mt-4 d-flex justify-content-between align-items-center bg-light p-3 rounded-4">
                                <span class="fw-bold">Total: ₹<?= number_format($total) ?></span>
                                <button class="btn btn-primary checkout-btn"><i
                                        class="fas fa-credit-card me-2"></i>checkout</button>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- order history section -->
                    <div id="orderSection" style="display: none;">
                        <div class="section-title">
                            <i class="fas fa-history"></i>
                            <h2 class="mb-0">Order History</h2>
                        </div>

                        <?php if (empty($orders)): ?>
                            <div class="text-center py-5">
                                <i class="fas fa-box-open fa-4x mb-3" style="color: #ccc;"></i>
                                <h5>No orders yet</h5>
                                <p class="text-muted">Your orders will appear here once you make a purchase</p>
                                <a href="shop.php" class="btn btn-primary">Start Shopping</a>
                            </div>
                        <?php else: ?>
                            <?php foreach ($orders as $order): ?>
                                <div class="order-item">
                                    <div><i class="fas fa-box me-2"></i> #<?= htmlspecialchars($order['order_number']) ?></div>
                                    <div><?= date('d M Y', strtotime($order['created_at'])) ?></div>
                                    <span class="badge-order">₹<?= number_format($order['total']) ?></span>
                                    <span
                                        class="text-<?= $order['status'] == 'delivered' ? 'success' : ($order['status'] == 'shipped' ? 'warning' : 'info') ?>">
                                        <i
                                            class="fas fa-<?= $order['status'] == 'delivered' ? 'check-circle' : ($order['status'] == 'shipped' ? 'clock' : 'spinner') ?>"></i>
                                        <?= ucfirst($order['status']) ?>
                                    </span>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include('../footer.php') ?>

    <script>
        (function () {
            // Section switching
            const btnProfile = document.getElementById('btnProfile');
            const btnWishlist = document.getElementById('btnWishlist');
            const btnCart = document.getElementById('btnCart');
            const btnOrders = document.getElementById('btnOrders');
            const btnLogout = document.getElementById('btnLogout');

            const profileSec = document.getElementById('profileSection');
            const wishlistSec = document.getElementById('wishlistSection');
            const cartSec = document.getElementById('cartSection');
            const orderSec = document.getElementById('orderSection');

            const navButtons = [btnProfile, btnWishlist, btnCart, btnOrders, btnLogout];

            function hideAllSections() {
                if (profileSec) profileSec.style.display = 'none';
                if (wishlistSec) wishlistSec.style.display = 'none';
                if (cartSec) cartSec.style.display = 'none';
                if (orderSec) orderSec.style.display = 'none';
            }

            function removeActiveClass() {
                navButtons.forEach(btn => {
                    if (btn) btn.classList.remove('active');
                });
            }

            function showProfile() {
                hideAllSections();
                if (profileSec) profileSec.style.display = 'block';
                removeActiveClass();
                if (btnProfile) btnProfile.classList.add('active');
            }

            function showWishlist() {
                hideAllSections();
                if (wishlistSec) wishlistSec.style.display = 'block';
                removeActiveClass();
                if (btnWishlist) btnWishlist.classList.add('active');
            }

            function showCart() {
                hideAllSections();
                if (cartSec) cartSec.style.display = 'block';
                removeActiveClass();
                if (btnCart) btnCart.classList.add('active');
            }

            function showOrders() {
                hideAllSections();
                if (orderSec) orderSec.style.display = 'block';
                removeActiveClass();
                if (btnOrders) btnOrders.classList.add('active');
            }

            // Attach click listeners
            if (btnProfile) btnProfile.addEventListener('click', showProfile);
            if (btnWishlist) btnWishlist.addEventListener('click', showWishlist);
            if (btnCart) btnCart.addEventListener('click', showCart);
            if (btnOrders) btnOrders.addEventListener('click', showOrders);

            // Profile picture preview
            document.getElementById('profile_pic')?.addEventListener('change', function (e) {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        const preview = document.getElementById('profilePreview');
                        if (preview.tagName === 'IMG') {
                            preview.src = e.target.result;
                        } else {
                            // Replace icon with image
                            const img = document.createElement('img');
                            img.src = e.target.result;
                            img.id = 'profilePreview';
                            img.style.width = '100%';
                            img.style.height = '100%';
                            img.style.objectFit = 'cover';
                            preview.parentNode.replaceChild(img, preview);
                        }
                    }
                    reader.readAsDataURL(file);
                }
            });

            // Demo actions for wishlist/cart buttons
            document.querySelectorAll('.move-to-cart').forEach(btn => {
                btn.addEventListener('click', function (e) {
                    e.preventDefault();
                    alert('Item moved to cart (demo)');
                });
            });

            document.querySelectorAll('.remove-from-cart').forEach(btn => {
                btn.addEventListener('click', function (e) {
                    e.preventDefault();
                    alert('Item removed from cart (demo)');
                });
            });

            document.querySelector('.checkout-btn')?.addEventListener('click', function (e) {
                e.preventDefault();
                alert('Proceeding to checkout (demo)');
            });
        })();
    </script>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>