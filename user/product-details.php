<?php
session_start();
include_once "config/connect.php";
include_once "util/function.php";

$contact = contact_us();

// Check if product slug is provided
$slug = isset($_GET['slug']) ? mysqli_real_escape_string($conn, $_GET['slug']) : '';

// If no slug, redirect to home
if (empty($slug)) {
    header("Location: index.php");
    exit;
}

// Fetch product details
$query = "SELECT p.*, 
          c.categories as category_name,
          sc.categories as subcategory_name 
          FROM products p 
          LEFT JOIN categories c ON p.pro_cate = c.cate_id 
          LEFT JOIN sub_categories sc ON p.pro_sub_cate = sc.id 
          WHERE p.slug_url = '$slug' AND p.status = 1";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 0) {
    header("Location: index.php");
    exit;
}
$product = mysqli_fetch_assoc($result);

// Parse editor config for dynamic sections
$ec = [];
if (!empty($product['editor_config'])) {
    $ec = json_decode($product['editor_config'], true) ?? [];
}
// Defaults: agar koi config nahi hai to sab show karo (backward compatible)
$ec_name_change   = isset($ec['name_change'])   ? (bool)$ec['name_change']   : true;
$ec_bg_color      = isset($ec['bg_color'])      ? (bool)$ec['bg_color']      : true;
$ec_brush         = isset($ec['brush'])         ? (bool)$ec['brush']         : true;
$ec_eraser        = isset($ec['eraser'])        ? (bool)$ec['eraser']        : true;
$ec_size          = isset($ec['size'])          ? (bool)$ec['size']          : true;
$ec_download      = isset($ec['download'])      ? (bool)$ec['download']      : true;
$ec_heading       = !empty($ec['heading'])      ? $ec['heading']             : 'Customize Your Product';
$ec_preset_colors_raw = !empty($ec['preset_colors']) ? $ec['preset_colors'] : '#ff0000,#ff8c00,#ffd700,#00aa00,#0000ff,#800080';
$ec_preset_colors = array_filter(array_map('trim', explode(',', $ec_preset_colors_raw)));
$ec_fonts = !empty($ec['fonts']) ? (array)$ec['fonts'] : ['Arial','Times New Roman','Georgia','Courier New','Verdana','Impact','Trebuchet MS','Tahoma','Palatino','Garamond','Comic Sans MS','Lucida Console'];

// Text Zones — admin-defined positioned text fields
$text_zones = [];
if (!empty($product['text_zones'])) {
    $text_zones = json_decode($product['text_zones'], true) ?? [];
}
$text_zones_json = json_encode($text_zones);

// Get product image
$product_image = '';
if (!empty($product['pro_img'])) {
    $images = explode(',', $product['pro_img']);
    $product_image = $images[0];
}

// Get related products
$related_query = "SELECT * FROM products WHERE pro_cate = '" . $product['pro_cate'] . "' AND id != " . $product['id'] . " AND status = 1 LIMIT 4";
$related_result = mysqli_query($conn, $related_query);
?>

<!doctype html>
<html class="no-js" lang="zxx">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title><?php echo !empty($product['meta_title']) ? $product['meta_title'] : $product['pro_name']; ?> | Product Details</title>
    <meta name="description" content="<?php echo $product['meta_desc']; ?>">
    <meta name="keywords" content="<?php echo $product['meta_key']; ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <?php include('link.php'); ?>
    <?php
    include_once(dirname(__FILE__).'/google_fonts_list.php');
    $system_fonts_fe = ['Arial','Georgia','Impact','Verdana','Times New Roman','Tahoma','Courier New','Palatino','Garamond','Comic Sans MS','Lucida Console','Trebuchet MS'];
    $gf_to_load_fe = array_diff($ec_fonts, $system_fonts_fe);
    if (!empty($gf_to_load_fe)) {
        $gf_url_fe = 'https://fonts.googleapis.com/css2?' . implode('&', array_map(fn($f)=>'family='.urlencode($f).':wght@400;700', $gf_to_load_fe)) . '&display=swap';
        echo '<link rel="preconnect" href="https://fonts.googleapis.com">';
        echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>';
        echo '<link href="'.htmlspecialchars($gf_url_fe).'" rel="stylesheet">';
    }
    ?>
    <!-- Ensure jQuery is included (if not already) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <style>
        /* Copy all your existing CSS here */
        .product-image-container { position: relative; overflow: hidden; border-radius: 12px; background-color: #f8f9fa; display: flex; align-items: center; justify-content: center; height: 500px; }
        .product-image-container img { max-width: 100%; max-height: 100%; object-fit: contain; border-radius: 12px; }
        .product-image-container canvas { position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: contain; }
        .product-controls { background: white; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); padding: 30px; }
        .product-title { font-size: 1.8rem; font-weight: 700; margin-bottom: 8px; color: #2d3748; }
        .product-rating { margin-bottom: 15px; }
        .product-price { font-size: 1.8rem; font-weight: 700; color: #e76f51; margin: 15px 0; }
        .product-price .old-price { font-size: 1rem; color: #999; text-decoration: line-through; margin-left: 10px; font-weight: normal; }
        .save-badge { background: #22c55e; color: white; padding: 3px 10px; border-radius: 20px; font-size: 0.8rem; margin-left: 8px; }
        .section-title { font-size: 1.5rem; font-weight: 600; margin-bottom: 12px; margin-top: 20px; color: #2d3748; }
        .color-options { display: flex; gap: 12px; flex-wrap: wrap; margin-bottom: 15px; }
        .color-circle { width: 40px; height: 40px; border-radius: 50%; cursor: pointer; transition: all 0.3s; box-shadow: 0 2px 8px rgba(0,0,0,0.1); border: 3px solid transparent; }
        
        .font-options button, .size-options button {
    
    font-size: 15px !important;
        }
        .color-circle:hover { transform: scale(1.15); }
        .color-circle.active { border-color: #2d3748; transform: scale(1.15); box-shadow: 0 5px 15px rgba(0,0,0,0.25); }
        .size-options { display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 15px; }
        .size-btn { background: #f1f5f9; border: 2px solid #e2e8f0; padding: 8px 18px; border-radius: 8px; cursor: pointer; font-weight: 600; font-size: 0.9rem; transition: all 0.3s; }
        .size-btn:hover { background: #e2e8f0; }
        .size-btn.active { background: #e76f51; border-color: #e76f51; color: white; }
        .quantity-selector { display: flex; align-items: center; gap: 12px; margin-bottom: 15px; }
        .quantity-btn { width: 35px; height: 35px; border-radius: 6px; background: #f1f5f9; border: 1px solid #e2e8f0; font-size: 1.1rem; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all 0.3s; }
        .quantity-btn:hover { background: #e76f51; color: white; border-color: #e76f51; }
        .quantity-input { width: 55px; height: 35px; text-align: center; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 0.95rem; }
        .color-wrapper { display: flex; align-items: center; gap: 10px; margin-bottom: 15px; }
        .color-wrapper input[type="color"] { width: 40px; height: 40px; border: 2px solid #e2e8f0; border-radius: 8px; cursor: pointer; padding: 2px; }
        .apply-btn { background: #333; color: white; border: none; padding: 8px 18px; border-radius: 6px; cursor: pointer; font-size: 0.9rem; transition: all 0.3s; }
        .apply-btn:hover { background: #555; }
        .threshold-control { margin-bottom: 15px; }
        .threshold-control label { display: flex; justify-content: space-between; font-weight: 600; margin-bottom: 8px; font-size: 0.95rem; }
        input[type="range"] { width: 100%; height: 6px; border-radius: 6px; background: #e2e8f0; outline: none; cursor: pointer; -webkit-appearance: none; }
        input[type="range"]::-webkit-slider-thumb { width: 20px; height: 20px; border-radius: 50%; background: #e76f51; cursor: pointer; -webkit-appearance: none; }
        .action-buttons { display: flex; gap: 12px; margin-top: 20px; flex-wrap: wrap; }
        .btn-cart { flex: 2; min-width: 150px; background: linear-gradient(135deg, #e76f51, #f4a261); color: white; border: none; padding: 14px; border-radius: 10px; font-weight: 600; font-size: 1rem; cursor: pointer; transition: all 0.3s; }
        .btn-cart:hover { transform: translateY(-2px); box-shadow: 0 10px 20px rgba(231,111,81,0.3); }
        .btn-outline { flex: 1; min-width: 100px; background: white; border: 2px solid #e76f51; color: #e76f51; padding: 14px; border-radius: 10px; font-weight: 600; cursor: pointer; transition: all 0.3s; text-align: center; }
        .btn-outline:hover { background: #e76f51; color: white; }
        .text-toolbar { display: none; background: white; border-radius: 8px; box-shadow: 0 5px 15px rgba(0,0,0,0.2); padding: 12px; margin-top: 10px; }
        .text-toolbar.active { display: block; }
        .text-toolbar .tool-group { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; margin-bottom: 8px; }
        .text-toolbar textarea { padding: 6px 10px; border: 1px solid #ddd; border-radius: 4px; width: 150px; min-height: 40px; resize: vertical; }
        .text-toolbar select, .text-toolbar input[type="number"] { padding: 6px 10px; border: 1px solid #ddd; border-radius: 4px; }
        .text-toolbar .color-pick { width: 30px; height: 30px; border: none; padding: 0; cursor: pointer; }
        .canvas-tools { display: flex; gap: 10px; margin-top: 10px; flex-wrap: wrap; }
        .canvas-tool-btn { padding: 8px 15px; background: #f8f9fa; border: 1px solid #ddd; border-radius: 6px; cursor: pointer; font-size: 1.5rem; }
        .canvas-tool-btn:hover { background: #e9ecef; }
        .canvas-tool-btn.active { background: #e76f51; color: white; border-color: #e76f51; }
        .undo-btn { background: #6c757d; color: white; }
        .tool-hint { font-size: 0.75rem; color: #999; margin-top: 5px; font-style: italic; }
        .custom-size-box { display: flex; gap: 10px; margin-bottom: 15px; flex-wrap: wrap; }
        .custom-size-box input { flex: 1; min-width: 100px; padding: 8px; border-radius: 6px; border: 1px solid #ddd; }
        @media (max-width: 768px) { .product-image-container { height: 350px; } .product-title { font-size: 1.4rem; } .action-buttons { flex-direction: column; } }
        /* Rest of your existing CSS for tabs, related products etc. */
    </style>
</head>

<body>

    <?php include('header.php'); ?>
    
    <main>
        <!-- Breadcrumb -->
        <div class="breadcrumb__area theme-bg-1 p-relative z-index-11 pt-35 pb-35">
            <!--... same breadcrumb ...-->
        </div>

        <!-- Product Main Section -->
        <section style="padding: 40px 0;">
            <div class="container">
                <div class="row g-4">
                    <!-- Left Column -->
                    <div class="col-lg-6">
                        <div class="product-image-container" id="imageContainer">
                            <img src="admin/assets/img/uploads/<?php echo $product_image; ?>" id="productImage" style="display:none;">
                            <canvas id="colorCanvas" style="max-width:100%; max-height:100%;"></canvas>
                        </div>
                        <div class="canvas-tools">
                            <button class="canvas-tool-btn undo-btn" id="undoBtn">↩ Undo</button>
                        </div>
                        
                        <div class="canvas-tools" style="margin-bottom:10px;">
    <?php if ($ec_name_change): ?>
    <button class="canvas-tool-btn" id="addTextBtn">✏️ Add Text</button>
    <?php endif; ?>
</div>
                        <!--<div class="tool-hint">💡 Click text to select & drag to move | Brush/Eraser: click & drag</div>-->
                    </div>

                    <!-- Right Column -->
                    <div class="col-lg-6">
                        <div class="product-controls">
                            <h1 class="product-title"><?php echo $product['pro_name']; ?></h1>
                            <div class="product-price">
                                ₹ <span id="priceDisplay"><?php echo number_format($product['selling_price'], 2); ?></span>
                                <?php if($product['mrp'] > $product['selling_price']): ?>
                                <span class="old-price">₹ <?php echo number_format($product['mrp'], 2); ?></span>
                                <span class="save-badge">Save <?php echo round((($product['mrp'] - $product['selling_price']) / $product['mrp']) * 100); ?>%</span>
                                <?php endif; ?>
                            </div>

                            <!-- ===== DYNAMIC EDITOR HEADING ===== -->
                            <div class="section-title" style="color:#e76f51; border-bottom:2px solid #f1f5f9; padding-bottom:8px; margin-bottom:18px;">
                                🎨 <?php echo htmlspecialchars($ec_heading); ?>
                            </div>

                            <!-- ===== BACKGROUND / PRODUCT COLOR ===== -->
                            <?php if ($ec_bg_color): ?>
                            <div class="section-title">Preset Colors</div>
                            <div class="color-options" id="presetColors">
                                <?php foreach ($ec_preset_colors as $clr): ?>
                                <span class="color-circle" data-color="<?php echo htmlspecialchars($clr); ?>" style="background:<?php echo htmlspecialchars($clr); ?>;"></span>
                                <?php endforeach; ?>
                            </div>
                            <div class="section-title">Custom Color</div>
                            <div class="color-wrapper">
                                <input type="color" id="customColor" value="#ff0000">
                                <button id="applyColorBtn" class="apply-btn">Apply</button>
                            </div>
                            <div class="threshold-control">
                                <label>Black Threshold <span id="thresholdVal">80</span></label>
                                <input type="range" id="threshold" min="10" max="220" value="80">
                            </div>
                            <?php endif; ?>

                            <!-- ===== SIZE OPTIONS ===== -->
                            <?php if ($ec_size): ?>
                            <div class="section-title">Select Size</div>
                            <div class="size-options" id="sizeOptions">
                                <button class="size-btn active" data-size="small" data-price-adj="0">Small</button>
                                <button class="size-btn" data-size="medium" data-price-adj="500">Medium</button>
                                <button class="size-btn" data-size="large" data-price-adj="1000">Large</button>
                                <button class="size-btn" data-size="xl" data-price-adj="2000">Extra Large</button>
                            </div>
                            <div class="custom-size-box">
                                <input type="number" id="customWidth" placeholder="Width (cm)">
                                <input type="number" id="customHeight" placeholder="Height (cm)">
                                <button id="applyCustomSize" class="apply-btn">Apply Size</button>
                            </div>
                            <?php endif; ?>

                            <!-- Quantity -->
                            <div class="section-title">Quantity</div>
                            <div class="quantity-selector">
                                <button class="quantity-btn" id="qtyMinus">−</button>
                                <input type="number" class="quantity-input" id="quantity" value="1" min="1" max="<?php echo $product['stock']; ?>">
                                <button class="quantity-btn" id="qtyPlus">+</button>
                                <span class="stock-info">(<?php echo $product['stock']; ?> in stock)</span>
                            </div>

                            <!-- ===== DYNAMIC TEXT ZONES — Admin defined ===== -->
                            <?php if (!empty($text_zones)): ?>
                            <style>
                            .tz-field-wrap { margin-bottom:18px; background:#fafafa; border:1px solid #eee; border-radius:10px; padding:12px; }
                            .tz-field-label { font-size:13px; font-weight:600; color:#444; margin-bottom:6px; display:flex; align-items:center; gap:6px; }
                            .tz-field-label .tz-req { color:#e74c3c; font-size:11px; }
                            .tz-field-input { width:100%; padding:9px 12px; border:1.5px solid #e0e0e0; border-radius:8px; font-size:14px; outline:none; transition:border .2s; box-sizing:border-box; background:#fff; }
                            .tz-field-input:focus { border-color:#4e73df; }
                            .tz-char-count { font-size:11px; color:#aaa; text-align:right; margin-top:2px; }
                            .tz-controls-row { display:flex; gap:8px; margin-top:8px; flex-wrap:wrap; align-items:center; }
                            .tz-ctrl-label { font-size:11px; color:#888; margin-bottom:2px; }
                            .tz-ctrl-group { display:flex; flex-direction:column; }
                            .tz-font-sel { padding:5px 6px; border:1px solid #ddd; border-radius:6px; font-size:13px; background:#fff; cursor:pointer; max-width:180px; min-width:120px; }
                            .tz-size-inp { width:58px; padding:5px 6px; border:1px solid #ddd; border-radius:6px; font-size:12px; text-align:center; }
                            .tz-color-inp { width:38px; height:32px; padding:2px; border:1px solid #ddd; border-radius:6px; cursor:pointer; }
                            </style>
                            <div class="section-title" style="margin-bottom:12px;">✏️ <?php echo htmlspecialchars($ec_heading); ?></div>
                            <div id="tzFieldsWrap">
                            <?php foreach($text_zones as $i => $zone): ?>
                            <div class="tz-field-wrap" data-zone-idx="<?php echo $i; ?>">
                                <div class="tz-field-label">
                                    <?php echo htmlspecialchars($zone['label'] ?? 'Text '.($i+1)); ?>
                                    <?php if(!empty($zone['required'])): ?><span class="tz-req">* zaroori</span><?php endif; ?>
                                </div>
                                <input
                                    type="text"
                                    class="tz-field-input"
                                    id="tz_input_<?php echo $i; ?>"
                                    data-zone-idx="<?php echo $i; ?>"
                                    placeholder="<?php echo htmlspecialchars($zone['defaultText'] ?? ''); ?>"
                                    <?php if(!empty($zone['maxLen']) && $zone['maxLen']>0): ?>maxlength="<?php echo intval($zone['maxLen']); ?>"<?php endif; ?>
                                    oninput="tzFieldChanged(<?php echo $i; ?>, this.value)"
                                >
                                <?php if(!empty($zone['maxLen']) && $zone['maxLen']>0): ?>
                                <div class="tz-char-count"><span id="tz_cnt_<?php echo $i; ?>">0</span>/<?php echo intval($zone['maxLen']); ?></div>
                                <?php endif; ?>

                                <!-- Per-zone Font / Size / Color controls -->
                                <div class="tz-controls-row">
                                    <div class="tz-ctrl-group" style="flex:2; min-width:140px;">
                                        <div class="tz-ctrl-label">Font</div>
                                        <select class="tz-font-sel" id="tz_font_<?php echo $i; ?>"
                                            onchange="tzStyleChanged(<?php echo $i; ?>,'font',this.value); this.style.fontFamily=this.value;"
                                            style="font-family:'<?php echo htmlspecialchars($zone['font'] ?? 'Arial'); ?>';">
                                            <?php foreach($ec_fonts as $f):
                                                $sel = (($zone['font'] ?? 'Arial') === $f) ? 'selected' : '';
                                            ?>
                                            <option value="<?php echo htmlspecialchars($f); ?>" <?php echo $sel; ?> style="font-family:'<?php echo htmlspecialchars($f); ?>';"><?php echo htmlspecialchars($f); ?></option>
                                            <?php endforeach; ?>
                                        </select>                                    </div>
                                    <div class="tz-ctrl-group">
                                        <div class="tz-ctrl-label">Size</div>
                                        <input type="number" class="tz-size-inp" value="<?php echo intval($zone['size'] ?? 30); ?>" min="10" max="200" onchange="tzStyleChanged(<?php echo $i; ?>,'size',parseInt(this.value)||30)">
                                    </div>
                                    <div class="tz-ctrl-group">
                                        <div class="tz-ctrl-label">Color</div>
                                        <input type="color" class="tz-color-inp" value="<?php echo htmlspecialchars($zone['color'] ?? '#ffffff'); ?>" oninput="tzStyleChanged(<?php echo $i; ?>,'color',this.value)">
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>

                            </div>
                            <?php elseif($ec_name_change): ?>
                            <!-- Fallback: legacy free-text toolbar if no zones defined -->
                            <div class="text-toolbar" id="textToolbar">
                                <div class="tool-group">
                                    <textarea id="textContent" placeholder="Enter text" rows="2" maxlength="200"></textarea>
                                    <select id="textFont">
                                        <option value="Arial">Arial</option>
                                        <option value="Times New Roman">Times New Roman</option>
                                        <option value="Georgia">Georgia</option>
                                        <option value="Courier New">Courier New</option>
                                        <option value="Verdana">Verdana</option>
                                        <option value="Impact">Impact</option>
                                        <option value="Trebuchet MS">Trebuchet MS</option>
                                        <option value="Tahoma">Tahoma</option>
                                        <option value="Palatino">Palatino</option>
                                        <option value="Garamond">Garamond</option>
                                    </select>
                                    <input type="number" id="textSize" value="28" min="12" max="100" step="1" style="width:60px">
                                    <input type="color" id="textColor" class="color-pick" value="#000000">
                                </div>
                                <div class="tool-group">
                                    <button class="apply-btn" id="duplicateTextBtn">📋 Duplicate</button>
                                    <button class="apply-btn" id="deleteTextBtn" style="background:#ef4444;">✕ Delete</button>
                                </div>
                            </div>
                            <?php endif; ?>

                            <!-- Action Buttons -->
                            <div class="action-buttons">
                                <button class="btn-cart" id="addToCartBtn">🛒 Add to Cart</button>
                                <?php if ($ec_download): ?>
                                <button class="btn-outline" id="downloadBtn">📥 Download</button>
                                <?php endif; ?>
                                <button class="btn-outline" id="resetBtn">🔄 Reset</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Rest of the page (tabs, related, video) same as before -->
    </main>

    <?php include('footer.php'); ?>

 <script>
     $(function() {
    // ========== 1. GLOBAL CORE VARIABLES ==========
    // Admin-defined text zones
    const ADMIN_TEXT_ZONES = <?php echo $text_zones_json; ?>;
    const HAS_ZONES = ADMIN_TEXT_ZONES && ADMIN_TEXT_ZONES.length > 0;
    const ALLOWED_FONTS = <?php echo json_encode(array_values($ec_fonts)); ?>;
    const canvas = document.getElementById('colorCanvas');
    const ctx = canvas.getContext('2d', { willReadFrequently: true });
    const $img = $('#productImage');

    let basePrice = <?php echo $product['selling_price']; ?>;
    let sizePriceAdj = 0;
    let selectedSize = 'small';
    let originalImageData = null;   
    let currentColor = '#ff0000';
    let currentThreshold = 80;
    
    // Tools UI State
    let eraserEnabled = false;
    let brushEnabled = false;
    let eraserSize = 20;
    let brushSize = 8;
    let brushColor = '#000000';
    let isErasing = false;
    let isPainting = false;
    
    // Memory Tracking Arrays
    let eraserMarks = [];       
    let brushStrokes = [];      
    let textElements = [];
    let selectedTextId = null;
    let textIdCounter = 0;
    let isDraggingText = false;
    let dragStartX, dragStartY;
    let draggedTextId = null;

    let undoHistory = [];
    const MAX_UNDO = 15;

    // ========== 2. TEXT LAYER STRUCTURE ==========
    class TextElement {
        constructor(id) {
            this.id = id;
            this.text = '';
            this.font = 'Arial';
            this.color = '#000000';
            this.size = 30;
            this.bold = false;
            this.italic = false;
            this.align = 'center';
            this.zoneIdx = -1; // -1 = free text, >= 0 = admin zone
            this.x = canvas.width / 2;
            this.y = canvas.height / 2;
        }
    }

    // ===== ZONE FIELD CHANGE HANDLER =====
    window.tzFieldChanged = function(idx, val) {
        const el = textElements.find(t => t.zoneIdx === idx);
        if (el) { el.text = val; renderCanvas(); }
        const cntEl = document.getElementById('tz_cnt_' + idx);
        if (cntEl) cntEl.textContent = val.length;
    };

    // ===== ZONE STYLE CHANGE (font/size/color per zone) =====
    window.tzStyleChanged = function(idx, prop, val) {
        const el = textElements.find(t => t.zoneIdx === idx);
        if (el) { el[prop] = prop === 'size' ? parseInt(val)||30 : val; renderCanvas(); }
    };


    // ========== 3. SMART UTILITIES & THEME ACTIONS ==========
    function hexToRgb(hex) {
        hex = hex.replace('#', '');
        return {
            r: parseInt(hex.substring(0,2),16),
            g: parseInt(hex.substring(2,4),16),
            b: parseInt(hex.substring(4,6),16)
        };
    }

    function saveCanvasState() {
        if (undoHistory.length >= MAX_UNDO) undoHistory.shift();
        undoHistory.push(canvas.toDataURL('image/jpeg', 0.85));
    }

    function isInputFocused() {
        const el = document.activeElement;
        return el && (el.tagName === 'INPUT' || el.tagName === 'TEXTAREA' || el.isContentEditable);
    }

    function updatePriceDisplay() {
        let qty = parseInt($('#quantity').val()) || 1;
        let finalCost = (basePrice + sizePriceAdj) * qty;
        
        // Indian Standard Currency format UI updates (₹ XX,XXX.00)
        $('#priceDisplay').text(finalCost.toLocaleString('en-IN', { 
            minimumFractionDigits: 2, 
            maximumFractionDigits: 2 
        }));
    }

    // ========== 4. RESPONSIVE IMAGE INITIALIZATION ==========
    const nativeImg = new Image();
    nativeImg.crossOrigin = "anonymous"; 
    nativeImg.src = $img.attr('src');
    
    nativeImg.onload = function() {
        canvas.width = nativeImg.naturalWidth || 700;
        canvas.height = nativeImg.naturalHeight || 700;
        
        ctx.drawImage(nativeImg, 0, 0, canvas.width, canvas.height);
        originalImageData = ctx.getImageData(0, 0, canvas.width, canvas.height);

        // Pre-load admin-defined text zones as text elements
        if (HAS_ZONES) {
            textElements = [];
            ADMIN_TEXT_ZONES.forEach(function(zone, i) {
                textIdCounter++;
                const t = new TextElement(textIdCounter);
                t.text = zone.defaultText || '';
                t.font = zone.font || 'Arial';
                t.color = zone.color || '#ffffff';
                t.size = zone.size || 30;
                t.bold = zone.bold || false;
                t.italic = zone.italic || false;
                t.align = zone.align || 'center';
                t.x = zone.x || canvas.width / 2;
                t.y = zone.y || (canvas.height / 4) + i * 60;
                t.zoneIdx = i; // link back to zone
                textElements.push(t);
            });
        }

        renderCanvas();
    };


    // ========== 5. GRAPHICS ENGINE CORES ==========
    function renderCanvas() {
        if (!originalImageData) return;
        
        // Base structure clean draw
        ctx.putImageData(originalImageData, 0, 0);
        
        // Dynamic threshold processing
        const rgb = hexToRgb(currentColor);
        const imgData = ctx.getImageData(0, 0, canvas.width, canvas.height);
        const pixels = imgData.data;
        for (let i = 0; i < pixels.length; i += 4) {
            const brightness = (pixels[i] + pixels[i+1] + pixels[i+2]) / 3;
            if (pixels[i+3] > 0 && brightness <= currentThreshold) {
                pixels[i] = rgb.r;
                pixels[i+1] = rgb.g;
                pixels[i+2] = rgb.b;
            }
        }
        ctx.putImageData(imgData, 0, 0);

        // Brush operations render step
        brushStrokes.forEach(stroke => {
            ctx.save();
            ctx.globalCompositeOperation = 'source-over';
            ctx.fillStyle = stroke.color;
            ctx.beginPath();
            ctx.arc(stroke.x, stroke.y, stroke.size / 2, 0, Math.PI * 2);
            ctx.fill();
            ctx.restore();
        });

        // Layer mask alpha processing (Eraser)
        ctx.save();
        ctx.globalCompositeOperation = 'destination-out';
        eraserMarks.forEach(m => {
            ctx.beginPath();
            ctx.arc(m.x, m.y, m.size / 2, 0, Math.PI * 2);
            ctx.fill();
        });
        ctx.restore();

        // Typography text assembly line
        drawAllTexts();
    }

    function drawAllTexts() {
        textElements.forEach(el => {
            if (!el.text || el.text.trim() === '') return; // skip empty zones
            const lines = el.text.split('\n');
            const lineHeight = el.size * 1.2;
            const totalHeight = lines.length * lineHeight;
            const startY = el.y - totalHeight / 2 + lineHeight / 2;
            const weight = el.bold ? 'bold' : 'normal';
            const style  = el.italic ? 'italic ' : '';
            const fontStr = `${style}${weight} ${el.size}px "${el.font}"`;
            const align = el.align || 'center';

            // Selection highlight box (only for free-drag texts)
            if (el.id === selectedTextId && !eraserEnabled && !brushEnabled && el.zoneIdx < 0) {
                ctx.save();
                ctx.strokeStyle = '#e76f51';
                ctx.lineWidth = 2;
                ctx.setLineDash([6, 4]);
                ctx.font = fontStr;
                let maxW = 0;
                lines.forEach(l => { let w = ctx.measureText(l).width; if (w > maxW) maxW = w; });
                const padding = 12;
                const bx = el.x - maxW / 2 - padding;
                const by = startY - lineHeight / 2 - padding;
                ctx.strokeRect(bx, by, maxW + padding * 2, totalHeight + padding * 2);
                ctx.restore();
            }

            // Zone indicator box (always visible for admin zones)
            if (el.zoneIdx >= 0) {
                ctx.save();
                ctx.font = fontStr;
                let maxW = 0;
                lines.forEach(l => { let w = ctx.measureText(l).width; if (w > maxW) maxW = w; });
                if (!el.text.trim()) maxW = 120;
                const padding = 8;
                const bx = align==='center' ? el.x - maxW/2 - padding : align==='left' ? el.x - padding : el.x - maxW - padding;
                const by = startY - lineHeight / 2 - padding;
                ctx.strokeStyle = 'rgba(78,115,223,0.6)';
                ctx.lineWidth = 1.5;
                ctx.setLineDash([5, 3]);
                ctx.strokeRect(bx, by, maxW + padding * 2, totalHeight + padding * 2);
                ctx.restore();
            }

            // Draw text lines
            lines.forEach((line, idx) => {
                const computedY = startY + idx * lineHeight;
                ctx.save();
                ctx.font = fontStr;
                ctx.fillStyle = el.color;
                ctx.textAlign = align;
                ctx.textBaseline = 'middle';
                ctx.shadowColor = 'rgba(0,0,0,0.6)';
                ctx.shadowBlur = 4;
                ctx.fillText(line, el.x, computedY);
                ctx.restore();
            });
        });
    }


    // Direct stream optimization logic
    function applyBrushDirect(x, y) {
        ctx.save();
        ctx.globalCompositeOperation = 'source-over';
        ctx.fillStyle = brushColor;
        ctx.beginPath();
        ctx.arc(x, y, brushSize / 2, 0, Math.PI * 2);
        ctx.fill();
        ctx.restore();
    }

    function applyEraserDirect(x, y) {
        ctx.save();
        ctx.globalCompositeOperation = 'destination-out';
        ctx.beginPath();
        ctx.arc(x, y, eraserSize / 2, 0, Math.PI * 2);
        ctx.fill();
        ctx.restore();
    }

    // Target detection algorithm for micro mouse bounding selections
    function findTextAtPoint(x, y) {
        for (let i = textElements.length - 1; i >= 0; i--) {
            const el = textElements[i];
            const lines = el.text.split('\n');
            const lineHeight = el.size * 1.2;
            let maxW = 0;
            ctx.font = `bold ${el.size}px "${el.font}"`;
            lines.forEach(l => {
                let w = ctx.measureText(l).width;
                if (w > maxW) maxW = w;
            });
            const pad = 15;
            if (x >= (el.x - maxW/2 - pad) && x <= (el.x + maxW/2 + pad) &&
                y >= (el.y - (lines.length * lineHeight)/2 - pad) && y <= (el.y + (lines.length * lineHeight)/2 + pad)) {
                return el;
            }
        }
        return null;
    }

    function selectTextElement(id) {
        selectedTextId = id;
        const el = textElements.find(t => t.id === id);
        if (!el) return;
        $('#textContent').val(el.text);
        $('#textFont').val(el.font);
        $('#textSize').val(el.size);
        $('#textColor').val(el.color);
        $('#textToolbar').addClass('active');
        renderCanvas();
    }

    // ========== 6. CROSS-PLATFORM INPUTS (DESKTOP + MOBILE LOCKS) ==========
    const $canvas = $(canvas);

    function getCoordinates(e) {
        const rect = canvas.getBoundingClientRect();
        const sx = canvas.width / rect.width;
        const sy = canvas.height / rect.height;
        
        let clientX = e.clientX;
        let clientY = e.clientY;
        
        // Touch interfaces check
        if (e.touches && e.touches.length > 0) {
            clientX = e.touches[0].clientX;
            clientY = e.touches[0].clientY;
        } else if (e.originalEvent && e.originalEvent.touches && e.originalEvent.touches.length > 0) {
            clientX = e.originalEvent.touches[0].clientX;
            clientY = e.originalEvent.touches[0].clientY;
        }
        
        return {
            x: (clientX - rect.left) * sx,
            y: (clientY - rect.top) * sy
        };
    }

    // Unified Event Listeners (Zero Glitch Interaction)
    $canvas.on('mousedown touchstart', function(e) {
        if (isInputFocused()) return;
        
        const pos = getCoordinates(e);
        
        if (eraserEnabled) {
            if(e.cancelable) e.preventDefault(); // Prevent background window scroll jumping
            saveCanvasState();
            isErasing = true;
            eraserMarks.push({x: pos.x, y: pos.y, size: eraserSize});
            applyEraserDirect(pos.x, pos.y);
        } else if (brushEnabled) {
            if(e.cancelable) e.preventDefault();
            saveCanvasState();
            isPainting = true;
            brushStrokes.push({x: pos.x, y: pos.y, size: brushSize, color: brushColor});
            applyBrushDirect(pos.x, pos.y);
        } else {
            const clicked = findTextAtPoint(pos.x, pos.y);
            if (clicked) {
                if(e.cancelable) e.preventDefault();
                selectTextElement(clicked.id);
                saveCanvasState();
                isDraggingText = true;
                draggedTextId = clicked.id;
                dragStartX = pos.x - clicked.x;
                dragStartY = pos.y - clicked.y;
                $canvas.css('cursor', 'grabbing');
            } else {
                selectedTextId = null;
                $('#textToolbar').removeClass('active');
                renderCanvas();
            }
        }
    });

    $canvas.on('mousemove touchmove', function(e) {
        if (isInputFocused()) return;
        const pos = getCoordinates(e);

        if (isErasing && eraserEnabled) {
            if(e.cancelable) e.preventDefault();
            eraserMarks.push({x: pos.x, y: pos.y, size: eraserSize});
            applyEraserDirect(pos.x, pos.y);
        } else if (isPainting && brushEnabled) {
            if(e.cancelable) e.preventDefault();
            brushStrokes.push({x: pos.x, y: pos.y, size: brushSize, color: brushColor});
            applyBrushDirect(pos.x, pos.y);
        } else if (isDraggingText && draggedTextId) {
            if(e.cancelable) e.preventDefault();
            const el = textElements.find(t => t.id === draggedTextId);
            if (el) {
                el.x = Math.max(0, Math.min(canvas.width, pos.x - dragStartX));
                el.y = Math.max(0, Math.min(canvas.height, pos.y - dragStartY));
                renderCanvas();
            }
        } else if (!eraserEnabled && !brushEnabled && !isDraggingText && e.type === 'mousemove') {
            const hovered = findTextAtPoint(pos.x, pos.y);
            $canvas.css('cursor', hovered ? 'grab' : 'default');
        }
    });

    $canvas.on('mouseup mouseleave touchend touchcancel', function() {
        isErasing = false;
        isPainting = false;
        isDraggingText = false;
        draggedTextId = null;
        $canvas.css('cursor', '');
    });

    // ========== 7. CONTROL INTERFACE IMPLEMENTATIONS ==========
    $('#presetColors .color-circle').on('click', function() {
        $('#presetColors .color-circle').removeClass('active');
        $(this).addClass('active');
        currentColor = $(this).data('color');
        renderCanvas();
    });

    $('#applyColorBtn').on('click', function() {
        $('#presetColors .color-circle').removeClass('active');
        currentColor = $('#customColor').val();
        renderCanvas();
    });

    $('#threshold').on('input', function() {
        currentThreshold = parseInt($(this).val());
        $('#thresholdVal').text(currentThreshold);
        renderCanvas();
    });

    $('.size-btn').on('click', function() {
        $('.size-btn').removeClass('active');
        $(this).addClass('active');
        selectedSize = $(this).data('size');
        sizePriceAdj = parseFloat($(this).data('price-adj')) || 0;
        updatePriceDisplay();
    });

    $('#applyCustomSize').on('click', function() {
        let w = $('#customWidth').val();
        let h = $('#customHeight').val();
        if (w && h) {
            $('.size-btn').removeClass('active');
            selectedSize = `Custom (${w}x${h} cm)`;
            sizePriceAdj = 1500; // Flat additions pricing standard for custom specs
            updatePriceDisplay();
        }
    });

    // Quantity Controllers UI Adjusters
    $('#qtyMinus').on('click', function() {
        let val = parseInt($('#quantity').val()) || 1;
        if (val > 1) {
            $('#quantity').val(val - 1).trigger('change');
        }
    });

    $('#qtyPlus').on('click', function() {
        let val = parseInt($('#quantity').val()) || 1;
        let maxS = parseInt($('#quantity').attr('max')) || 999;
        if (val < maxS) {
            $('#quantity').val(val + 1).trigger('change');
        }
    });

    $('#quantity').on('change', function() {
        let val = parseInt($(this).val());
        let maxS = parseInt($(this).attr('max')) || 999;
        if (isNaN(val) || val < 1) $(this).val(1);
        if (val > maxS) $(this).val(maxS);
        updatePriceDisplay();
    });

    // Brush & Eraser Toggles UI
    $('#brushTool').on('click', function() {
        brushEnabled = !brushEnabled;
        eraserEnabled = false;
        selectedTextId = null;
        $('#textToolbar').removeClass('active');
        $(this).toggleClass('active', brushEnabled);
        $('#eraserTool').removeClass('active');
        renderCanvas();
    });

    $('#eraserTool').on('click', function() {
        eraserEnabled = !eraserEnabled;
        brushEnabled = false;
        selectedTextId = null;
        $('#textToolbar').removeClass('active');
        $(this).toggleClass('active', eraserEnabled);
        $('#brushTool').removeClass('active');
        renderCanvas();
    });

    $('#brushSize').on('input', function() {
        brushSize = parseInt($(this).val());
        $('#brushSizeVal').text(brushSize + 'px');
    });

    $('#eraserSize').on('input', function() {
        eraserSize = parseInt($(this).val());
        $('#eraserSizeVal').text(eraserSize + 'px');
    });

    $('#brushColor').on('input', function() {
        brushColor = $(this).val();
    });

    $('#clearEraserBtn').on('click', function() {
        if (eraserMarks.length > 0) {
            saveCanvasState();
            eraserMarks = [];
            renderCanvas();
        }
    });

    $('#undoBtn').on('click', function() {
        if (undoHistory.length === 0) return;
        const prev = undoHistory.pop();
        const restoreImg = new Image();
        restoreImg.onload = () => {
            ctx.clearRect(0,0,canvas.width,canvas.height);
            ctx.drawImage(restoreImg, 0, 0);
            originalImageData = ctx.getImageData(0, 0, canvas.width, canvas.height);
            brushStrokes = [];
            eraserMarks = [];
            renderCanvas();
        };
        restoreImg.src = prev;
    });

    // Text Elements Lifecycle API Hook
    $('#addTextBtn').on('click', function() {
        textIdCounter++;
        const t = new TextElement(textIdCounter);
        textElements.push(t);
        selectTextElement(t.id);
    });

    $('#textContent').on('input', function() {
        if (selectedTextId) {
            const el = textElements.find(t => t.id === selectedTextId);
            if (el) {
                el.text = $(this).val();
                renderCanvas();
            }
        }
    });

    $('#textFont, #textSize, #textColor').on('change input', function() {
        if (selectedTextId) {
            const el = textElements.find(t => t.id === selectedTextId);
            if (el) {
                el.font = $('#textFont').val();
                el.size = parseInt($('#textSize').val()) || 24;
                el.color = $('#textColor').val();
                renderCanvas();
            }
        }
    });

    $('#deleteTextBtn').on('click', function() {
        if (selectedTextId) {
            saveCanvasState();
            textElements = textElements.filter(t => t.id !== selectedTextId);
            selectedTextId = null;
            $('#textToolbar').removeClass('active');
            renderCanvas();
        }
    });

    $('#duplicateTextBtn').on('click', function() {
        if (selectedTextId) {
            const src = textElements.find(t => t.id === selectedTextId);
            if (!src) return;
            saveCanvasState();
            textIdCounter++;
            const t = new TextElement(textIdCounter);
            t.text = src.text + ' (copy)';
            t.font = src.font;
            t.color = src.color;
            t.size = src.size;
            t.x = Math.min(canvas.width, src.x + 35);
            t.y = Math.min(canvas.height, src.y + 35);
            textElements.push(t);
            selectTextElement(t.id);
        }
    });

    $('#resetBtn').on('click', function() {
        if (confirm("Reset all customizations back to original?")) {
            saveCanvasState();
            currentColor = '#ff0000';
            currentThreshold = 80;
            brushStrokes = [];
            eraserMarks = [];
            textElements = [];
            selectedTextId = null;
            
            $('#threshold').val(80);
            $('#thresholdVal').text('80');
            $('#textToolbar').removeClass('active');
            $('#brushTool, #eraserTool').removeClass('active');
            brushEnabled = false;
            eraserEnabled = false;
            
            renderCanvas();
        }
    });

    $('#downloadBtn').on('click', function() {
        const tempId = selectedTextId;
        selectedTextId = null; // Highlighting off for snapshots
        renderCanvas();

        const dataUrl = canvas.toDataURL('image/png');
        const link = document.createElement('a');
        link.download = `configured-variant-${<?php echo $product['id']; ?>}.png`;
        link.href = dataUrl;
        link.click();

        selectedTextId = tempId;
        renderCanvas();
    });

    // ========== 8. DYNAMIC E-COMMERCE ADAPTER LINK ==========
    $('#addToCartBtn').on('click', function() {
        const tempId = selectedTextId;
        selectedTextId = null;
        renderCanvas();

        const customSnapshot = canvas.toDataURL('image/jpeg', 0.85);
        selectedTextId = tempId;
        renderCanvas();

        const payload = {
            product_id: "<?php echo $product['id']; ?>",
            quantity: $('#quantity').val(),
            size: selectedSize,
            primary_color: currentColor,
            final_price: basePrice + sizePriceAdj,
            custom_image_data: customSnapshot 
        };

        $(this).prop('disabled', true).text('Processing Checkouts...');

        $.ajax({
            url: 'ajax/add-to-cart.php',
            method: 'POST',
            data: payload,
            dataType: 'json',
            success: function(response) {
                if(response.success) {
                    alert('Variant added successfully!');
                    if(typeof updateCartCount === 'function') updateCartCount(); 
                } else {
                    alert('Cart pipeline message: ' + (response.message || 'System mismatch state.'));
                }
            },
            error: function() {
                // If endpoint doesn't exist yet, save locally
                let offlineCart = JSON.parse(localStorage.getItem('cart') || '[]');
                offlineCart.push(payload);
                localStorage.setItem('cart', JSON.stringify(offlineCart));
                alert('Saved custom layout configuration variables to application memory pool.');
            },
            complete: function() {
                $('#addToCartBtn').prop('disabled', false).html('🛒 Add to Cart');
            }
        });
    });
});
 </script>

</body>
</html>