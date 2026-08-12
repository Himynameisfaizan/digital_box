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
    <title>Order Confirmed | Adapt India</title>
    <meta name="description" content="Your order has been placed successfully">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php include('link.php'); ?>
    <style>
        .confirmation-container {
            padding: 60px 0;
            min-height: 60vh;
        }
        .confirmation-card {
            background: #fff;
            border-radius: 16px;
            padding: 50px 30px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.08);
        }
        .success-icon {
            width: 80px;
            height: 80px;
            background: #22c55e;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
            font-size: 2.5rem;
            color: white;
        }
        .order-number {
            font-size: 1.1rem;
            color: #666;
        }
        .order-number span {
            color: #e76f51;
            font-weight: 700;
        }
        .order-details {
            margin-top: 30px;
            text-align: left;
        }
        .detail-section {
            margin-bottom: 25px;
        }
        .detail-section h5 {
            font-weight: 700;
            margin-bottom: 12px;
            padding-bottom: 8px;
            border-bottom: 2px solid #f0f0f0;
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 6px 0;
            font-size: 0.95rem;
        }
        .order-items {
            margin-top: 20px;
        }
        .order-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px 0;
            border-bottom: 1px solid #f0f0f0;
            flex-wrap: wrap;
        }
        .order-item img {
            width: 60px;
            height: 60px;
            object-fit: contain;
            border-radius: 8px;
            background: #f8f9fa;
        }
        .order-item-info {
            flex: 1;
            min-width: 200px;
        }
        .order-item-actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            margin-top: 5px;
        }
        .download-btn {
            font-size: 0.8rem;
            padding: 6px 12px;
            border-radius: 6px;
            text-decoration: none;
            color: white;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-weight: 600;
        }
        .download-png {
            background: #e76f51;
        }
        .download-cdr {
            background: #3b82f6;
        }
        .total-row {
            font-size: 1.2rem;
            font-weight: 700;
            color: #e76f51;
            margin-top: 15px;
            padding-top: 15px;
            border-top: 2px solid #eee;
        }
        .btn-group {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 30px;
            flex-wrap: wrap;
        }
        .btn-home {
            background: linear-gradient(135deg, #e76f51, #f4a261);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 8px;
            font-weight: 600;
            text-decoration: none;
        }
        .btn-shop {
            background: white;
            color: #e76f51;
            border: 2px solid #e76f51;
            padding: 12px 30px;
            border-radius: 8px;
            font-weight: 600;
            text-decoration: none;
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
                        <h2 class="breadcrumb__title">Order Confirmed</h2>
                        <div class="breadcrumb__menu">
                            <nav>
                                <ul>
                                    <li><span><a href="index.php">Home</a></span></li>
                                    <li><span><a href="cart.php">Cart</a></span></li>
                                    <li><span>Order Confirmed</span></li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="confirmation-container">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div id="confirmationContent">
                        <div class="text-center py-5">
                            <div class="spinner-border text-primary" role="status"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include('footer.php'); ?>

<script>
    function getOrder() {
        return JSON.parse(sessionStorage.getItem('lastOrder')) || null;
    }

    function triggerDownload(dataUrl, filename) {
        const link = document.createElement('a');
        link.href = dataUrl;
        link.download = filename;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    }

    function downloadPNG(item) {
        if (item.image && item.image.startsWith('data:image')) {
            triggerDownload(item.image, `mirror-${item.productName.replace(/\s+/g, '-')}.png`);
        } else {
            alert('No image available for download.');
        }
    }

    function downloadCDR(item) {
        // Since we can't generate a real CDR file, we create an SVG file with the image embedded
        if (!item.image || !item.image.startsWith('data:image')) {
            alert('No image to generate CDR file.');
            return;
        }
        // Create a simple SVG that embeds the PNG image
        const svgContent = `<?xml version="1.0" encoding="UTF-8"?>
<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="800" height="600" viewBox="0 0 800 600">
    <image width="800" height="600" xlink:href="${item.image}" />
</svg>`;
        const blob = new Blob([svgContent], { type: 'image/svg+xml' });
        const url = URL.createObjectURL(blob);
        triggerDownload(url, `mirror-${item.productName.replace(/\s+/g, '-')}.svg`);
        setTimeout(() => URL.revokeObjectURL(url), 100);
    }

    function renderConfirmation() {
        const order = getOrder();
        const container = document.getElementById('confirmationContent');

        if (!order) {
            container.innerHTML = `
                <div class="confirmation-card text-center">
                    <div class="success-icon" style="background:#f59e0b;">⚠️</div>
                    <h2>No Order Found</h2>
                    <p class="text-muted">It looks like you haven't placed an order yet.</p>
                    <a href="index.php" class="btn-home" style="display:inline-block;margin-top:20px;">Go to Homepage</a>
                </div>`;
            return;
        }

        const orderNumber = 'ADP' + Date.now().toString().slice(-8);
        const orderDate = new Date().toLocaleDateString('en-IN', {
            year: 'numeric', month: 'long', day: 'numeric'
        });

        let itemsHtml = order.items.map((item, idx) => `
            <div class="order-item">
                <img src="${item.image || 'assets/imgs/placeholder.jpg'}" 
                     onerror="this.src='assets/imgs/placeholder.jpg'">
                <div class="order-item-info">
                    <strong>${item.productName}</strong>
                    <div style="font-size:0.85rem;color:#666;">
                        Qty: ${item.quantity || 1} | Size: ${item.size || 'N/A'}
                        ${item.color ? ' | Color: <span style="display:inline-block;width:12px;height:12px;background:'+item.color+';border-radius:50%;vertical-align:middle;"></span>' : ''}
                    </div>
                    <div style="font-weight:600; margin-top: 4px;">₹ ${(item.price * (item.quantity || 1)).toLocaleString('en-IN', {minimumFractionDigits: 2})}</div>
                </div>
                <div class="order-item-actions">
                    <button class="download-btn download-png" onclick="downloadPNG(getOrder().items[${idx}])">
                        📥 Download PNG
                    </button>
                    <button class="download-btn download-cdr" onclick="downloadCDR(getOrder().items[${idx}])">
                        📐 Download CDR
                    </button>
                </div>
            </div>
        `).join('');

        container.innerHTML = `
            <div class="confirmation-card text-center">
                <div class="success-icon">✓</div>
                <h2>Thank You For Your Order!</h2>
                <p class="order-number">Order Number: <span>${orderNumber}</span></p>
                <p class="text-muted">Placed on ${orderDate}</p>
                <p>We've sent a confirmation email to <strong>${order.customer.email}</strong></p>

                <div class="order-details">
                    <div class="detail-section">
                        <h5>📦 Shipping Address</h5>
                        <p style="margin:0;">
                            ${order.customer.first_name} ${order.customer.last_name}<br>
                            ${order.customer.address}<br>
                            ${order.customer.city}, ${order.customer.state} - ${order.customer.pincode}<br>
                            📞 ${order.customer.phone}
                        </p>
                    </div>

                    <div class="detail-section">
                        <h5>🛒 Order Items</h5>
                        <div class="order-items">
                            ${itemsHtml}
                        </div>
                        <div class="detail-row">
                            <span>Subtotal</span>
                            <span>₹ ${order.subtotal.toLocaleString('en-IN', {minimumFractionDigits: 2})}</span>
                        </div>
                        <div class="detail-row">
                            <span>Shipping</span>
                            <span>${order.shipping === 0 ? '<span style="color:#22c55e">Free</span>' : '₹ ' + order.shipping.toLocaleString('en-IN', {minimumFractionDigits: 2})}</span>
                        </div>
                        <div class="detail-row total-row">
                            <span>Total</span>
                            <span>₹ ${order.total.toLocaleString('en-IN', {minimumFractionDigits: 2})}</span>
                        </div>
                    </div>
                </div>

                <div class="btn-group">
                    <a href="index.php" class="btn-home">🏠 Back to Home</a>
                    <a href="shop.php" class="btn-shop">🛍️ Continue Shopping</a>
                </div>
            </div>`;

        // Clear order from session after displaying (optional, uncomment if desired)
        // sessionStorage.removeItem('lastOrder');
    }

    document.addEventListener('DOMContentLoaded', renderConfirmation);
</script>

</body>
</html>