<?php
session_start();
include_once "config/connect.php";
include_once "util/function.php";

$contact = contact_us();
$slug = isset($_GET['slug']) ? mysqli_real_escape_string($conn, $_GET['slug']) : '';

if (empty($slug)) { header("Location: index.php"); exit; }

$query = "SELECT p.*, c.categories as category_name, sc.categories as subcategory_name 
          FROM products p 
          LEFT JOIN categories c ON p.pro_cate = c.cate_id 
          LEFT JOIN sub_categories sc ON p.pro_sub_cate = sc.id 
          WHERE p.slug_url = '$slug' AND p.status = 1";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 0) { header("Location: index.php"); exit; }
$product = mysqli_fetch_assoc($result);

$is_led_mirror = (
    stripos($product['pro_name'], 'mirror') !== false || 
    stripos($slug, 'mirror') !== false || 
    stripos($product['category_name'] ?? '', 'mirror') !== false || 
    stripos($product['subcategory_name'] ?? '', 'mirror') !== false
);

$is_led_name_plate = (
    !$is_led_mirror && (
        stripos($product['pro_name'], 'led') !== false || 
        stripos($product['pro_name'], 'neon') !== false || 
        stripos($slug, 'led') !== false || 
        stripos($slug, 'neon') !== false || 
        stripos($product['category_name'] ?? '', 'led') !== false || 
        stripos($product['subcategory_name'] ?? '', 'led') !== false
    )
);

$ec = [];
if (!empty($product['editor_config'])) { $ec = json_decode($product['editor_config'], true) ?? []; }
$ec_name_change = isset($ec['name_change']) ? (bool)$ec['name_change'] : true;
$ec_bg_color    = isset($ec['bg_color'])    ? (bool)$ec['bg_color']    : true;
$ec_brush       = isset($ec['brush'])       ? (bool)$ec['brush']       : true;
$ec_eraser      = isset($ec['eraser'])      ? (bool)$ec['eraser']      : true;
$ec_size        = isset($ec['size'])        ? (bool)$ec['size']        : true;
$ec_download    = isset($ec['download'])    ? (bool)$ec['download']    : true;
$ec_heading     = !empty($ec['heading'])    ? $ec['heading']           : 'Customize Your Name';

// 12-Color Palette
$ec_preset_colors = [
    '#000000' => 'Black', '#FFFFFF' => 'White', '#FFD700' => 'Golden',
    '#C0C0C0' => 'Silver', '#B76E79' => 'Rose Gold', '#FF0000' => 'Red',
    '#FFFF00' => 'Yellow', '#87CEEB' => 'Sky Blue', '#0000FF' => 'Blue',
    '#FF8C00' => 'Orange', '#008000' => 'Green', '#800080' => 'Purple'
];

$neon_palette = [
    '#FFFDD0' => 'Warm White', '#FFFF00' => 'Yellow', '#FFFFFF' => 'White',
    '#FFC0CB' => 'Pink', '#FF0000' => 'Red', '#87CEEB' => 'Sky Blue',
    '#00FF00' => 'Green', '#FF8C00' => 'Orange', '#800080' => 'Purple'
];

$default_base = $ec['default_base'] ?? 'white';
$show_text_colors = isset($ec['show_text_colors']) ? (bool)$ec['show_text_colors'] : true;

include_once(dirname(__FILE__).'/google_fonts_list.php');
$ec_fonts = !empty($ec['fonts']) ? $ec['fonts'] : array_keys($GOOGLE_FONTS);

$text_zones = [];
if (!empty($product['text_zones'])) { $text_zones = json_decode($product['text_zones'], true) ?? []; }
$text_zones_json = json_encode($text_zones);

// Default initial colors
$initial_flower_color = ($is_led_mirror || $is_led_name_plate) ? '#FFD700' : '#FFFFFF';
$initial_text_color   = (!empty($text_zones) && isset($text_zones[0]['color'])) ? $text_zones[0]['color'] : '#000000';

$size_options = [];
if (!empty($product['size_options'])) { 
    $size_options = json_decode($product['size_options'], true) ?? []; 
}
if (empty($size_options)) {
    $size_options = [
        ['enabled'=>true, 'label'=>'Standard Size', 'price_adj'=>0, 'dimensions'=>'16x12 Inch']
    ];
}
$enabled_sizes = array_values(array_filter($size_options, function($s) { return !empty($s['enabled']); }));
$single_size_obj = !empty($enabled_sizes) ? $enabled_sizes[0] : ['label'=>'Standard Size', 'price_adj'=>0, 'dimensions'=>'16x12 Inch'];
$single_label = $single_size_obj['label'] ?? 'Standard Size';
$single_dim = $single_size_obj['dimensions'] ?? '16x12 Inch';
if (!empty($single_dim) && stripos($single_dim, 'inch') === false) { $single_dim .= ' Inch'; }

$product_image = '';
if (!empty($product['pro_img'])) { $images = explode(',', $product['pro_img']); $product_image = $images[0]; }

$has_text_zones = !empty($text_zones);
$show_neon_colors = ($ec_bg_color && !$has_text_zones);
?>
<!doctype html>
<html class="no-js" lang="zxx">
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title><?php echo !empty($product['meta_title']) ? htmlspecialchars($product['meta_title']) : htmlspecialchars($product['pro_name']); ?> | Product Details</title>
    <meta name="description" content="<?php echo htmlspecialchars($product['meta_desc'] ?? ''); ?>">
    <meta name="keywords" content="<?php echo htmlspecialchars($product['meta_key'] ?? ''); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php include('link.php'); ?>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        .product-image-container { position:relative; overflow:hidden; border-radius:18px; background:#f8f9fa; display:flex; align-items:center; justify-content:center; min-height:500px; width:100%; box-shadow: 0 8px 30px rgba(0,0,0,0.08); border: 1px solid #e2e8f0; }
        .product-image-container img { max-width:100%; max-height:100%; object-fit:contain; border-radius:18px; position:relative; z-index:1; }
        .product-image-container canvas { position:absolute; top:0; left:0; width:100%; height:100%; object-fit:contain; z-index:2; cursor:crosshair; }
        
        /* MIRROR GLASS & TOUCH BUTTON */
        .mirror-glass-glare { position:absolute; top:0; left:0; width:100%; height:100%; z-index:5; pointer-events:none; background: linear-gradient(135deg, rgba(255,255,255,0.18) 0%, rgba(255,255,255,0.03) 30%, rgba(255,255,255,0) 50%, rgba(255,255,255,0.05) 75%, rgba(255,255,255,0.12) 100%); }
        .mirror-touch-sensor { position:absolute; bottom:24px; left:50%; transform:translateX(-50%); z-index:15; display:flex; flex-direction:column; align-items:center; justify-content:center; width:54px; height:54px; border-radius:50%; background:rgba(15, 23, 42, 0.75); border:2px solid rgba(255, 255, 255, 0.4); box-shadow: 0 0 15px rgba(255, 255, 255, 0.2); cursor:pointer; transition:all 0.3s; backdrop-filter:blur(8px); }
        .mirror-touch-sensor:hover { transform:translateX(-50%) scale(1.08); border-color:rgba(255, 255, 255, 0.8); }
        .mirror-touch-sensor .power-icon { width:22px; height:22px; fill:none; stroke:#ffffff; stroke-width:2.5; stroke-linecap:round; stroke-linejoin:round; transition:all 0.3s; }
        .mirror-touch-sensor .sensor-label { font-size:8px; font-weight:700; color:#ffffff; letter-spacing:0.8px; margin-top:2px; opacity:0.85; }
        .mirror-touch-sensor.active-blink { background:rgba(15, 23, 42, 0.9); border-color:#4ade80; box-shadow: 0 0 25px rgba(74, 222, 128, 0.65), inset 0 0 10px rgba(74, 222, 128, 0.4); }
        .mirror-touch-sensor.active-blink .power-icon { stroke:#4ade80; filter:drop-shadow(0 0 6px #4ade80); }
        .mirror-touch-sensor.active-blink .sensor-label { color:#4ade80; }

        .interactive-badge { position:absolute; top:14px; left:14px; z-index:10; background:rgba(15, 23, 42, 0.88); color:#ffffff; padding:6px 14px; border-radius:20px; font-size:11px; font-weight:600; letter-spacing:0.3px; backdrop-filter:blur(6px); pointer-events:none; box-shadow:0 4px 10px rgba(0,0,0,0.15); }
        
        .product-controls { background:#fff; border-radius:20px; box-shadow:0 12px 35px rgba(0,0,0,0.08); padding:30px; border:1px solid #e2e8f0; }
        .product-title { font-size:1.8rem; font-weight:700; margin-bottom:6px; color:#0f172a; }
        .product-price { font-size:1.8rem; font-weight:700; color:#e76f51; margin:10px 0 20px 0; }
        .product-price .old-price { font-size:1.05rem; color:#94a3b8; text-decoration:line-through; margin-left:10px; }
        .save-badge { background:#22c55e; color:#fff; padding:3px 10px; border-radius:20px; font-size:0.75rem; margin-left:8px; font-weight:600; }
        
        .section-title { font-size:0.85rem; font-weight:700; margin-bottom:10px; margin-top:22px; color:#475569; display:flex; align-items:center; gap:6px; text-transform:uppercase; letter-spacing:0.7px; }
        
        /* SLEEK PREMIUM SIZE CARD */
        .premium-single-size-btn { background: linear-gradient(145deg, #ffffff, #f8fafc); border: 2px solid #3b82f6; border-radius: 16px; padding: 16px 20px; display: flex; align-items: center; justify-content: space-between; gap: 15px; margin-bottom: 24px; box-shadow: 0 6px 20px rgba(59, 130, 246, 0.15); width: 100%; transition: transform 0.3s; }
        .premium-single-size-btn:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(59, 130, 246, 0.25); }
        .size-btn-left { display: flex; align-items: center; gap: 15px; }
        .size-icon-badge { width: 48px; height: 48px; border-radius: 12px; background: #3b82f6; display: flex; align-items: center; justify-content: center; font-size: 1.4rem; color: #fff; box-shadow: 0 4px 10px rgba(59, 130, 246, 0.3); }
        .size-btn-title { font-size: 1rem; font-weight: 700; color: #64748b; display: block; text-transform: uppercase; letter-spacing: 0.5px; }
        .size-btn-dimensions { font-size: 1.3rem; color: #0f172a; font-weight: 900; display: block; margin-top: 2px; }
        .size-status-badge { font-size: 0.8rem; font-weight: 800; color: #fff; background: #22c55e; padding: 6px 14px; border-radius: 20px; text-transform: uppercase; letter-spacing: 0.5px; box-shadow: 0 4px 12px rgba(34, 197, 94, 0.3); }
        
        /* WHITE & BLACK BASE TOGGLE */
        .base-toggle-wrapper { display: flex; background: #f1f5f9; padding: 5px; border-radius: 30px; border: 1px solid #cbd5e1; max-width: 280px; margin-bottom: 20px; }
        .base-toggle-btn { flex: 1; border: none; background: transparent; padding: 10px 18px; font-size: 12px; font-weight: 700; border-radius: 25px; cursor: pointer; transition: all 0.25s ease; text-transform: uppercase; color: #475569; letter-spacing: 0.5px; }
        .base-toggle-btn.active-white { background: #ffffff; color: #0f172a; box-shadow: 0 2px 6px rgba(0,0,0,0.08); }
        .base-toggle-btn.active-black { background: #0f172a; color: #ffffff; box-shadow: 0 2px 8px rgba(0,0,0,0.25); }

        /* GLOW TOGGLE BUTTONS (LED NAME PLATE) */
        .glow-toggle-wrapper { display: flex; gap: 12px; margin-bottom: 20px; flex-wrap: wrap; }
        .glow-toggle-btn { flex: 1; min-width: 140px; padding: 12px 16px; background: #f8fafc; border: 2px solid #cbd5e1; border-radius: 12px; font-weight: 700; color: #475569; cursor: pointer; transition: all 0.3s; display: flex; align-items: center; justify-content: center; gap: 8px; font-size: 0.9rem; }
        .glow-toggle-btn:hover { background: #f1f5f9; border-color: #94a3b8; }
        .glow-toggle-btn.active { background: #0f172a; border-color: #0f172a; color: #fff; box-shadow: 0 4px 15px rgba(15, 23, 42, 0.25); }
        
        /* COLOR SWATCHES */
        .tz-color-swatch { width:30px; height:30px; border-radius:50%; cursor:pointer; transition:all 0.2s; display:inline-block; box-shadow:0 2px 5px rgba(0,0,0,0.15); }
        .tz-color-swatch:hover { transform:scale(1.2); }
        .tz-color-swatch.active { border:3px solid #0f172a !important; transform:scale(1.15); box-shadow: 0 0 0 3px rgba(15,23,42,0.18); }
        .tz-color-swatches { display:flex; gap:10px; flex-wrap:wrap; align-items:center; margin-bottom:18px; }
        
        .btn-blink-neon { background: #f8fafc; border: 2px solid #cbd5e1; color: #334155; padding: 12px 24px; border-radius: 30px; font-weight: 700; font-size: 0.9rem; cursor: pointer; transition: all 0.3s; display: inline-flex; align-items: center; gap: 8px; }
        .btn-blink-neon.active { background: #0f172a; border-color: #0f172a; color: #fff; box-shadow: 0 0 18px rgba(15, 23, 42, 0.4); }
        
        /* MODERN TEXT ZONE CARD */
        .tz-card { background:#f8fafc; border:1.5px solid #e2e8f0; border-radius:14px; padding:18px; margin-bottom:14px; transition:all 0.2s; }
        .tz-card:focus-within, .tz-card.active-editing { border-color:#e76f51; background:#fffaf9; box-shadow:0 4px 15px rgba(231,111,81,0.08); }
        .tz-card-header { display:flex; align-items:center; justify-content:space-between; margin-bottom:10px; }
        .tz-card-title { font-size:14px; font-weight:700; color:#1e293b; }
        .tz-required-badge { background:#e74c3c; color:#fff; font-size:10px; padding:2px 8px; border-radius:10px; margin-left:6px; font-weight:600; }
        .tz-card textarea { width:100%; padding:12px 14px; border:1.5px solid #cbd5e1; border-radius:10px; font-size:14px; resize:vertical; min-height:55px; box-sizing:border-box; background:#fff; font-family:inherit; }
        .tz-card textarea:focus { border-color:#e76f51; outline:none; }
        
        /* SLEEK TEXT SIZE COUNTER */
        .tz-size-control { display:flex; align-items:center; justify-content:space-between; margin-top:12px; padding-top:12px; border-top:1px solid #e2e8f0; }
        .tz-size-control label { font-size:12px; font-weight:700; color:#475569; }
        .size-input-group { display:flex; align-items:center; gap:6px; }
        .tz-size-btn { width:34px; height:34px; border-radius:8px; border:1px solid #cbd5e1; background:#fff; color:#1e293b; font-size:1.15rem; font-weight:700; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:all 0.2s; }
        .tz-size-btn:hover { background:#e76f51; color:#fff; border-color:#e76f51; }
        .tz-size-display { width:65px; height:34px; text-align:center; border:1.5px solid #cbd5e1; border-radius:8px; font-size:13px; font-weight:700; background:#f1f5f9; color:#0f172a; pointer-events:none; }
        
        /* QUANTITY & CART BUTTONS */
        .quantity-selector { display:flex; align-items:center; gap:10px; margin-bottom:15px; }
        .quantity-btn { width:38px; height:38px; border-radius:8px; background:#f1f5f9; border:1px solid #cbd5e1; font-size:1.2rem; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:all 0.2s; }
        .quantity-btn:hover { background:#e76f51; color:#fff; border-color:#e76f51; }
        .quantity-input { width:60px; height:38px; text-align:center; border:1px solid #cbd5e1; border-radius:8px; font-size:1rem; font-weight:700; }
        
        .action-buttons { display:flex; gap:12px; margin-top:28px; flex-wrap:wrap; }
        .btn-cart { flex:2; min-width:160px; background:linear-gradient(135deg,#e76f51,#f4a261); color:#fff; border:none; padding:15px; border-radius:12px; font-weight:700; font-size:1rem; cursor:pointer; box-shadow:0 6px 18px rgba(231,111,81,0.25); transition:all 0.3s; }
        .btn-cart:hover { transform:translateY(-1px); box-shadow:0 8px 22px rgba(231,111,81,0.35); }
        .btn-outline { flex:1; min-width:120px; background:#fff; border:1.5px solid #cbd5e1; color:#475569; padding:15px; border-radius:12px; font-weight:700; font-size:0.9rem; cursor:pointer; text-align:center; transition:all 0.3s; }
        .btn-outline:hover { background:#f8fafc; border-color:#94a3b8; }
        
        .canvas-tools { display:flex; gap:8px; margin-top:14px; flex-wrap:wrap; align-items:center; }
        .canvas-tool-btn { padding:6px 14px; background:#f8f9fa; border:1px solid #ddd; border-radius:8px; cursor:pointer; font-size:0.85rem; font-weight:600; }
        .canvas-tool-btn.active { background:#e76f51; color:#fff; border-color:#e76f51; }
        .undo-btn { background:#64748b; color:#fff; border-color:#64748b; }
        
        .editing-hint { position:fixed; bottom:20px; left:50%; transform:translateX(-50%); background:rgba(15,23,42,0.95); color:#fff; padding:10px 24px; border-radius:30px; font-size:13px; font-weight:600; z-index:999; display:none; box-shadow:0 10px 25px rgba(0,0,0,0.3); }
    </style>
</head>
<body>
    <?php include('header.php'); ?>
    <main>
        <div class="breadcrumb__area theme-bg-1 p-relative z-index-11 pt-35 pb-35"></div>
        <section style="padding:40px 0;">
            <div class="container">
                <div class="row g-4">
                    <!-- LEFT COLUMN: CANVAS & IMAGE -->
                    <div class="col-lg-6">
                        <div class="product-image-container" id="imageContainer">
                            <?php if ($is_led_mirror): ?>
                            <div class="mirror-glass-glare"></div>
                            <div class="mirror-touch-sensor" id="mirrorTouchButton" title="Touch to Toggle Neon Blink">
                                <svg class="power-icon" viewBox="0 0 24 24">
                                    <path d="M12 2v10M18.36 6.64a9 9 0 1 1-12.73 0"></path>
                                </svg>
                                <span class="sensor-label">TOUCH</span>
                            </div>
                            <span class="interactive-badge">💡 Click Mirror Touch Button below to Toggle Neon Blink</span>
                            <?php elseif ($is_led_name_plate): ?>
                            <span class="interactive-badge">✨ Live LED Glow Name Plate Preview</span>
                            <?php else: ?>
                            <span class="interactive-badge">👆 Click & Drag Name on Image to Edit</span>
                            <?php endif; ?>
                            
                            <img src="<?= $site . 'admin/assets/img/uploads/' . $product_image ?>" id="productImage" alt="Product Image" crossorigin="anonymous">
                            <canvas id="colorCanvas"></canvas>
                        </div>
                        <div class="canvas-tools">
                            <?php if ($ec_brush): ?>
                            <button type="button" class="canvas-tool-btn" id="brushTool">🖌️ Brush</button>
                            <input type="range" id="brushSize" min="2" max="30" value="8" style="width:80px;"><span id="brushSizeVal" style="font-size:11px;">8px</span>
                            <input type="color" id="brushColor" value="#000000" style="width:26px;height:26px;border:none;cursor:pointer;">
                            <?php endif; ?>
                            <?php if ($ec_eraser): ?>
                            <button type="button" class="canvas-tool-btn" id="eraserTool">🧹 Eraser</button>
                            <input type="range" id="eraserSize" min="10" max="50" value="20" style="width:80px;"><span id="eraserSizeVal" style="font-size:11px;">20px</span>
                            <button type="button" class="canvas-tool-btn" id="clearEraserBtn">Clear</button>
                            <?php endif; ?>
                            <button type="button" class="canvas-tool-btn undo-btn" id="undoBtn">↩ Undo</button>
                        </div>
                        <div class="editing-hint" id="editingHint">✏️ Editing Name on Image: Type keyboard to write | ESC to finish</div>
                    </div>

                    <!-- RIGHT COLUMN: PRODUCT CONTROLS -->
                    <div class="col-lg-6">
                        <div class="product-controls">
                            <h1 class="product-title"><?php echo htmlspecialchars($product['pro_name']); ?></h1>
                            
                            <!-- 1. PRICE SECTION -->
                            <div class="product-price">₹ <span id="priceDisplay"><?php echo number_format($product['selling_price'], 2); ?></span>
                                <?php if($product['mrp'] > $product['selling_price']): ?>
                                <span class="old-price">₹ <?php echo number_format($product['mrp'], 2); ?></span>
                                <span class="save-badge">Save <?php echo round((($product['mrp'] - $product['selling_price']) / $product['mrp']) * 100); ?>%</span>
                                <?php endif; ?>
                            </div>
                            
                            <!-- 2. HIGH VISIBILITY PREMIUM SIZE CARD -->
                            <?php if ($ec_size): ?>
                            <div class="section-title">📏 SIZE SPECIFICATION (IN INCHES)</div>
                            <div class="premium-single-size-btn">
                                <div class="size-btn-left">
                                    <div>
                                        <span class="size-btn-title"><?php echo htmlspecialchars($single_label); ?></span>
                                        <span class="size-btn-dimensions"><?php echo htmlspecialchars($single_dim); ?></span>
                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>

                            <!-- ==================== CONDITION A: LED MIRROR CONTROLS ==================== -->
                            <?php if ($is_led_mirror): ?>
                            
                            <div class="section-title">💡 Neon Light Colors (Pick 1st Color)</div>
                            <div class="tz-color-swatches" id="neonColors1">
                                <?php foreach($neon_palette as $colorCode => $colorName): 
                                    $isActive = ($colorCode == $initial_flower_color) ? 'active' : '';
                                    $borderStyle = $isActive ? 'border:3px solid #0f172a;' : ($colorCode == '#FFFFFF' ? 'border:2px solid #cbd5e1;' : 'border:2px solid transparent;');
                                ?>
                                <span class="tz-color-swatch <?php echo $isActive; ?>" 
                                      data-color="<?php echo htmlspecialchars($colorCode); ?>" 
                                      style="background:<?php echo htmlspecialchars($colorCode); ?>; <?php echo $borderStyle; ?>" 
                                      title="<?php echo htmlspecialchars($colorName); ?>">
                                </span>
                                <?php endforeach; ?>
                            </div>

                            <div class="section-title">💡 Neon Light Colors 2 (Pick 2nd Color for Blinking)</div>
                            <div class="tz-color-swatches" id="neonColors2">
                                <?php foreach($neon_palette as $colorCode => $colorName): 
                                    $borderStyle = ($colorCode == '#FFFFFF' ? 'border:2px solid #cbd5e1;' : 'border:2px solid transparent;');
                                ?>
                                <span class="tz-color-swatch" 
                                      data-color="<?php echo htmlspecialchars($colorCode); ?>" 
                                      style="background:<?php echo htmlspecialchars($colorCode); ?>; <?php echo $borderStyle; ?>" 
                                      title="<?php echo htmlspecialchars($colorName); ?>">
                                </span>
                                <?php endforeach; ?>
                            </div>

                            <div style="margin: 20px 0;">
                                <button type="button" class="btn-blink-neon" id="blinkToggleBtn" disabled>⚡ Start Blink</button>
                                <span class="blink-status-badge" id="blinkStatusText"></span>
                            </div>

                            <!-- ==================== CONDITION B: LED NAME PLATE & NAME PLATE ==================== -->
                            <?php else: ?>

                            <!-- 3. WHITE & BLACK BASE BACKGROUND TOGGLE -->
                            <?php if ($ec_bg_color): ?>
                            <div class="section-title">🖼️ Design Base Background</div>
                            <div class="base-toggle-wrapper">
                                <button type="button" class="base-toggle-btn <?= $default_base == 'white' ? 'active-white' : '' ?>" id="whiteBaseBtn" onclick="toggleBaseBackground('white')">White Base</button>
                                <button type="button" class="base-toggle-btn <?= $default_base == 'black' ? 'active-black' : '' ?>" id="blackBaseBtn" onclick="toggleBaseBackground('black')">Black Base</button>
                            </div>
                            <?php endif; ?>

                            <!-- MANUAL SHADOW TOGGLES FOR LED NAME PLATE -->
                            <?php if ($is_led_name_plate): ?>
                            <div class="section-title">✨ LED Shadow Effects (Manual Control)</div>
                            <div class="glow-toggle-wrapper">
                                <button type="button" class="glow-toggle-btn" id="btnDesignShadow">🖼️ Design Shadow: OFF</button>
                                <button type="button" class="glow-toggle-btn" id="btnTextShadow">🔤 Text Shadow: OFF</button>
                            </div>
                            <?php endif; ?>

                            <!-- 4. FLOWER / ARTWORK DESIGN COLOUR -->
                            <?php if ($show_text_colors): ?>
                            <div class="section-title"><?php echo $is_led_name_plate ? '🎨 LED Neon Glow Colour (Artwork)' : '🎨 Flower & Border Design Colour'; ?></div>
                            <div class="tz-color-swatches" id="flowerDesignColors">
                                <?php foreach($ec_preset_colors as $colorCode => $colorName): 
                                    $isActive = ($colorCode == $initial_flower_color) ? 'active' : '';
                                    $borderStyle = $isActive ? 'border:3px solid #0f172a;' : ($colorCode == '#FFFFFF' ? 'border:2px solid #cbd5e1;' : 'border:2px solid transparent;');
                                ?>
                                <span class="tz-color-swatch <?php echo $isActive; ?>" 
                                      data-color="<?php echo htmlspecialchars($colorCode); ?>" 
                                      style="background:<?php echo htmlspecialchars($colorCode); ?>; <?php echo $borderStyle; ?>" 
                                      title="<?php echo htmlspecialchars($colorName); ?>">
                                </span>
                                <?php endforeach; ?>
                            </div>

                            <!-- 5. INDEPENDENT TEXT COLOUR VARIATION -->
                            <div class="section-title"><?php echo $is_led_name_plate ? '💡 LED Text Glow Colour' : '🔤 Text Colour Variation'; ?></div>
                            <div class="tz-color-swatches" id="textZoneColors">
                                <?php foreach($ec_preset_colors as $colorCode => $colorName): 
                                    $isActive = ($colorCode == $initial_text_color) ? 'active' : '';
                                    $borderStyle = $isActive ? 'border:3px solid #0f172a;' : ($colorCode == '#FFFFFF' ? 'border:2px solid #cbd5e1;' : 'border:2px solid transparent;');
                                ?>
                                <span class="tz-color-swatch <?php echo $isActive; ?>" 
                                      data-color="<?php echo htmlspecialchars($colorCode); ?>" 
                                      style="background:<?php echo htmlspecialchars($colorCode); ?>; <?php echo $borderStyle; ?>" 
                                      title="<?php echo htmlspecialchars($colorName); ?>">
                                </span>
                                <?php endforeach; ?>
                            </div>
                            <?php endif; ?>

                            <?php endif; ?> <!-- END CONDITION A/B -->

                            <!-- 6. CUSTOMIZE YOUR NAME -->
                            <?php if ($has_text_zones): ?>
                            <div class="section-title">✏️ <?php echo htmlspecialchars($ec_heading); ?></div>
                            <div id="tzFieldsWrap">
                            <?php foreach($text_zones as $i => $zone): 
                                $zSize = $zone['size'] ?? 30;
                            ?>
                            <div class="tz-card" id="tz_card_<?php echo $i; ?>" data-zone-idx="<?php echo $i; ?>">
                                <div class="tz-card-header">
                                    <span class="tz-card-title"><?php echo htmlspecialchars($zone['label'] ?? 'Text '.($i+1)); ?><?php if(!empty($zone['required'])): ?><span class="tz-required-badge">Required</span><?php endif; ?></span>
                                    <?php if(!empty($zone['maxLen'])): ?><span class="tz-char-limit">Max: <?php echo intval($zone['maxLen']); ?> chars</span><?php endif; ?>
                                </div>
                                <textarea id="tz_input_<?php echo $i; ?>" data-zone-idx="<?php echo $i; ?>" placeholder="<?php echo htmlspecialchars($zone['defaultText'] ?? 'Enter your text...'); ?>" maxlength="<?php echo $zone['maxLen'] ?? ''; ?>" oninput="tzFieldChanged(<?php echo $i; ?>, this.value)"></textarea>
                                <?php if(!empty($zone['maxLen'])): ?><div class="tz-char-count"><span id="tz_cnt_<?php echo $i; ?>">0</span>/<?php echo intval($zone['maxLen']); ?></div><?php endif; ?>
                                
                                <div class="tz-size-control">
                                    <label for="tz_size_val_<?php echo $i; ?>">Text Font Size</label>
                                    <div class="size-input-group">
                                        <button type="button" class="tz-size-btn" onclick="adjustTextSize(<?php echo $i; ?>, -2)">−</button>
                                        <!-- VISIBLE FONT SIZE (px) FIELD -->
                                        <input type="text" id="tz_size_display_<?php echo $i; ?>" class="tz-size-display" value="<?php echo $zSize; ?>px" readonly>
                                        <input type="hidden" id="tz_size_<?php echo $i; ?>" value="<?php echo $zSize; ?>">
                                        <button type="button" class="tz-size-btn" onclick="adjustTextSize(<?php echo $i; ?>, 2)">+</button>
                                    </div>
                                </div>
                                <input type="hidden" id="tz_color_<?php echo $i; ?>" value="<?php echo htmlspecialchars($initial_text_color); ?>">
                            </div>
                            <?php endforeach; ?>
                            </div>
                            <?php endif; ?>
                            
                            <!-- 7. QUANTITY & CART BUTTONS -->
                            <div class="section-title">📦 Quantity</div>
                            <div class="quantity-selector">
                                <button type="button" class="quantity-btn" id="qtyMinus">−</button>
                                <input type="number" class="quantity-input" id="quantity" value="1" min="1" max="<?php echo $product['stock'] ?? 999; ?>" readonly>
                                <button type="button" class="quantity-btn" id="qtyPlus">+</button>
                            </div>

                            <div class="action-buttons">
                                <button type="button" class="btn-cart" id="addToCartBtn">🛒 Add to Cart</button>
                                <button type="button" class="btn-outline" id="resetBtn">🔄 Reset Design</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
    <?php include('footer.php'); ?>

<script>
$(function() {
    var ADMIN_TEXT_ZONES = <?php echo $text_zones_json; ?>;
    var HAS_ZONES = ADMIN_TEXT_ZONES && ADMIN_TEXT_ZONES.length > 0;
    var TOTAL_ZONES = ADMIN_TEXT_ZONES.length;
    var IS_LED_MIRROR = <?php echo $is_led_mirror ? 'true' : 'false'; ?>;
    var IS_LED_NAME_PLATE = <?php echo $is_led_name_plate ? 'true' : 'false'; ?>;
    
    var canvas = document.getElementById('colorCanvas');
    var ctx = canvas.getContext('2d', { willReadFrequently: true });
    var $img = $('#productImage');
    var MAX_TEXT_LINES = 5;
    var basePrice = <?php echo $product['selling_price']; ?>;
    var sizePriceAdj = <?php echo floatval($single_size_obj['price_adj'] ?? 0); ?>;
    var selectedSize = '<?php echo htmlspecialchars($single_label); ?>';
    var originalImageData = null;
    
    // Colors & States
    var currentColor = '<?php echo $initial_flower_color; ?>';
    var activeBaseBackground = '<?php echo $default_base; ?>'; 
    var globalTextColor = '<?php echo $initial_text_color; ?>';

    // Manual Glow States (LED Name Plate Only)
    var isDesignShadowActive = false;
    var isTextShadowActive = false;
    
    // LED Mirror Variables
    var currentThreshold = 80;
    var colorApplied     = !IS_LED_MIRROR;
    var firstNeonColor   = '<?php echo $initial_flower_color; ?>';
    var secondNeonColor  = '#FFFF00';
    var blinkTimer       = null;
    var blinkActive      = false;

    var eraserEnabled = false, brushEnabled = false, eraserSize = 20, brushSize = 8, brushColor = '#000000';
    var isErasing = false, isPainting = false;
    var eraserMarks = [], brushStrokes = [], textElements = [];
    var textIdCounter = 0;
    var undoHistory = [], MAX_UNDO = 15;
    var editingId = null, blinkInterval = null, showCursor = true;
    var cursorLine = 0, cursorCharPos = 0, cursorXPos = 0;
    var isDragging = false, dragTargetId = null;
    var dragStartX = 0, dragStartY = 0, dragOrigX = 0, dragOrigY = 0, hasMoved = false;

    function TextElement(id) {
        this.id=id; this.text='Your Text'; this.font='Arial'; this.color=globalTextColor;
        this.size=30; this.bold=false; this.italic=false; this.align='center';
        this.zoneIdx=-1; this.x=canvas.width/2; this.y=canvas.height/2;
    }

    // Toggle White/Black Base
    window.toggleBaseBackground = function(type) {
        if(IS_LED_MIRROR) return;
        activeBaseBackground = type;
        $('#whiteBaseBtn').toggleClass('active-white', type==='white');
        $('#blackBaseBtn').toggleClass('active-black', type==='black');
        R();
    };

    if(!IS_LED_MIRROR) {
        if(activeBaseBackground === 'white') {
            $('#whiteBaseBtn').addClass('active-white');
            $('#blackBaseBtn').removeClass('active-black');
        } else {
            $('#blackBaseBtn').addClass('active-black');
            $('#whiteBaseBtn').removeClass('active-white');
        }
    }

    // Toggle Manual Glow Features
    $('#btnDesignShadow').on('click', function() {
        isDesignShadowActive = !isDesignShadowActive;
        $(this).toggleClass('active', isDesignShadowActive);
        $(this).text(isDesignShadowActive ? '🖼️ Design Shadow: ON' : '🖼️ Design Shadow: OFF');
        R();
    });

    $('#btnTextShadow').on('click', function() {
        isTextShadowActive = !isTextShadowActive;
        $(this).toggleClass('active', isTextShadowActive);
        $(this).text(isTextShadowActive ? '🔤 Text Shadow: ON' : '🔤 Text Shadow: OFF');
        R();
    });

    function updatePrice() {
        var qty = parseInt($('#quantity').val()) || 1;
        var final = (basePrice + sizePriceAdj) * qty;
        $('#priceDisplay').text(final.toLocaleString('en-IN', {minimumFractionDigits:2, maximumFractionDigits:2}));
    }

    function L(s,m){ if(!s)return s; var l=s.split('\n'); return l.length>m?l.slice(0,m).join('\n'):s; }
    function H(h){ h=h.replace('#',''); return {r:parseInt(h.substring(0,2),16),g:parseInt(h.substring(2,4),16),b:parseInt(h.substring(4,6),16)}; }
    function S(){ if(undoHistory.length>=MAX_UNDO)undoHistory.shift(); undoHistory.push(canvas.toDataURL('image/jpeg',0.85)); }
    function IF(){ var e=document.activeElement; return e&&(e.tagName==='INPUT'||e.tagName==='TEXTAREA'||e.isContentEditable); }

    function setCursorFromClick(el,clickX,clickY){
        ctx.save(); var fs=(el.italic?'italic ':'')+(el.bold?'bold ':'normal')+' '+el.size+'px "'+el.font+'"';
        ctx.font=fs; ctx.textAlign=el.align||'center'; ctx.textBaseline='middle';
        var lines=el.text.split('\n'),lh=el.size*1.2; cursorLine=0;
        for(var i=0;i<lines.length;i++){if(clickY<=el.y+i*lh+lh/2||i===lines.length-1){cursorLine=i;break;}}
        var lt=lines[cursorLine]||'',lw=ctx.measureText(lt).width,lsx;
        if((el.align||'center')==='center')lsx=el.x-lw/2;else if((el.align||'center')==='right')lsx=el.x-lw;else lsx=el.x;
        cursorCharPos=lt.length; for(var j=0;j<=lt.length;j++){if(clickX<lsx+ctx.measureText(lt.substring(0,j)).width){cursorCharPos=j;break;}}
        cursorXPos=lsx+ctx.measureText(lt.substring(0,cursorCharPos)).width; ctx.restore();
    }

    function syncToTextarea(el){ 
        if(!el||el.zoneIdx<0)return; 
        var ta=document.getElementById('tz_input_'+el.zoneIdx); 
        if(ta){
            ta.value=el.text;
            var cnt=document.getElementById('tz_cnt_'+el.zoneIdx);
            if(cnt)cnt.textContent=el.text.length;
        } 
    }

    window.tzFieldChanged=function(i,v){
        v=L(v,MAX_TEXT_LINES); var inp=document.getElementById('tz_input_'+i); if(inp&&inp.value!==v)inp.value=v;
        var el=textElements.find(function(t){return t.zoneIdx===i;}); if(el){el.text=v;R();}
        var cnt=document.getElementById('tz_cnt_'+i); if(cnt)cnt.textContent=v.length;
    };

    window.tzStyleChanged=function(i,prop,val){
        var el=textElements.find(function(t){return t.zoneIdx===i;}); if(!el)return;
        el[prop]=val; 
        if(prop==='color'){
            var inp = document.getElementById('tz_color_'+i);
            if(inp) inp.value = val;
        }
        if(prop==='size'){
            var disp = document.getElementById('tz_size_display_' + i);
            if(disp) disp.value = val + 'px';
            var hid = document.getElementById('tz_size_' + i);
            if(hid) hid.value = val;
        }
        R();
    };

    window.adjustTextSize = function(i, delta) {
        var hid = document.getElementById('tz_size_' + i);
        if (!hid) return;
        var val = (parseInt(hid.value) || 30) + delta;
        val = Math.max(10, Math.min(150, val));
        hid.value = val;
        var disp = document.getElementById('tz_size_display_' + i);
        if (disp) disp.value = val + 'px';
        tzStyleChanged(i, 'size', val);
    };

    function updateAllTextColors(newColor) {
        globalTextColor = newColor;
        for (var i = 0; i < TOTAL_ZONES; i++) {
            tzStyleChanged(i, 'color', newColor);
        }
        R();
    }

    // ---------- SMART UNIVERSAL RENDERING ENGINE ----------
    function R(){
        if(!originalImageData) return;
        var w = canvas.width, h = canvas.height;
        ctx.clearRect(0,0,w,h);

        // ==================== CASE 1: LED MIRROR ====================
        if (IS_LED_MIRROR) {
            ctx.fillStyle = (activeBaseBackground === 'white') ? '#ffffff' : '#000000';
            ctx.fillRect(0, 0, w, h);

            var mask = document.createElement('canvas');
            mask.width = w; mask.height = h;
            var maskCtx = mask.getContext('2d');
            var maskData = maskCtx.createImageData(w, h);
            var orig = originalImageData.data;
            var rgb = colorApplied ? H(currentColor) : null;

            for (var i = 0; i < orig.length; i += 4) {
                var r = orig[i], g = orig[i+1], b = orig[i+2], a = orig[i+3];
                var lightness = (r + g + b) / 3;
                if (a > 0 && lightness <= currentThreshold) {
                    if (colorApplied && rgb) {
                        maskData.data[i] = rgb.r; maskData.data[i+1] = rgb.g; maskData.data[i+2] = rgb.b; maskData.data[i+3] = 255;
                    } else {
                        maskData.data[i] = r; maskData.data[i+1] = g; maskData.data[i+2] = b; maskData.data[i+3] = 255;
                    }
                } else {
                    maskData.data[i+3] = 0;
                }
            }
            maskCtx.putImageData(maskData, 0, 0);

            if (colorApplied) {
                ctx.save();
                ctx.globalCompositeOperation = 'lighter';
                var outerSteps = 20, outerMaxOffset = 15, outerAlpha = 0.03;
                for (var s = 0; s < outerSteps; s++) {
                    var angle = (s / outerSteps) * Math.PI * 2;
                    var dx = Math.cos(angle) * outerMaxOffset;
                    var dy = Math.sin(angle) * outerMaxOffset;
                    ctx.globalAlpha = outerAlpha;
                    ctx.drawImage(mask, dx, dy);
                }
                var innerSteps = 10, innerMaxOffset = 5, innerAlpha = 0.12;
                for (var s = 0; s < innerSteps; s++) {
                    var angle = (s / innerSteps) * Math.PI * 2;
                    var dx = Math.cos(angle) * innerMaxOffset;
                    var dy = Math.sin(angle) * innerMaxOffset;
                    ctx.globalAlpha = innerAlpha;
                    ctx.drawImage(mask, dx, dy);
                }
                ctx.globalAlpha = 1.0;
                ctx.restore();
            }

            ctx.drawImage(mask, 0, 0);
        }
        // ==================== CASE 2: NAME PLATE & LED NAME PLATE ====================
        else {
            // SMART CORNER DETECTION TO AVOID COLOR INVERSION
            var orig = originalImageData.data;
            var cornerR = orig[0], cornerG = orig[1], cornerB = orig[2], cornerA = orig[3];
            var bgLightness = (cornerR + cornerG + cornerB) / 3;
            
            var isBgTransparent = (cornerA < 50);
            var isBgWhite = (!isBgTransparent && bgLightness > 200);
            var isBgBlack = (!isBgTransparent && bgLightness < 50);

            // Fill Base Background
            var bgRgb = (activeBaseBackground === 'black') ? { r: 15, g: 23, b: 42 } : { r: 255, g: 255, b: 255 };
            ctx.fillStyle = (activeBaseBackground === 'black') ? '#0f172a' : '#ffffff';
            ctx.fillRect(0, 0, w, h);

            var imgData = ctx.createImageData(w, h);
            var p = imgData.data;
            var fgRgb = H(currentColor || '#FFD700');

            for (var i = 0; i < orig.length; i += 4) {
                var r = orig[i], g = orig[i+1], b = orig[i+2], a = orig[i+3];
                var isBackground = false;
                var inkAlpha = a; // Represents opacity of artwork

                // 1. Detect if current pixel is background
                if (isBgTransparent) {
                    if (a < 50) isBackground = true;
                } else if (isBgWhite) {
                    if (r > 200 && g > 200 && b > 200) {
                        isBackground = true;
                    } else {
                        // Extract dark artwork opacity from white background (Anti-aliasing fix)
                        inkAlpha = 255 - ((r + g + b) / 3); 
                    }
                } else if (isBgBlack) {
                    if (r < 50 && g < 50 && b < 50) {
                        isBackground = true;
                    } else {
                        // Extract bright artwork opacity from black background
                        inkAlpha = (r + g + b) / 3; 
                    }
                } else {
                    // Fallback
                    if (a < 50 || ((r+g+b)/3 < 100)) isBackground = true;
                }

                // 2. Apply Colors Correctly (No Inversion)
                if (isBackground) {
                    // Make transparent if shadow is active, else apply selected Base Board Color
                    if (isDesignShadowActive) {
                        p[i+3] = 0; 
                    } else {
                        p[i] = bgRgb.r; p[i+1] = bgRgb.g; p[i+2] = bgRgb.b; p[i+3] = 255;
                    }
                } else {
                    // Apply selected Artwork Color
                    if (isDesignShadowActive) {
                        p[i] = fgRgb.r; p[i+1] = fgRgb.g; p[i+2] = fgRgb.b; p[i+3] = inkAlpha;
                    } else {
                        // Smooth blend with background board to avoid rough pixels
                        var blend = inkAlpha / 255;
                        p[i]   = Math.round(fgRgb.r * blend + bgRgb.r * (1 - blend));
                        p[i+1] = Math.round(fgRgb.g * blend + bgRgb.g * (1 - blend));
                        p[i+2] = Math.round(fgRgb.b * blend + bgRgb.b * (1 - blend));
                        p[i+3] = 255;
                    }
                }
            }

            // Draw with Shadow if Active
            if (isDesignShadowActive) {
                var tempCanvas = document.createElement('canvas');
                tempCanvas.width = w; tempCanvas.height = h;
                tempCanvas.getContext('2d').putImageData(imgData, 0, 0);

                ctx.save();
                ctx.shadowColor = currentColor || '#FFD700';
                ctx.shadowOffsetX = 0;
                ctx.shadowOffsetY = 0;
                ctx.globalCompositeOperation = 'lighter';
                
                // Deep neon aura spread
                ctx.shadowBlur = 20;
                ctx.drawImage(tempCanvas, 0, 0);
                ctx.shadowBlur = 10;
                ctx.drawImage(tempCanvas, 0, 0);
                
                ctx.restore();
                ctx.drawImage(tempCanvas, 0, 0); // Solid crisp artwork on top
            } else {
                ctx.putImageData(imgData, 0, 0);
            }
        }

        // Draw brush strokes & eraser marks
        brushStrokes.forEach(function(s){ctx.save();ctx.fillStyle=s.color;ctx.beginPath();ctx.arc(s.x,s.y,s.size/2,0,Math.PI*2);ctx.fill();ctx.restore();});
        ctx.save();ctx.globalCompositeOperation='destination-out';eraserMarks.forEach(function(m){ctx.beginPath();ctx.arc(m.x,m.y,m.size/2,0,Math.PI*2);ctx.fill();});ctx.restore();
        
        // Draw Text Zones
        D();
    }

    // ---------- CRISP TEXT RENDERING (MANUAL SHADOW TOGGLE) ----------
    function D(){
        textElements.forEach(function(el){
            if(!el.text||el.text.trim()==='')return;
            var lines=el.text.split('\n'),lh=el.size*1.2;
            var fs=(el.italic?'italic ':'')+(el.bold?'bold ':'normal')+' '+el.size+'px "'+el.font+'"';
            ctx.save(); ctx.font=fs; ctx.fillStyle=el.color; ctx.textAlign=el.align||'center'; ctx.textBaseline='middle';
            
            // MANUAL TEXT SHADOW (CRISP TOP LAYER)
            if (isTextShadowActive) {
                var isDarkColor = (el.color === '#000000' || el.color.toLowerCase() === '#000');
                if (!isDarkColor) {
                    ctx.shadowColor = el.color;
                    ctx.shadowOffsetX = 0;
                    ctx.shadowOffsetY = 0;
                    ctx.globalCompositeOperation = 'lighter';
                    
                    ctx.shadowBlur = 20;
                    lines.forEach(function(l, i){ ctx.fillText(l, el.x, el.y + i * lh); });
                    ctx.shadowBlur = 8;
                    lines.forEach(function(l, i){ ctx.fillText(l, el.x, el.y + i * lh); });
                    ctx.globalCompositeOperation = 'source-over';
                }
            } 
            else if (!IS_LED_NAME_PLATE) {
                ctx.shadowColor='rgba(0,0,0,0.3)'; ctx.shadowBlur=2; ctx.shadowOffsetX=1; ctx.shadowOffsetY=1;
            }

            // Draw crisp solid text on top
            ctx.shadowColor = 'transparent';
            ctx.shadowBlur = 0;
            lines.forEach(function(l, i){ ctx.fillText(l, el.x, el.y + i * lh); });

            if(el.id===editingId&&showCursor){
                ctx.shadowColor='transparent';ctx.shadowBlur=0;
                var cy=el.y+cursorLine*lh;
                var cc=(el.color==='#FFFFFF'||el.color==='#ffffff')?'#000000':'#ffffff';
                ctx.fillStyle=cc;ctx.fillRect(cursorXPos-1.5,cy-el.size/2,3,el.size);
            }
            if(el.id===editingId){
                ctx.shadowColor='transparent';
                var m2=ctx.measureText(el.text),tw2=m2.width;
                var bx=el.x-tw2/2-8,by=el.y-lh/2-6;
                ctx.fillStyle='rgba(231,111,81,0.08)';ctx.fillRect(bx,by,tw2+16,(lines.length*lh)+12);
                ctx.strokeStyle='#e76f51';ctx.lineWidth=2;ctx.strokeRect(bx,by,tw2+16,(lines.length*lh)+12);
            }
            if(el.id===dragTargetId&&isDragging){
                ctx.shadowColor='transparent';
                var m3=ctx.measureText(el.text),tw3=m3.width;
                var bx3=el.x-tw3/2-10,by3=el.y-lh/2-8;
                ctx.strokeStyle='#f6c23e';ctx.lineWidth=2.5;ctx.setLineDash([5,3]);
                ctx.strokeRect(bx3,by3,tw3+20,(lines.length*lh)+16);ctx.setLineDash([]);
            }
            ctx.restore();
        });
    }

    function AB(x,y){ctx.save();ctx.fillStyle=brushColor;ctx.beginPath();ctx.arc(x,y,brushSize/2,0,Math.PI*2);ctx.fill();ctx.restore();}
    function AE(x,y){ctx.save();ctx.globalCompositeOperation='destination-out';ctx.beginPath();ctx.arc(x,y,eraserSize/2,0,Math.PI*2);ctx.fill();ctx.restore();}
    
    function FT(x,y){
        for(var i=textElements.length-1;i>=0;i--){
            var el=textElements[i],lh=el.size*1.2;ctx.save();
            var fs=(el.italic?'italic ':'')+(el.bold?'bold ':'normal')+' '+el.size+'px "'+el.font+'"';
            ctx.font=fs;ctx.textAlign=el.align||'center';
            var lines=el.text.split('\n'),mw=0;
            lines.forEach(function(l){var w=ctx.measureText(l).width;if(w>mw)mw=w;});
            ctx.restore();
            var pad=14,th=lines.length*lh;
            if(x>=el.x-mw/2-pad&&x<=el.x+mw/2+pad&&y>=el.y-lh/2-pad&&y<=el.y-lh/2+th+pad)return el;
        }
        return null;
    }

    var $c=$(canvas);
    function GP(e){var r=canvas.getBoundingClientRect(),sx=canvas.width/r.width,sy=canvas.height/r.height;var cx=e.clientX,cy=e.clientY;if(e.touches&&e.touches.length>0){cx=e.touches[0].clientX;cy=e.touches[0].clientY;}return{x:(cx-r.left)*sx,y:(cy-r.top)*sy};}

    $c.on('mousedown touchstart',function(e){
        if(IF()) return; e.preventDefault(); var p=GP(e);

        if (IS_LED_MIRROR) {
            var touchX = canvas.width * 0.5;
            var touchY = canvas.height * 0.86;
            var dist = Math.sqrt(Math.pow(p.x - touchX, 2) + Math.pow(p.y - touchY, 2));
            if (dist <= 30) {
                $('#blinkToggleBtn').trigger('click');
                return;
            }
        }

        if(eraserEnabled){S();isErasing=true;eraserMarks.push({x:p.x,y:p.y,size:eraserSize});AE(p.x,p.y);return;}
        if(brushEnabled){S();isPainting=true;brushStrokes.push({x:p.x,y:p.y,size:brushSize,color:brushColor});AB(p.x,p.y);return;}
        
        var hit=FT(p.x,p.y);
        if(hit){
            isDragging=true; dragTargetId=hit.id;
            dragStartX=p.x; dragStartY=p.y;
            dragOrigX=hit.x; dragOrigY=hit.y;
            hasMoved=false; $c.css('cursor','grabbing');
            R(); return;
        }

        if(editingId){
            var el=textElements.find(function(t){return t.id===editingId;});
            syncToTextarea(el);
            if(blinkInterval){clearInterval(blinkInterval);blinkInterval=null;}
            editingId=null;
            $('.tz-card').removeClass('active-editing');
            $('#editingHint').fadeOut(200);
            R();
        }
    });

    $c.on('mousemove touchmove',function(e){
        if(IF())return; var p=GP(e);
        if(isErasing&&eraserEnabled){e.preventDefault();eraserMarks.push({x:p.x,y:p.y,size:eraserSize});AE(p.x,p.y);return;}
        if(isPainting&&brushEnabled){e.preventDefault();brushStrokes.push({x:p.x,y:p.y,size:brushSize,color:brushColor});AB(p.x,p.y);return;}
        if(isDragging&&dragTargetId){
            e.preventDefault();
            var el=textElements.find(function(t){return t.id===dragTargetId;});
            if(el){
                var dx=p.x-dragStartX,dy=p.y-dragStartY;
                if(Math.abs(dx)>2||Math.abs(dy)>2) hasMoved=true;
                el.x=Math.max(20,Math.min(canvas.width-20,dragOrigX+dx));
                el.y=Math.max(20,Math.min(canvas.height-20,dragOrigY+dy));
                R();
            }
            return;
        }
        var hov=FT(p.x,p.y); 
        if(!isDragging){
            $c.css('cursor', hov ? 'grab' : (editingId ? 'text' : 'crosshair'));
        }
    });

    $c.on('mouseup mouseleave touchend touchcancel',function(){
        if(isErasing){isErasing=false;return;} if(isPainting){isPainting=false;return;}
        if(isDragging&&dragTargetId){
            var el=textElements.find(function(t){return t.id===dragTargetId;});
            if(hasMoved&&el){
                S();
            } else if(el&&!hasMoved){
                if(blinkInterval){clearInterval(blinkInterval);blinkInterval=null;}
                editingId=el.id;
                setCursorFromClick(el,el.x,el.y);
                showCursor=true;
                
                $('.tz-card').removeClass('active-editing');
                if(el.zoneIdx >= 0){
                    $('#tz_card_'+el.zoneIdx).addClass('active-editing');
                    var ta = document.getElementById('tz_input_'+el.zoneIdx);
                    if(ta) ta.focus();
                }

                blinkInterval=setInterval(function(){showCursor=!showCursor;if(editingId)R();},500);
                R();
                $('#editingHint').fadeIn(200);
            }
            isDragging=false; dragTargetId=null; hasMoved=false;
            $c.css('cursor',editingId?'text':'crosshair');
            R(); return;
        }
        isErasing=false;isPainting=false;isDragging=false;dragTargetId=null;hasMoved=false;
    });

    $(document).on('keydown', function(e) {
        if (!editingId) return;
        var el = textElements.find(function(t) { return t.id === editingId; });
        if (!el) return;

        var key = e.key;
        if (key === 'Escape') {
            syncToTextarea(el);
            if (blinkInterval) { clearInterval(blinkInterval); blinkInterval = null; }
            editingId = null;
            $('.tz-card').removeClass('active-editing');
            $('#editingHint').fadeOut(200);
            R();
            return;
        }

        if (key === 'Backspace') {
            e.preventDefault();
            if (el.text.length > 0) {
                var lines = el.text.split('\n');
                if (cursorCharPos > 0) {
                    var l = lines[cursorLine] || '';
                    lines[cursorLine] = l.substring(0, cursorCharPos - 1) + l.substring(cursorCharPos);
                    cursorCharPos--;
                } else if (cursorLine > 0) {
                    var pl = lines[cursorLine - 1] || '', cl = lines[cursorLine] || '';
                    cursorCharPos = pl.length;
                    lines[cursorLine - 1] = pl + cl;
                    lines.splice(cursorLine, 1);
                    cursorLine--;
                }
                el.text = lines.join('\n');
                R();
                syncToTextarea(el);
            }
            return;
        }

        if (key === 'Enter') {
            e.preventDefault();
            var lines = el.text.split('\n');
            if (lines.length < MAX_TEXT_LINES) {
                var l = lines[cursorLine] || '';
                var after = l.substring(cursorCharPos);
                lines[cursorLine] = l.substring(0, cursorCharPos);
                lines.splice(cursorLine + 1, 0, after);
                cursorLine++;
                cursorCharPos = 0;
                el.text = lines.join('\n');
                R();
                syncToTextarea(el);
            }
            return;
        }

        if (key.length === 1 && !e.ctrlKey && !e.metaKey && !e.altKey) {
            e.preventDefault();
            var lines = el.text.split('\n'), line = lines[cursorLine] || '';
            lines[cursorLine] = line.substring(0, cursorCharPos) + key + line.substring(cursorCharPos);
            el.text = lines.join('\n');
            cursorCharPos++;
            R();
            syncToTextarea(el);
        }
    });

    var nativeImg=new Image(); nativeImg.crossOrigin="anonymous"; nativeImg.src=$img.attr('src');
    nativeImg.onload=function(){
        canvas.width=nativeImg.naturalWidth||700;
        canvas.height=nativeImg.naturalHeight||700;
        ctx.drawImage(nativeImg,0,0,canvas.width,canvas.height);
        originalImageData=ctx.getImageData(0,0,canvas.width,canvas.height);
        if(HAS_ZONES){
            textElements=[];
            ADMIN_TEXT_ZONES.forEach(function(z,i){
                textIdCounter++;
                var t=new TextElement(textIdCounter);
                t.text=L(z.defaultText||'',MAX_TEXT_LINES);
                t.font=z.font||'Arial';
                t.color=globalTextColor;
                t.size=z.size||30;
                t.align=z.align||'center';
                t.x = (z.x !== undefined && z.x !== null) ? z.x : canvas.width/2;
                t.y = (z.y !== undefined && z.y !== null) ? z.y : canvas.height/2;
                t.zoneIdx=i;
                textElements.push(t);
                var ta=document.getElementById('tz_input_'+i);
                if(ta)ta.value=t.text;
                var sd=document.getElementById('tz_size_display_'+i);
                if(sd)sd.value=t.size+'px';
            });
            currentColor = (IS_LED_MIRROR || IS_LED_NAME_PLATE) ? '#FFFDD0' : '#FFD700';
        }
        R();
        $img.css('visibility','hidden');
    };

    function toggleNeonBlink() {
        if (!firstNeonColor)  firstNeonColor  = '#FFFDD0';
        if (!secondNeonColor) secondNeonColor = '#FFFF00';
        
        if (blinkActive) {
            clearInterval(blinkTimer);
            blinkTimer = null;
            blinkActive = false;
            $('#blinkToggleBtn').removeClass('active').html('⚡ Start Blink');
            $('#mirrorTouchButton').removeClass('active-blink');
            $('#blinkStatusText').text('');
            currentColor = firstNeonColor;
            colorApplied = true;
            R();
        } else {
            blinkActive = true;
            $('#blinkToggleBtn').addClass('active').html('⏸️ Stop Blink');
            $('#mirrorTouchButton').addClass('active-blink');
            $('#blinkStatusText').text('✨ Blinking Neon Effect Active');
            var toggle = false;
            blinkTimer = setInterval(function() {
                toggle = !toggle;
                currentColor = toggle ? secondNeonColor : firstNeonColor;
                colorApplied = true;
                R();
            }, 550);
        }
    }

    $('#blinkToggleBtn, #mirrorTouchButton').on('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        toggleNeonBlink();
    });

    $('#neonColors1').on('click', '.tz-color-swatch', function() {
        var c = $(this).data('color');
        $('#neonColors1 .tz-color-swatch').removeClass('active').each(function() {
            $(this).css('border-color', $(this).data('color') === '#FFFFFF' ? '#cbd5e1' : 'transparent');
        });
        $(this).addClass('active').css('border-color', '#0f172a');
        firstNeonColor = c;
        currentColor = firstNeonColor;
        colorApplied = true;
        R();
    });

    $('#neonColors2').on('click', '.tz-color-swatch', function() {
        var c = $(this).data('color');
        $('#neonColors2 .tz-color-swatch').removeClass('active').each(function() {
            $(this).css('border-color', $(this).data('color') === '#FFFFFF' ? '#cbd5e1' : 'transparent');
        });
        $(this).addClass('active').css('border-color', '#0f172a');
        secondNeonColor = c;
        currentColor = secondNeonColor;
        colorApplied = true;
        R();
    });

    $('#flowerDesignColors').on('click','.tz-color-swatch',function(){
        var c = $(this).data('color');
        $('#flowerDesignColors .tz-color-swatch').removeClass('active').each(function(){
            $(this).css('border-color', $(this).data('color')==='#FFFFFF'?'#cbd5e1':'transparent');
        });
        $(this).addClass('active').css('border-color','#0f172a');
        currentColor = c;
        R();
    });

    $('#textZoneColors').on('click','.tz-color-swatch',function(){
        var c = $(this).data('color');
        $('#textZoneColors .tz-color-swatch').removeClass('active').each(function(){
            $(this).css('border-color', $(this).data('color')==='#FFFFFF'?'#cbd5e1':'transparent');
        });
        $(this).addClass('active').css('border-color','#0f172a');
        updateAllTextColors(c);
    });

    $('#resetBtn').on('click', function(){
        if(!confirm('Reset design to default?')) return;
        if(blinkInterval){clearInterval(blinkInterval);blinkInterval=null;}
        if(blinkTimer){clearInterval(blinkTimer);blinkTimer=null;}
        editingId=null;
        $('.tz-card').removeClass('active-editing');
        $('#editingHint').fadeOut(200);
        S();
        
        if(IS_LED_MIRROR) {
            blinkActive = false;
            colorApplied = false;
            $('#blinkToggleBtn').removeClass('active').html('⚡ Start Blink');
            $('#mirrorTouchButton').removeClass('active-blink');
            $('#blinkStatusText').text('');
            firstNeonColor = '#FFFDD0';
            secondNeonColor = '#FFFF00';
            currentColor = firstNeonColor;
        } else {
            isDesignShadowActive = false;
            isTextShadowActive = false;
            $('#btnDesignShadow').removeClass('active').text('🖼️ Design Shadow: OFF');
            $('#btnTextShadow').removeClass('active').text('🔤 Text Shadow: OFF');
            currentColor='<?php echo $initial_flower_color; ?>';
            activeBaseBackground='<?php echo $default_base; ?>';
            toggleBaseBackground(activeBaseBackground);
        }

        brushStrokes=[];eraserMarks=[];undoHistory=[];
        
        globalTextColor = '<?php echo $initial_text_color; ?>';
        $('#flowerDesignColors .tz-color-swatch').removeClass('active').each(function(){
            $(this).css('border-color', $(this).data('color')==='#FFFFFF'?'#cbd5e1':'transparent');
        });
        $('#flowerDesignColors .tz-color-swatch[data-color="'+currentColor+'"]').addClass('active').css('border-color','#0f172a');

        $('#textZoneColors .tz-color-swatch').removeClass('active').each(function(){
            $(this).css('border-color', $(this).data('color')==='#FFFFFF'?'#cbd5e1':'transparent');
        });
        $('#textZoneColors .tz-color-swatch[data-color="'+globalTextColor+'"]').addClass('active').css('border-color','#0f172a');

        if(HAS_ZONES){
            textElements=[];
            ADMIN_TEXT_ZONES.forEach(function(z,i){
                textIdCounter++;
                var t=new TextElement(textIdCounter);
                t.text=L(z.defaultText||'',MAX_TEXT_LINES);
                t.font=z.font||'Arial';
                t.color=globalTextColor;
                t.size=z.size||30;
                t.align=z.align||'center';
                t.x = (z.x !== undefined && z.x !== null) ? z.x : canvas.width/2;
                t.y = (z.y !== undefined && z.y !== null) ? z.y : canvas.height/2;
                t.zoneIdx=i;
                textElements.push(t);
                var ta=document.getElementById('tz_input_'+i);
                if(ta)ta.value=t.text;
                var sd=document.getElementById('tz_size_display_'+i);
                if(sd)sd.value=t.size+'px';
            });
        } else {
            textElements=[];
        }
        updatePrice();
        R();
    });

    $('#qtyMinus').on('click',function(){var v=parseInt($('#quantity').val())||1;if(v>1){$('#quantity').val(v-1);updatePrice();}});
    $('#qtyPlus').on('click',function(){var v=parseInt($('#quantity').val())||1;var m=parseInt($('#quantity').attr('max'))||999;if(v<m){$('#quantity').val(v+1);updatePrice();}});
    $('#quantity').on('change',function(){updatePrice();});
    $('#clearEraserBtn').on('click',function(){if(eraserMarks.length>0){S();eraserMarks=[];R();}});
    $('#undoBtn').on('click',function(){
        if(undoHistory.length===0)return;
        var prev=undoHistory.pop();
        var ri=new Image();
        ri.onload=function(){
            ctx.clearRect(0,0,canvas.width,canvas.height);
            ctx.drawImage(ri,0,0);
            originalImageData=ctx.getImageData(0,0,canvas.width,canvas.height);
            brushStrokes=[];eraserMarks=[];
            R();
        };
        ri.src=prev;
    });

    $('#addToCartBtn').on('click',function(){
        var $btn=$(this);
        if(editingId){
            var el=textElements.find(function(t){return t.id===editingId;});
            syncToTextarea(el);
            if(blinkInterval){clearInterval(blinkInterval);blinkInterval=null;}
            editingId=null;$('#editingHint').fadeOut(200);
        }
        R();
        var snap=canvas.toDataURL('image/jpeg',0.85);
        $btn.prop('disabled',true).text('Adding...');
        
        var shadowState = IS_LED_NAME_PLATE ? ` | DesignShadow:${isDesignShadowActive?'ON':'OFF'}, TextShadow:${isTextShadowActive?'ON':'OFF'}` : '';
        var colorString = IS_LED_MIRROR 
            ? 'Neon 1: ' + firstNeonColor + ' | Neon 2: ' + secondNeonColor + (blinkActive ? ' (Blinking)' : '')
            : currentColor + ' (Artwork) | ' + globalTextColor + ' (Text)' + shadowState;
            
        $.ajax({
            url:'ajax/add-to-cart.php',
            method:'POST',
            data:{
                product_id:"<?php echo $product['pro_id']; ?>",
                quantity:$('#quantity').val(),
                size:selectedSize,
                primary_color: colorString,
                background_base: IS_LED_MIRROR ? 'mirror' : activeBaseBackground,
                final_price:basePrice+sizePriceAdj,
                custom_image_data:snap
            },
            dataType:'json',
            timeout:10000,
            success:function(r){alert(r.success?'✅ Added to Cart!':'❌ '+(r.message||'Error'));},
            error:function(){alert('📦 Saved locally!');},
            complete:function(){$btn.prop('disabled',false).html('🛒 Add to Cart');}
        });
    });
});
</script>
</body>
</html>