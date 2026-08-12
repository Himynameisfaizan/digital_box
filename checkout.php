<?php
session_start();
include_once "config/connect.php";
include_once "util/function.php";
$contact = contact_us();

// Redirect if cart is empty (we'll check via JS too, but also add a basic PHP check optionally)
// Since cart is in sessionStorage, we can't access directly from PHP. We'll rely on JS redirect.
?>
<!doctype html>
<html class="no-js" lang="zxx">
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Checkout | Adapt India</title>
    <meta name="description" content="Complete your order">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php include('link.php'); ?>
    <style>
        .checkout-container {
            padding: 40px 0;
        }
        .checkout-form {
            background: #fff;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }
        .checkout-form h4 {
            margin-bottom: 20px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            font-weight: 600;
            margin-bottom: 5px;
        }
        .form-control {
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 12px;
        }
        .order-summary {
            background: #fff;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }
        .order-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px 0;
            border-bottom: 1px solid #eee;
        }
        .order-item-image {
            width: 70px;
            height: 70px;
            object-fit: contain;
            border-radius: 8px;
            background: #f8f9fa;
        }
        .order-item-details {
            flex: 1;
        }
        .order-item-title {
            font-weight: 600;
        }
        .order-item-price {
            font-weight: 700;
            color: #e76f51;
        }
        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }
        .summary-total {
            font-size: 1.3rem;
            font-weight: 700;
            color: #e76f51;
        }
        .place-order-btn {
            background: linear-gradient(135deg, #e76f51, #f4a261);
            color: #fff;
            border: none;
            padding: 14px;
            border-radius: 10px;
            font-weight: 600;
            width: 100%;
            margin-top: 20px;
            cursor: pointer;
            transition: opacity 0.3s;
        }
        .place-order-btn:hover {
            opacity: 0.9;
        }
    </style>
</head>
<body>

<?php include('header.php'); ?>

<main>
    <!-- Breadcrumb -->
    <div class="breadcrumb__area theme-bg-1 p-relative z-index-11 pt-35 pb-35">
        <div class="breadcrumb__thumb" data-background="assets/imgs/banner/page-bg.png"></div>
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xxl-12">
                    <div class="breadcrumb__wrapper text-center">
                        <h2 class="breadcrumb__title">Checkout</h2>
                        <div class="breadcrumb__menu">
                            <nav>
                                <ul>
                                    <li><span><a href="index.php">Home</a></span></li>
                                    <li><span><a href="cart.php">Cart</a></span></li>
                                    <li><span>Checkout</span></li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="checkout-container">
        <div class="container">
            <div id="checkoutContent">
                <!-- Populated by JS -->
                <div class="text-center py-5">
                    <div class="spinner-border text-primary" role="status"></div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include('footer.php'); ?>

<script>
    function getCart() {
        return JSON.parse(sessionStorage.getItem('myCart')) || [];
    }

    function redirectIfEmpty() {
        if (getCart().length === 0) {
            window.location.href = 'cart.php';
        }
    }

    function renderCheckout() {
        const cart = getCart();
        if (cart.length === 0) {
            redirectIfEmpty();
            return;
        }

        let subtotal = 0;
        let orderItemsHtml = cart.map((item, idx) => {
            const itemTotal = item.price * (item.quantity || 1);
            subtotal += itemTotal;
            return `
                <div class="order-item">
                    <img src="${item.image || 'assets/imgs/placeholder.jpg'}" 
                         class="order-item-image"
                         onerror="this.src='assets/imgs/placeholder.jpg'">
                    <div class="order-item-details">
                        <div class="order-item-title">${item.productName}</div>
                        <small>Qty: ${item.quantity || 1} | Size: ${item.size || 'N/A'} | Color: <span style="display:inline-block;width:12px;height:12px;background:${item.color || '#ccc'};border-radius:50%;"></span></small>
                        <div class="order-item-price">₹ ${itemTotal.toLocaleString('en-IN', {minimumFractionDigits: 2})}</div>
                    </div>
                </div>`;
        }).join('');

        const shipping = subtotal > 999 ? 0 : 99;
        const total = subtotal + shipping;

        const summaryHtml = `
            <div class="order-summary">
                <h4>Your Order</h4>
                ${orderItemsHtml}
                <div class="summary-row">
                    <span>Subtotal</span>
                    <span>₹ ${subtotal.toLocaleString('en-IN', {minimumFractionDigits: 2})}</span>
                </div>
                <div class="summary-row">
                    <span>Shipping</span>
                    <span>${shipping === 0 ? '<span style="color:#22c55e">Free</span>' : '₹ ' + shipping.toLocaleString('en-IN', {minimumFractionDigits: 2})}</span>
                </div>
                <div class="summary-row summary-total">
                    <span>Total</span>
                    <span>₹ ${total.toLocaleString('en-IN', {minimumFractionDigits: 2})}</span>
                </div>
            </div>`;

        const formHtml = `
            <div class="checkout-form">
                <h4>Billing Details</h4>
                <form id="checkoutForm" onsubmit="placeOrder(event)">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>First Name *</label>
                                <input type="text" class="form-control" name="first_name" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Last Name *</label>
                                <input type="text" class="form-control" name="last_name" required>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Email Address *</label>
                        <input type="email" class="form-control" name="email" required>
                    </div>
                    <div class="form-group">
                        <label>Phone Number *</label>
                        <input type="tel" class="form-control" name="phone" required>
                    </div>
                    <div class="form-group">
                        <label>Address *</label>
                        <input type="text" class="form-control" name="address" placeholder="Street address" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>City *</label>
                                <input type="text" class="form-control" name="city" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>State *</label>
                                <input type="text" class="form-control" name="state" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Pincode *</label>
                                <input type="text" class="form-control" name="pincode" required>
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="place-order-btn">Place Order</button>
                </form>
            </div>`;

        document.getElementById('checkoutContent').innerHTML = `
            <div class="row">
                <div class="col-lg-7">
                    ${formHtml}
                </div>
                <div class="col-lg-5">
                    ${summaryHtml}
                </div>
            </div>`;
    }

    function placeOrder(event) {
        event.preventDefault();
        
        const cart = getCart();
        if (cart.length === 0) {
            alert('Cart is empty');
            return;
        }

        // Collect form data
        const form = document.getElementById('checkoutForm');
        const formData = new FormData(form);
        const orderData = {
            customer: {
                first_name: formData.get('first_name'),
                last_name: formData.get('last_name'),
                email: formData.get('email'),
                phone: formData.get('phone'),
                address: formData.get('address'),
                city: formData.get('city'),
                state: formData.get('state'),
                pincode: formData.get('pincode')
            },
            items: cart,
            subtotal: cart.reduce((sum, item) => sum + (item.price * (item.quantity || 1)), 0),
            shipping: cart.reduce((sum, item) => sum + (item.price * (item.quantity || 1)), 0) > 999 ? 0 : 99,
            total: 0
        };
        orderData.total = orderData.subtotal + orderData.shipping;

        // Here you would typically send this data to the server via AJAX
        // For now, store it in sessionStorage as 'order' and redirect to a confirmation page
        sessionStorage.setItem('lastOrder', JSON.stringify(orderData));
        
        // Clear cart
        sessionStorage.removeItem('myCart');
        
        // Redirect to thank you page
        window.location.href = 'order-confirmation.php';
    }

    // Initialize
    document.addEventListener('DOMContentLoaded', function() {
        redirectIfEmpty();
        renderCheckout();
    });
</script>

</body>
</html>