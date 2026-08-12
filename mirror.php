<!doctype html>
<html class="no-js" lang="zxx">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Mirror Color Changer - Product Details</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>

    <?php include('link.php') ?>
    <style>
        .mirror-preview {
            height: 70vh;
            min-height: 350px;
            max-height: 700px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            overflow: hidden;
            background-color: #f8f9fa;
            transition: background-color 0.3s ease;
        }

        .mirror-preview canvas {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
            border-radius: 12px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }

        input[type="color"] {
            width: 100%;
            height: 45px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            outline: none;
            padding: 0;
            margin-top: 5px;
            margin-bottom: 20px;
            background: none;
        }

        input[type="color"]::-webkit-color-swatch-wrapper {
            padding: 0;
        }

        input[type="color"]::-webkit-color-swatch {
            border: 2px solid #ccc;
            border-radius: 8px;
        }

        .color-wrapper {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 15px;
        }

        .color-wrapper input {
            width: 40px;
            height: 40px;
            margin: 0;
        }

        .toggle-btn {
            background-color: #333333;
            color: #ffffff;
            border: none;
            padding: 8px 12px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            transition: background 0.3s;
            width: 80px;
            text-align: center;
        }

        .toggle-btn:hover {
            background-color: #555555;
        }

        .toggle-btn.is-disabled {
            background-color: #007bff;
        }

        .toggle-btn.is-disabled:hover {
            background-color: #0056b3;
        }

        .colors-cont {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        .colors-cont label {
            font-weight: 600;
            display: block;
            margin-bottom: 5px;
        }

        .color-options {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 10px;
            margin-bottom: 20px;
        }

        .color-options span {
            display: inline-block;
            width: 45px;
            height: 45px;
            border-radius: 50%;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            border: 2px solid transparent;
        }

        .color-options span:hover {
            transform: scale(1.1);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }

        .color-options span.active {
            border-color: #2d3748;
            transform: scale(1.1);
        }

        .size-options {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 10px;
            margin-bottom: 20px;
        }

        .size-options button {
            background: #f0f0f0;
            border: 2px solid #ddd;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s;
            flex: 1;
            min-width: 80px;
        }

        .size-options button:hover {
            background: #e0e0e0;
            transform: translateY(-2px);
        }

        .size-options button.active {
            background: #ff5722;
            border-color: #ff5722;
            color: white;
        }

        .dimension-inputs {
            display: flex;
            gap: 15px;
            margin-top: 10px;
            margin-bottom: 20px;
        }

        .dimension-inputs input {
            flex: 1;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
        }

        .dimension-inputs label {
            font-size: 12px;
            color: #666;
            display: block;
            margin-bottom: 5px;
        }

        .threshold-control {
            margin-bottom: 20px;
        }

        .threshold-control label {
            display: flex;
            justify-content: space-between;
            font-weight: 600;
            margin-bottom: 8px;
        }

        input[type="range"] {
            width: 100%;
            height: 6px;
            border-radius: 6px;
            background: #e2e8f0;
            outline: none;
            cursor: pointer;
            appearance: none;
        }

        input[type="range"]::-webkit-slider-thumb {
            width: 18px;
            height: 18px;
            border-radius: 50%;
            background: #e76f51;
            cursor: pointer;
            appearance: none;
        }

        .add-to-cart {
            background-color: #ff5722;
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s;
            width: 100%;
            font-size: 16px;
        }

        .add-to-cart:hover {
            background-color: #e64a19;
            transform: translateY(-2px);
        }

        .price-box {
            font-size: 24px;
            font-weight: bold;
            color: #ff5722;
            margin: 20px 0;
            padding: 15px;
            background: #f0f0f0;
            border-radius: 8px;
            text-align: center;
        }

        .note-box {
            padding: 12px 16px;
            border-radius: 8px;
            background: #f0fdf4;
            color: #166534;
            font-size: 0.85rem;
            border-left: 4px solid #22c55e;
            margin-top: 15px;
        }
    </style>
</head>

<body>

    <?php include('header.php') ?>
    <main>

        <div class="breadcrumb__area theme-bg-1 p-relative z-index-11 pt-35 pb-35">
            <div class="breadcrumb__thumb" data-background="assets/imgs/banner/page-bg.png"></div>
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xxl-12">
                        <div class="breadcrumb__wrapper text-center">
                            <h2 class="breadcrumb__title">Mirror Color Changer</h2>
                            <div class="breadcrumb__menu">
                                <nav>
                                    <ul>
                                        <li><span><a href="index.html">Home</a></span></li>
                                        <li><span>Mirror Color Changer</span></li>
                                    </ul>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <section class="neon-product">
            <div class="mirror-preview" id="previewContainer">
                <canvas id="mirrorCanvas"></canvas>
            </div>

            <div class="neon-controls">
                <h2>Mirror Color Changer</h2>

                <div class="control-group">
                    <label>Upload Mirror Image</label>
                    <input type="file" id="imageUpload" accept="image/*" style="padding: 8px; border: 1px solid #ddd; border-radius: 6px; width: 100%;">
                </div>

                <div class="control-group">
                    <label>Select Size</label>
                    <div class="size-options" id="sizeOptions">
                        <button data-size="small" data-price="2999" data-dimensions="12x8">Small (12×8 inch)</button>
                        <button data-size="medium" data-price="4999" data-dimensions="18x12" class="active">Medium (18×12 inch)</button>
                        <button data-size="large" data-price="7999" data-dimensions="24x18">Large (24×18 inch)</button>
                        <button data-size="xl" data-price="12999" data-dimensions="36x24">Extra Large (36×24 inch)</button>
                    </div>
                </div>

                <div class="control-group">
                    <label>Custom Dimensions (inch)</label>
                    <div class="dimension-inputs">
                        <div style="flex:1">
                            <label>Width (inch)</label>
                            <input type="number" id="customWidth" placeholder="Width" min="6" max="60">
                        </div>
                        <div style="flex:1">
                            <label>Height (inch)</label>
                            <input type="number" id="customHeight" placeholder="Height" min="6" max="60">
                        </div>
                        <button id="applyCustomSize" style="background: #333; color: white; border: none; border-radius: 6px; padding: 0 15px; margin-top: 22px; cursor: pointer;">Apply</button>
                    </div>
                </div>

                <div class="control-group">
                    <label>Preset Colors</label>
                    <div class="color-options" id="presetColors">
                        <span style="background:#c9a24d;" data-color="#c9a24d"></span>
                        <span style="background:#000000;" data-color="#000000"></span>
                        <span style="background:#ffffff;" data-color="#ffffff"></span>
                        <span style="background:#e76f51;" data-color="#e76f51"></span>
                        <span style="background:#667eea;" data-color="#667eea"></span>
                        <span style="background:#ff0000;" data-color="#ff0000"></span>
                        <span style="background:#00aa00;" data-color="#00aa00"></span>
                        <span style="background:#ff69b4;" data-color="#ff69b4"></span>
                        <span style="background:#ffd700;" data-color="#ffd700"></span>
                        <span style="background:#8b4513;" data-color="#8b4513"></span>
                        <span style="background:#9b59b6;" data-color="#9b59b6"></span>
                        <span style="background:#1abc9c;" data-color="#1abc9c"></span>
                    </div>
                </div>

                <div class="colors-cont">
                    <div style="flex:1">
                        <label>Custom Color</label>
                        <div class="color-wrapper">
                            <input type="color" id="customColor" value="#c9a24d">
                            <button id="applyColorBtn" class="toggle-btn" style="width: auto; padding: 8px 15px;">Apply</button>
                        </div>
                    </div>
                </div>

                <div class="threshold-control">
                    <label>
                        Black Threshold
                        <span id="thresholdVal" class="fw-bold">80</span>
                    </label>
                    <input type="range" id="threshold" min="10" max="220" value="80">
                </div>

                <div class="note-box">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Tip:</strong> Lower threshold = only very dark pixels change. Higher threshold = more dark/gray shades change.
                </div>

                <div class="price-box">
                    Price: ₹<span id="price">4,999</span>
                </div>

                <button class="add-to-cart" id="addToCartBtn">Add to Cart</button>
                <button id="downloadBtn" class="add-to-cart" style="background-color: #28a745; margin-top: 10px;">Download PNG</button>
                <button id="resetBtn" class="add-to-cart" style="background-color: #6c757d; margin-top: 10px;">Reset</button>

            </div>
        </section>

        <div class="product__details-area section-space-medium">
            <div class="container">
                <div class="product__details-additional-info">
                    <div class="row">
                        <div class="col-xxl-3 col-xl-4 col-lg-4">
                            <div class="product__details-more-tab mr-15">
                                <nav>
                                    <div class="nav nav-tabs flex-column" id="productmoretab" role="tablist">
                                        <button class="nav-link active" id="nav-description-tab" data-bs-toggle="tab"
                                            data-bs-target="#nav-description" type="button" role="tab"
                                            aria-controls="nav-description" aria-selected="true">Description</button>
                                        <button class="nav-link" id="nav-additional-tab" data-bs-toggle="tab"
                                            data-bs-target="#nav-additional" type="button" role="tab"
                                            aria-controls="nav-additional" aria-selected="false">Additional Information</button>
                                        <button class="nav-link" id="nav-review-tab" data-bs-toggle="tab"
                                            data-bs-target="#nav-review" type="button" role="tab"
                                            aria-controls="nav-review" aria-selected="false">Reviews (3)</button>
                                    </div>
                                </nav>
                            </div>
                        </div>
                        <div class="col-xxl-9 col-xl-8 col-lg-8">
                            <div class="product__details-more-tab-content">
                                <div class="tab-content" id="productmorecontent">
                                    <div class="tab-pane fade show active" id="nav-description" role="tabpanel"
                                        aria-labelledby="nav-description-tab">
                                        <div class="product__details-des">
                                            <p>Mirror Color Changer is a professional tool that allows you to change the color of black/dark areas in your mirror images. Perfect for customizing mirror frames, borders, and decorative elements.</p>
                                            <p>Simply upload your mirror image, choose a color, and adjust the threshold to control which dark pixels get recolored. Download your customized image or add to cart for printing.</p>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="nav-additional" role="tabpanel"
                                        aria-labelledby="nav-additional-tab">
                                        <div class="product__details-info">
                                            <ul>
                                                <li>
                                                    <h4>Supported Formats</h4>
                                                    <span>PNG, JPG, JPEG</span>
                                                </li>
                                                <li>
                                                    <h4>Color Options</h4>
                                                    <span>12 Preset Colors + Custom</span>
                                                </li>
                                                <li>
                                                    <h4>Size Options</h4>
                                                    <span>Small, Medium, Large, XL + Custom</span>
                                                </li>
                                                <li>
                                                    <h4>Threshold Range</h4>
                                                    <span>10 - 220</span>
                                                </li>
                                                <li>
                                                    <h4>Export Format</h4>
                                                    <span>PNG</span>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="nav-review" role="tabpanel"
                                        aria-labelledby="nav-review-tab">
                                        <div class="product__details-review">
                                            <h3 class="comments-title">03 reviews for "Mirror Color Changer"</h3>
                                            <div class="latest-comments mb-50">
                                                <ul>
                                                    <li>
                                                        <div class="comments-box d-flex">
                                                            <div class="comments-avatar mr-10">
                                                                <img src="assets/imgs/user/user-01.png" alt="">
                                                            </div>
                                                            <div class="comments-text">
                                                                <div class="comments-top d-sm-flex align-items-start justify-content-between mb-5">
                                                                    <div class="avatar-name">
                                                                        <h5>Rajesh Kumar</h5>
                                                                        <div class="comments-date">
                                                                            <span>March 27, 2024 9:51 am</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="user-rating">
                                                                        <ul>
                                                                            <li><a href="#"><i class="fas fa-star"></i></a></li>
                                                                            <li><a href="#"><i class="fas fa-star"></i></a></li>
                                                                            <li><a href="#"><i class="fas fa-star"></i></a></li>
                                                                            <li><a href="#"><i class="fas fa-star"></i></a></li>
                                                                            <li><a href="#"><i class="fas fa-star"></i></a></li>
                                                                        </ul>
                                                                    </div>
                                                                </div>
                                                                <p>Excellent tool! Changed my mirror frame color in seconds. Very easy to use.</p>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li>
                                                        <div class="comments-box d-flex">
                                                            <div class="comments-avatar mr-10">
                                                                <img src="assets/imgs/user/user-02.png" alt="">
                                                            </div>
                                                            <div class="comments-text">
                                                                <div class="comments-top d-sm-flex align-items-start justify-content-between mb-5">
                                                                    <div class="avatar-name">
                                                                        <h5>Priya Sharma</h5>
                                                                        <div class="comments-date">
                                                                            <span>March 15, 2024 9:51 am</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="user-rating">
                                                                        <ul>
                                                                            <li><a href="#"><i class="fas fa-star"></i></a></li>
                                                                            <li><a href="#"><i class="fas fa-star"></i></a></li>
                                                                            <li><a href="#"><i class="fas fa-star"></i></a></li>
                                                                            <li><a href="#"><i class="fas fa-star"></i></a></li>
                                                                            <li><a href="#"><i class="fas fa-star"></i></a></li>
                                                                        </ul>
                                                                    </div>
                                                                </div>
                                                                <p>Love the threshold feature! Helped me get exactly the shade I wanted.</p>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li>
                                                        <div class="comments-box d-flex">
                                                            <div class="comments-avatar mr-10">
                                                                <img src="assets/imgs/user/user-03.png" alt="">
                                                            </div>
                                                            <div class="comments-text">
                                                                <div class="comments-top d-sm-flex align-items-start justify-content-between mb-5">
                                                                    <div class="avatar-name">
                                                                        <h5>Amit Verma</h5>
                                                                        <div class="comments-date">
                                                                            <span>March 10, 2024 9:51 am</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="user-rating">
                                                                        <ul>
                                                                            <li><a href="#"><i class="fas fa-star"></i></a></li>
                                                                            <li><a href="#"><i class="fas fa-star"></i></a></li>
                                                                            <li><a href="#"><i class="fas fa-star"></i></a></li>
                                                                            <li><a href="#"><i class="fas fa-star"></i></a></li>
                                                                            <li><a href="#"><i class="fas fa-star"></i></a></li>
                                                                        </ul>
                                                                    </div>
                                                                </div>
                                                                <p>Great for custom mirror orders. Saves so much time!</p>
                                                            </div>
                                                        </div>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <section class="video-section">
            <h2 class="center">Related Videos</h2>
            <div class="video-container">
                <div class="video-box">
                    <video controls>
                        <source src="assets/imgs/1v.mp4" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                </div>
                <div class="video-box">
                    <video controls>
                        <source src="assets/imgs/2v.mp4" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                </div>
                <div class="video-box">
                    <video controls>
                        <source src="assets/imgs/3v.mp4" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                </div>
            </div>
        </section>

    </main>
    <?php include('footer.php') ?>

    <script>
        // DOM Elements
        const canvas = document.getElementById('mirrorCanvas');
        const ctx = canvas.getContext('2d', { willReadFrequently: true });
        const previewContainer = document.getElementById('previewContainer');
        const imageUpload = document.getElementById('imageUpload');
        const thresholdInput = document.getElementById('threshold');
        const thresholdVal = document.getElementById('thresholdVal');
        const customColor = document.getElementById('customColor');
        const applyColorBtn = document.getElementById('applyColorBtn');
        const downloadBtn = document.getElementById('downloadBtn');
        const addToCartBtn = document.getElementById('addToCartBtn');
        const resetBtn = document.getElementById('resetBtn');
        const presetColors = document.getElementById('presetColors');
        const priceSpan = document.getElementById('price');
        const sizeOptions = document.getElementById('sizeOptions');
        const customWidth = document.getElementById('customWidth');
        const customHeight = document.getElementById('customHeight');
        const applyCustomSize = document.getElementById('applyCustomSize');

        // Variables
        let originalImageData = null;
        let currentColor = '#c9a24d';
        let currentThreshold = 80;
        let currentSize = 'medium';
        let currentDimensions = '18x12';
        let currentPrice = 4999;

        // Helper function: Hex to RGB
        function hexToRgb(hex) {
            const clean = hex.replace('#', '');
            return {
                r: parseInt(clean.substring(0, 2), 16),
                g: parseInt(clean.substring(2, 4), 16),
                b: parseInt(clean.substring(4, 6), 16)
            };
        }

        // Load and fit image to canvas
        function fitCanvasToImage(img) {
            const maxWidth = 600;
            const maxHeight = 500;
            let width = img.naturalWidth || img.width;
            let height = img.naturalHeight || img.height;
            
            if (width > maxWidth) {
                height = (height * maxWidth) / width;
                width = maxWidth;
            }
            if (height > maxHeight) {
                width = (width * maxHeight) / height;
                height = maxHeight;
            }
            
            canvas.width = width;
            canvas.height = height;
            ctx.drawImage(img, 0, 0, width, height);
            originalImageData = ctx.getImageData(0, 0, canvas.width, canvas.height);
        }

        // Apply color to black/dark pixels
        function applyColorToDarkPixels() {
            if (!originalImageData) return;

            const { r: newR, g: newG, b: newB } = hexToRgb(currentColor);
            const imageData = new ImageData(
                new Uint8ClampedArray(originalImageData.data),
                originalImageData.width,
                originalImageData.height
            );

            const data = imageData.data;
            const threshold = currentThreshold;

            for (let i = 0; i < data.length; i += 4) {
                const r = data[i];
                const g = data[i + 1];
                const b = data[i + 2];
                const a = data[i + 3];

                if (a === 0) continue;

                const brightness = (r + g + b) / 3;

                if (brightness <= threshold) {
                    data[i] = newR;
                    data[i + 1] = newG;
                    data[i + 2] = newB;
                }
            }

            ctx.putImageData(imageData, 0, 0);
        }

        // Full refresh
        function refreshImage() {
            if (originalImageData) {
                ctx.putImageData(originalImageData, 0, 0);
                applyColorToDarkPixels();
            }
        }

        // Update price based on size
        function updatePrice(price, dimensions) {
            currentPrice = price;
            currentDimensions = dimensions;
            priceSpan.textContent = price;
        }

        // Set active size button
        function setActiveSize(activeBtn) {
            document.querySelectorAll('#sizeOptions button').forEach(btn => {
                btn.classList.remove('active');
            });
            activeBtn.classList.add('active');
        }

        // Load image from URL or File
        function loadImage(src, name = '') {
            return new Promise((resolve, reject) => {
                const img = new Image();
                img.crossOrigin = "anonymous";
                
                img.onload = () => {
                    try {
                        fitCanvasToImage(img);
                        applyColorToDarkPixels();
                        resolve();
                    } catch (err) {
                        reject(err);
                    }
                };
                img.onerror = reject;
                img.src = src;
            });
        }

        // Set active preset color
        function setActivePreset(color) {
            document.querySelectorAll('#presetColors span').forEach(el => {
                if (el.dataset.color === color) {
                    el.classList.add('active');
                } else {
                    el.classList.remove('active');
                }
            });
        }

        // ========== Event Listeners ==========

        // Size selection
        sizeOptions.addEventListener('click', (e) => {
            const btn = e.target.closest('button');
            if (!btn) return;
            
            const price = parseInt(btn.dataset.price);
            const dimensions = btn.dataset.dimensions;
            currentSize = btn.dataset.size;
            
            updatePrice(price, dimensions);
            setActiveSize(btn);
            
            // Clear custom dimension inputs
            customWidth.value = '';
            customHeight.value = '';
        });

        // Apply custom size
        applyCustomSize.addEventListener('click', () => {
            const width = parseInt(customWidth.value);
            const height = parseInt(customHeight.value);
            
            if (width && height && width >= 6 && height >= 6) {
                // Calculate price based on area
                const area = width * height;
                let customPrice = Math.floor(area * 12); // ₹12 per sq inch
                customPrice = Math.max(1999, Math.min(50000, customPrice));
                
                currentDimensions = `${width}x${height}`;
                updatePrice(customPrice, currentDimensions);
                
                // Remove active class from preset sizes
                document.querySelectorAll('#sizeOptions button').forEach(btn => {
                    btn.classList.remove('active');
                });
            } else {
                alert('Please enter valid dimensions (min 6 inch, max 60 inch)');
            }
        });

        // Preset colors
        presetColors.addEventListener('click', (e) => {
            const span = e.target.closest('span');
            if (!span) return;

            currentColor = span.dataset.color;
            customColor.value = currentColor;
            setActivePreset(currentColor);
            refreshImage();
        });

        // Apply custom color
        applyColorBtn.addEventListener('click', () => {
            currentColor = customColor.value;
            setActivePreset(currentColor);
            refreshImage();
        });

        // Threshold slider
        thresholdInput.addEventListener('input', () => {
            currentThreshold = parseInt(thresholdInput.value, 10);
            thresholdVal.textContent = currentThreshold;
            refreshImage();
        });

        // Reset button
        resetBtn.addEventListener('click', () => {
            currentColor = '#c9a24d';
            currentThreshold = 80;
            currentSize = 'medium';
            currentDimensions = '18x12';
            currentPrice = 4999;
            
            customColor.value = currentColor;
            thresholdInput.value = currentThreshold;
            thresholdVal.textContent = currentThreshold;
            priceSpan.textContent = currentPrice;
            customWidth.value = '';
            customHeight.value = '';
            
            setActivePreset(currentColor);
            
            // Reset size button active
            document.querySelectorAll('#sizeOptions button').forEach(btn => {
                if (btn.dataset.size === 'medium') {
                    btn.classList.add('active');
                } else {
                    btn.classList.remove('active');
                }
            });
            
            refreshImage();
        });

        // Download PNG
        downloadBtn.addEventListener('click', () => {
            const btn = downloadBtn;
            const originalText = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
            btn.disabled = true;

            setTimeout(() => {
                const link = document.createElement('a');
                link.download = `mirror-colored-${Date.now()}.png`;
                link.href = canvas.toDataURL('image/png');
                link.click();
                
                btn.innerHTML = originalText;
                btn.disabled = false;
            }, 100);
        });

        // Add to Cart
        addToCartBtn.addEventListener('click', () => {
            const btn = addToCartBtn;
            const originalText = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Adding...';
            btn.disabled = true;

            setTimeout(() => {
                const imgData = canvas.toDataURL('image/png');
                
                const cartItem = {
                    id: Date.now(),
                    productName: "Custom Colored Mirror",
                    color: currentColor,
                    threshold: currentThreshold,
                    size: currentDimensions,
                    price: currentPrice,
                    image: imgData,
                    timestamp: new Date().toLocaleString()
                };
                
                let cart = JSON.parse(sessionStorage.getItem('myCart')) || [];
                cart.push(cartItem);
                sessionStorage.setItem('myCart', JSON.stringify(cart));
                
                btn.innerHTML = '<i class="fas fa-check"></i> Added to Cart!';
                setTimeout(() => {
                    btn.innerHTML = originalText;
                    btn.disabled = false;
                }, 2000);
                
                console.log('Cart saved:', cart);
            }, 100);
        });

        // Upload image
        imageUpload.addEventListener('change', (e) => {
            const file = e.target.files && e.target.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = (event) => {
                const img = new Image();
                img.onload = () => {
                    fitCanvasToImage(img);
                    applyColorToDarkPixels();
                };
                img.src = event.target.result;
            };
            reader.readAsDataURL(file);
        });

        // Create a default mirror image (fallback)
        function createDefaultMirror() {
            canvas.width = 500;
            canvas.height = 400;
            ctx.fillStyle = '#e0e0e0';
            ctx.fillRect(0, 0, canvas.width, canvas.height);
            ctx.fillStyle = '#333';
            ctx.font = 'bold 20px sans-serif';
            ctx.textAlign = 'center';
            ctx.fillText('Upload Mirror Image', canvas.width/2, canvas.height/2 - 20);
            ctx.font = '14px sans-serif';
            ctx.fillStyle = '#666';
            ctx.fillText('Click "Upload Image" to start', canvas.width/2, canvas.height/2 + 20);
            
            // Draw a mirror frame
            ctx.strokeStyle = '#c9a24d';
            ctx.lineWidth = 8;
            ctx.strokeRect(50, 50, canvas.width - 100, canvas.height - 100);
            
            originalImageData = ctx.getImageData(0, 0, canvas.width, canvas.height);
        }

        createDefaultMirror();
    </script>

</body>
</html>