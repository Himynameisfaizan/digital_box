<?php
session_start();
include_once "config/connect.php";
include_once "util/function.php";
$contact = contact_us();
?>
<!doctype html>
<html class="no-js" lang="zxx">
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Shopping Cart | Adapt India</title>
    <meta name="description" content="Your shopping cart">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php include('link.php'); ?>
    <style>
        .cart-container {
            padding: 40px 0;
            min-height: 60vh;
        }
        .cart-item {
            background: #fff;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            display: flex;
            gap: 20px;
            align-items: center;
            flex-wrap: wrap;
        }
        .cart-item-image {
            width: 120px;
            height: 120px;
            object-fit: contain;
            border-radius: 8px;
            background: #f8f9fa;
        }
        .cart-item-details {
            flex: 2;
            min-width: 200px;
        }
        .cart-item-title {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 5px;
        }
        .cart-item-meta {
            font-size: 0.9rem;
            color: #666;
            margin-bottom: 5px;
        }
        .cart-item-price {
            font-size: 1.3rem;
            font-weight: 700;
            color: #e76f51;
        }
        .cart-item-actions {
            display: flex;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
        }
        .quantity-control {
            display: flex;
            align-items: center;
            gap: 5px;
        }
        .qty-btn {
            width: 32px;
            height: 32px;
            border-radius: 6px;
            border: 1px solid #ddd;
            background: #f1f5f9;
            cursor: pointer;
            font-size: 1rem;
        }
        .qty-input {
            width: 50px;
            height: 32px;
            text-align: center;
            border: 1px solid #ddd;
            border-radius: 6px;
        }
        .remove-btn {
            background: none;
            border: none;
            color: #ef4444;
            cursor: pointer;
            font-weight: 600;
        }
        .cart-summary {
            background: #fff;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }
        .cart-summary h3 {
            margin-bottom: 20px;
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
        .checkout-btn {
            width: 100%;
            background: linear-gradient(135deg, #e76f51, #f4a261);
            color: white;
            border: none;
            padding: 14px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            margin-top: 20px;
        }
        .empty-cart {
            text-align: center;
            padding: 80px 20px;
        }
        .empty-cart h2 {
            font-size: 2rem;
            margin-bottom: 15px;
        }
        .continue-shopping {
            display: inline-block;
            background: #e76f51;
            color: white;
            padding: 12px 25px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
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
                        <h2 class="breadcrumb__title">Shopping Cart</h2>
                        <div class="breadcrumb__menu">
                            <nav>
                                <ul>
                                    <li><span><a href="index.php">Home</a></span></li>
                                    <li><span>Cart</span></li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="cart-container">
        <div class="container">
            <div id="cartContent">
                <!-- Cart items will be rendered here by JavaScript -->
                <div class="text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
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

    function saveCart(cart) {
        sessionStorage.setItem('myCart', JSON.stringify(cart));
    }

    function updateCartCount() {
        const cart = getCart();
        document.querySelectorAll('.cart-count').forEach(el => {
            el.textContent = cart.length;
        });
    }

    function renderCart() {
        const cart = getCart();
        const container = document.getElementById('cartContent');
        
        if (cart.length === 0) {
            container.innerHTML = `
                <div class="empty-cart">
                    <h2>Your cart is empty</h2>
                    <p>Looks like you haven't added any products to your cart yet.</p>
                    <a href="index.php" class="continue-shopping">Continue Shopping</a>
                </div>`;
            updateCartCount();
            return;
        }

        let subtotal = 0;
        let itemsHtml = cart.map((item, index) => {
            const itemTotal = item.price * (item.quantity || 1);
            subtotal += itemTotal;
            return `
                <div class="cart-item" data-index="${index}">
                    <img src="${item.image || 'assets/imgs/placeholder.jpg'}" 
                         alt="${item.productName}" 
                         class="cart-item-image"
                         onerror="this.src='assets/imgs/placeholder.jpg'">
                    <div class="cart-item-details">
                        <div class="cart-item-title">${item.productName}</div>
                        <div class="cart-item-meta">
                            ${item.size ? '<span>Size: ' + item.size + '</span>' : ''}
                            ${item.color ? '<span class="ms-2">Color: <span style="display:inline-block;width:16px;height:16px;background:'+item.color+';border-radius:50%;vertical-align:middle;"></span></span>' : ''}
                            ${item.threshold ? '<span class="ms-2">Threshold: ' + item.threshold + '</span>' : ''}
                        </div>
                        <div class="cart-item-price">₹ ${itemTotal.toLocaleString('en-IN', {minimumFractionDigits: 2})}</div>
                    </div>
                    <div class="cart-item-actions">
                        <div class="quantity-control">
                            <button class="qty-btn" onclick="updateQuantity(${index}, -1)">−</button>
                            <input type="number" class="qty-input" value="${item.quantity || 1}" 
                                   min="1" onchange="setQuantity(${index}, this.value)">
                            <button class="qty-btn" onclick="updateQuantity(${index}, 1)">+</button>
                        </div>
                        <button class="remove-btn" onclick="removeItem(${index})">
                            <i class="fas fa-trash-alt"></i> Remove
                        </button>
                    </div>
                </div>`;
        }).join('');

        const shipping = subtotal > 999 ? 0 : 99;
        const total = subtotal + shipping;

        const summaryHtml = `
            <div class="col-lg-5 ms-auto">
                <div class="cart-summary">
                    <h3>Order Summary</h3>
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
                    <button class="checkout-btn" onclick="proceedToCheckout()">
                        Proceed to Checkout
                    </button>
                </div>
            </div>`;

        container.innerHTML = `
            <div class="row">
                <div class="col-lg-7">
                    ${itemsHtml}
                </div>
                ${summaryHtml}
            </div>`;

        updateCartCount();
    }

    function updateQuantity(index, delta) {
        let cart = getCart();
        if (index >= 0 && index < cart.length) {
            let newQty = (cart[index].quantity || 1) + delta;
            if (newQty < 1) newQty = 1;
            cart[index].quantity = newQty;
            saveCart(cart);
            renderCart();
        }
    }

    function setQuantity(index, value) {
        let cart = getCart();
        const qty = parseInt(value);
        if (index >= 0 && index < cart.length && qty > 0) {
            cart[index].quantity = qty;
            saveCart(cart);
            renderCart();
        }
    }

    function removeItem(index) {
        let cart = getCart();
        if (index >= 0 && index < cart.length) {
            cart.splice(index, 1);
            saveCart(cart);
            renderCart();
        }
    }

    // function proceedToCheckout() {
    //     // For now, redirect to a checkout page or show alert
    //     // If you have a checkout page, uncomment below:
    //     // window.location.href = 'checkout.php';
    //     alert('Proceeding to checkout. Total: ₹' + calculateTotal());
    // }
    
    function proceedToCheckout() {
    window.location.href = 'checkout.php';
}

    function calculateTotal() {
        const cart = getCart();
        let total = cart.reduce((sum, item) => sum + (item.price * (item.quantity || 1)), 0);
        total += total > 999 ? 0 : 99; // shipping
        return total.toLocaleString('en-IN', {minimumFractionDigits: 2});
    }

    // Initial render
    document.addEventListener('DOMContentLoaded', renderCart);
</script>

</body>
</html>