<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include_once "config/connect.php";
include_once "util/function.php";

$slug = isset($_GET['slug']) ? trim($_GET['slug']) : '';

// ----------------- PAGINATION SETUP -----------------
$limit = 12;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) { $page = 1; }
$offset = ($page - 1) * $limit;

$page_title = "Products";
$meta_desc  = "";
$meta_key   = "";

$subcat_name = '';
if (!empty($slug)) {
    $stmt = $conn->prepare("SELECT categories, meta_title, meta_desc, meta_key FROM sub_categories WHERE slug_url = ?");
    $stmt->bind_param("s", $slug);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $subcat_name = $row['categories'];
        $page_title  = !empty($row['meta_title']) ? $row['meta_title'] : $subcat_name;
        $meta_desc   = $row['meta_desc'] ?? '';
        $meta_key    = $row['meta_key'] ?? '';
    }
    $stmt->close();
}

$total_products = 0;
$total_pages = 1;
if (!empty($slug)) {
    $count_sql = "SELECT COUNT(*) as total FROM products p
                  INNER JOIN sub_categories sc ON p.pro_sub_cate = sc.id
                  WHERE sc.slug_url = ? AND p.status = 1";
    $stmt = $conn->prepare($count_sql);
    $stmt->bind_param("s", $slug);
    $stmt->execute();
    $count_res = $stmt->get_result();
    if ($crow = $count_res->fetch_assoc()) {
        $total_products = (int)$crow['total'];
    }
    $stmt->close();
    $total_pages = ceil($total_products / $limit);
    if ($total_pages < 1) { $total_pages = 1; }
}

$products = [];
if (!empty($slug)) {
    $sql = "SELECT p.* FROM products p
            INNER JOIN sub_categories sc ON p.pro_sub_cate = sc.id
            WHERE sc.slug_url = ? 
              AND p.status = 1
            ORDER BY p.id DESC
            LIMIT ? OFFSET ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sii", $slug, $limit, $offset);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
    $stmt->close();
}

$all_fonts_used = [];
function collectFontsFromProduct($product) {
    $fonts = [];
    if (!empty($product['editor_config'])) {
        $config = json_decode($product['editor_config'], true);
        if (is_array($config) && !empty($config['fonts'])) {
            $fonts = array_merge($fonts, $config['fonts']);
        }
    }
    if (!empty($product['text_zones'])) {
        $zones = json_decode($product['text_zones'], true);
        if (is_array($zones)) {
            foreach ($zones as $zone) {
                if (!empty($zone['font'])) { $fonts[] = $zone['font']; }
            }
        }
    }
    return $fonts;
}
foreach ($products as $p) {
    $all_fonts_used = array_merge($all_fonts_used, collectFontsFromProduct($p));
}
$all_fonts_used = array_unique($all_fonts_used);
$system_fonts = ['Arial','Georgia','Impact','Verdana','Times New Roman','Tahoma','Courier New','Palatino','Garamond','Comic Sans MS','Lucida Console','Trebuchet MS'];
$fonts_to_load = array_diff($all_fonts_used, $system_fonts);

$google_fonts_link = '';
if (!empty($fonts_to_load)) {
    $families = array_map(function($f) {
        return 'family=' . urlencode($f) . ':wght@400;700';
    }, $fonts_to_load);
    $google_fonts_link = 'https://fonts.googleapis.com/css2?' . implode('&', $families) . '&display=swap';
}

function getProductPreviewData($product) {
    $data = [
        'image' => '',
        'has_customization' => false,
        'editor_config' => [],
        'text_zones' => [],
        'image_fx' => [],
        'preset_colors' => []
    ];
    
    $images = explode(',', $product['pro_img']);
    $data['image'] = !empty($images[0]) ? $images[0] : '';
    
    if (!empty($product['has_customization']) && $product['has_customization'] == 1) {
        $data['has_customization'] = true;
    }
    
    if (!empty($product['editor_config'])) {
        $config = json_decode($product['editor_config'], true);
        if (is_array($config) && !empty($config)) {
            $data['has_customization'] = true;
            $data['editor_config'] = $config;
            if (!empty($config['preset_colors'])) {
                $data['preset_colors'] = array_filter(array_map('trim', explode(',', $config['preset_colors'])));
            }
        }
    }
    
    if (!empty($product['text_zones'])) {
        $zones = json_decode($product['text_zones'], true);
        if (is_array($zones) && !empty($zones)) {
            $data['text_zones'] = $zones;
        }
    }
    
    if (!empty($product['image_fx'])) {
        $fx = json_decode($product['image_fx'], true);
        if (is_array($fx) && !empty($fx)) {
            $data['image_fx'] = $fx;
        }
    }
    
    return $data;
}
?>
<!doctype html>
<html class="no-js" lang="zxx">
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title><?php echo htmlspecialchars($page_title); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($meta_desc); ?>">
    <meta name="keywords" content="<?php echo htmlspecialchars($meta_key); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php include('link.php'); ?>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <?php if (!empty($google_fonts_link)): ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="<?php echo htmlspecialchars($google_fonts_link); ?>" rel="stylesheet">
    <?php endif; ?>
    <style>
        .breadcrumb__area { background-size: cover; background-position: center; }
        .product-grid-area { background: #f8f9fb; }
        .product-card { background: #fff; border-radius: 16px; overflow: hidden; transition: all 0.3s ease; position: relative; height: 100%; box-shadow: 0 8px 25px rgba(0,0,0,0.05); cursor: pointer; }
        .product-card:hover { transform: translateY(-8px); box-shadow: 0 20px 40px rgba(0,0,0,0.15); }
        .product-card a { text-decoration: none; color: inherit; display: block; }
        .product-canvas-wrapper { position: relative; width: 100%; height: 300px; overflow: hidden; background: #f5f5f5; display: flex; align-items: center; justify-content: center; }
        .product-canvas-wrapper img { max-width: 100%; max-height: 100%; object-fit: contain; position: relative; z-index: 1; transition: transform 0.4s ease; }
        .product-canvas-wrapper canvas { position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: contain; z-index: 2; }
        .product-card:hover .product-canvas-wrapper img { transform: scale(1.05); }
        .discount-badge { position: absolute; top: 12px; left: 12px; background: #e63946; color: #fff; font-size: 12px; padding: 5px 12px; border-radius: 20px; font-weight: 700; z-index: 10; box-shadow: 0 2px 8px rgba(230,57,70,0.3); }
        .custom-badge { position: absolute; top: 12px; right: 12px; background: linear-gradient(135deg, #667eea, #764ba2); color: #fff; font-size: 11px; padding: 5px 12px; border-radius: 20px; font-weight: 600; z-index: 10; box-shadow: 0 4px 12px rgba(102,126,234,0.4); animation: pulse 2s infinite; }
        @keyframes pulse { 0%, 100% { box-shadow: 0 4px 12px rgba(102,126,234,0.4); } 50% { box-shadow: 0 4px 20px rgba(102,126,234,0.7); } }
        .hover-overlay { position: absolute; bottom: 0; left: 0; right: 0; background: linear-gradient(to top, rgba(0,0,0,0.85), transparent); padding: 30px 15px 15px; z-index: 10; opacity: 0; transition: opacity 0.3s ease; text-align: center; }
        .product-card:hover .hover-overlay { opacity: 1; }
        .hover-overlay span { color: #fff; font-size: 13px; font-weight: 600; background: rgba(255,255,255,0.2); padding: 8px 18px; border-radius: 25px; backdrop-filter: blur(5px); }
        .product-content { padding: 15px; text-align: center; }
        .product-name { font-size: 15px; font-weight: 600; color: #1a1a2e; margin-bottom: 8px; line-height: 1.4; }
        .product-price { font-size: 17px; font-weight: 700; color: #e63946; margin-bottom: 12px; }
        .product-price .old-price { font-size: 12px; color: #999; text-decoration: line-through; margin-left: 6px; font-weight: 400; }
        .view-btn { display: inline-block; padding: 10px 20px; background: linear-gradient(135deg, #667eea, #764ba2); color: #fff; border-radius: 25px; font-size: 13px; font-weight: 600; transition: all 0.3s ease; }
        .view-btn:hover { background: linear-gradient(135deg, #764ba2, #667eea); transform: translateY(-2px); box-shadow: 0 5px 15px rgba(102,126,234,0.4); color: #fff; }
        .features-strip { padding: 8px 12px; background: linear-gradient(135deg, #f8f4ff, #ede9fe); border-top: 2px solid #d8b4fe; display: flex; align-items: center; justify-content: center; gap: 6px; flex-wrap: wrap; }
        .feature-tag { background: #fff; border: 1px solid #c4b5fd; color: #5b21b6; padding: 3px 8px; border-radius: 12px; font-size: 10px; font-weight: 500; }
        
        /* SLEEK PREMIUM PAGINATION CSS */
        .pagination-container { margin-top: 50px; display: flex; flex-direction: column; align-items: center; gap: 12px; }
        .pagination-info { font-size: 13px; font-weight: 600; color: #64748b; }
        .pagination-nav { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; justify-content: center; }
        .page-link-btn { display: inline-flex; align-items: center; justify-content: center; min-width: 40px; height: 40px; padding: 0 14px; border-radius: 10px; background: #fff; border: 1.5px solid #e2e8f0; color: #1e293b; font-size: 14px; font-weight: 700; text-decoration: none; transition: all 0.25s ease; box-shadow: 0 2px 6px rgba(0,0,0,0.03); }
        .page-link-btn:hover { background: #f8fafc; border-color: #667eea; color: #667eea; transform: translateY(-2px); }
        .page-link-btn.active { background: linear-gradient(135deg, #667eea, #764ba2); color: #fff; border-color: transparent; box-shadow: 0 6px 15px rgba(102,126,234,0.35); pointer-events: none; }
        .page-link-btn.disabled { opacity: 0.45; pointer-events: none; background: #f1f5f9; border-color: #e2e8f0; }
    </style>
</head>
<body>
    <?php include('header.php'); ?>
    <main>
        <div class="breadcrumb__area theme-bg-1 p-relative z-index-11 pt-35 pb-35">
            <div class="breadcrumb__thumb" data-background="assets/imgs/banner/page-bg.png"></div>
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xxl-12">
                        <div class="breadcrumb__wrapper text-center">
                            <h2 class="breadcrumb__title"><?php echo htmlspecialchars($page_title); ?></h2>
                            <div class="breadcrumb__menu">
                                <nav>
                                    <ul>
                                        <li><span><a href="index.php">Home</a></span></li>
                                        <li><span><?php echo htmlspecialchars($subcat_name ?: 'Products'); ?></span></li>
                                    </ul>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <section class="product-grid-area" style="padding: 40px 0;">
            <div class="container">
                <?php if (empty($products)): ?>
                    <div class="text-center py-5">
                        <div style="font-size: 60px; margin-bottom: 20px;">📦</div>
                        <h3>No Products Found</h3>
                        <p style="color: #888;">No products available in this category yet.</p>
                    </div>
                <?php else: ?>
                
                <!-- PRODUCT GRID -->
                <div class="row g-4">
                    <?php foreach ($products as $product): 
                        $previewData = getProductPreviewData($product);
                        $productId = 'p' . $product['id'];
                    ?>
                    <div class="col-lg-3 col-md-4 col-sm-6">
                        <div class="product-card">
                            <a href="product-details.php?slug=<?php echo urlencode($product['slug_url']); ?>">
                                <?php if ($product['mrp'] > $product['selling_price']): 
                                    $discount = round((($product['mrp'] - $product['selling_price']) / $product['mrp']) * 100);
                                ?>
                                <?php endif; ?>
                                <div class="product-canvas-wrapper">
                                    <img src="admin/assets/img/uploads/<?php echo htmlspecialchars($previewData['image']); ?>" 
                                         id="img_<?php echo $productId; ?>"
                                         alt="<?php echo htmlspecialchars($product['pro_name']); ?>"
                                         crossorigin="anonymous"
                                         loading="lazy">
                                    <canvas id="canvas_<?php echo $productId; ?>"></canvas>
                                </div>
                            </a>
                            <?php if ($previewData['has_customization'] && !empty($previewData['editor_config'])): ?>
                            <div class="features-strip">
                                <?php 
                                $cfg = $previewData['editor_config'];
                                ?>
                            </div>
                            <?php endif; ?>
                            <div class="product-content">
                                <h3 class="product-name"><?php echo htmlspecialchars($product['pro_name']); ?></h3>
                                <div class="product-price">
                                    ₹<?php echo number_format($product['selling_price'], 0); ?>
                                    <?php if ($product['mrp'] > $product['selling_price']): ?>
                                        <span class="old-price">₹<?php echo number_format($product['mrp'], 0); ?></span>
                                    <?php endif; ?>
                                </div>
                                <span class="view-btn"><?php echo $previewData['has_customization'] ? 'Customize Now' : 'View Details'; ?></span>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <!-- SLEEK MODERN PAGINATION CONTROLS -->
                <?php if ($total_pages > 1): 
                    $start_item = $offset + 1;
                    $end_item = min($offset + $limit, $total_products);
                    $encoded_slug = urlencode($slug);
                ?>
                <div class="pagination-container">
                    <div class="pagination-info">
                        Showing <?php echo $start_item; ?>–<?php echo $end_item; ?> of <?php echo $total_products; ?> Products
                    </div>
                    <div class="pagination-nav">
                        <!-- Prev Button -->
                        <a href="?slug=<?php echo $encoded_slug; ?>&page=<?php echo max(1, $page - 1); ?>" 
                           class="page-link-btn <?php echo ($page <= 1) ? 'disabled' : ''; ?>">
                           &laquo; Prev
                        </a>

                        <!-- Page Numbers -->
                        <?php for ($p = 1; $p <= $total_pages; $p++): ?>
                            <?php if ($p == $page): ?>
                                <span class="page-link-btn active"><?php echo $p; ?></span>
                            <?php elseif ($p == 1 || $p == $total_pages || ($p >= $page - 2 && $p <= $page + 2)): ?>
                                <a href="?slug=<?php echo $encoded_slug; ?>&page=<?php echo $p; ?>" class="page-link-btn">
                                    <?php echo $p; ?>
                                </a>
                            <?php elseif ($p == $page - 3 || $p == $page + 3): ?>
                                <span class="page-link-btn disabled">...</span>
                            <?php endif; ?>
                        <?php endfor; ?>

                        <!-- Next Button -->
                        <a href="?slug=<?php echo $encoded_slug; ?>&page=<?php echo min($total_pages, $page + 1); ?>" 
                           class="page-link-btn <?php echo ($page >= $total_pages) ? 'disabled' : ''; ?>">
                           Next &raquo;
                        </a>
                    </div>
                </div>
                <?php endif; ?>

                <?php endif; ?>
            </div>
        </section>
    </main>
    <?php include('footer.php'); ?>

    <script>
    $(function() {
        <?php foreach ($products as $product): 
            $previewData = getProductPreviewData($product);
            if (!$previewData['has_customization']) continue;
            $productId = 'p' . $product['id'];
            $imgFxJson = json_encode($previewData['image_fx']);
            $tzJson = json_encode($previewData['text_zones']);
        ?>
        (function() {
            var canvas = document.getElementById('canvas_<?php echo $productId; ?>');
            var img = document.getElementById('img_<?php echo $productId; ?>');
            if (!canvas || !img) return;

            var ctx = canvas.getContext('2d');
            var nativeImg = new Image();
            nativeImg.crossOrigin = 'anonymous';
            nativeImg.src = img.src;

            var IMAGE_FX = <?php echo $imgFxJson; ?>;
            var HAS_IMG_SHADOW = IMAGE_FX && IMAGE_FX.shadowEnabled;
            var TEXT_ZONES = <?php echo $tzJson; ?>;
            var HAS_TZ = TEXT_ZONES && TEXT_ZONES.length > 0;

            function hexToRgb(h) {
                h = h.replace('#', '');
                return {
                    r: parseInt(h.substring(0,2), 16),
                    g: parseInt(h.substring(2,4), 16),
                    b: parseInt(h.substring(4,6), 16)
                };
            }

            nativeImg.onload = function() {
                canvas.width = nativeImg.naturalWidth || 400;
                canvas.height = nativeImg.naturalHeight || 400;

                // 1. IMAGE BORDER SHADOW (no color change)
                if (HAS_IMG_SHADOW) {
                    ctx.save();
                    var sc = IMAGE_FX.shadowColor || '#000000';
                    var sb = IMAGE_FX.shadowBlur || 20;
                    var ss = IMAGE_FX.shadowSpread || 5;
                    var sox = IMAGE_FX.shadowOffX || 0;
                    var soy = IMAGE_FX.shadowOffY || 5;
                    var so = (IMAGE_FX.shadowOpacity || 60) / 100;
                    var srgb = hexToRgb(sc);
                    ctx.shadowColor = 'rgba(' + srgb.r + ',' + srgb.g + ',' + srgb.b + ',' + so + ')';
                    ctx.shadowBlur = sb;
                    ctx.shadowOffsetX = sox;
                    ctx.shadowOffsetY = soy;
                    ctx.drawImage(nativeImg, 0, 0, canvas.width, canvas.height);
                    if (ss > 0) {
                        for (var i = 1; i <= Math.ceil(ss / 2); i++) {
                            ctx.drawImage(nativeImg, 0, 0, canvas.width, canvas.height);
                        }
                    }
                    ctx.shadowColor = 'transparent';
                    ctx.shadowBlur = 0;
                    ctx.shadowOffsetX = 0;
                    ctx.shadowOffsetY = 0;
                    ctx.drawImage(nativeImg, 0, 0, canvas.width, canvas.height);
                    ctx.restore();
                } else {
                    ctx.drawImage(nativeImg, 0, 0, canvas.width, canvas.height);
                }

                // 2. TEXT ZONES WITH SHADOWS
                if (HAS_TZ) {
                    TEXT_ZONES.forEach(function(zone) {
                        var text = zone.defaultText || zone.label || 'Text';
                        var fontSize = zone.size || 30;
                        var fontColor = zone.color || '#ffffff';
                        var x = zone.x || canvas.width / 2;
                        var y = zone.y || canvas.height / 4;
                        var font = zone.font || 'Arial';
                        var bold = zone.bold ? 'bold ' : '';
                        var italic = zone.italic ? 'italic ' : '';
                        
                        ctx.save();
                        ctx.font = italic + bold + fontSize + 'px "' + font + '"';
                        ctx.fillStyle = fontColor;
                        ctx.textAlign = zone.align || 'center';
                        ctx.textBaseline = 'middle';

                        if (zone.shadowEnabled) {
                            var shC = zone.shadowColor || '#000000';
                            var shB = zone.shadowBlur || 8;
                            var shX = zone.shadowOffX || 2;
                            var shY = zone.shadowOffY || 2;
                            var shO = (zone.shadowOpacity || 80) / 100;
                            var sRgb = hexToRgb(shC);
                            ctx.shadowColor = 'rgba(' + sRgb.r + ',' + sRgb.g + ',' + sRgb.b + ',' + shO + ')';
                            ctx.shadowBlur = shB;
                            ctx.shadowOffsetX = shX;
                            ctx.shadowOffsetY = shY;
                        } else {
                            ctx.shadowColor = 'rgba(0,0,0,0.4)';
                            ctx.shadowBlur = 3;
                            ctx.shadowOffsetX = 1;
                            ctx.shadowOffsetY = 1;
                        }

                        var lines = text.split('\n');
                        var lh = fontSize * 1.2;
                        lines.forEach(function(line, idx) {
                            ctx.fillText(line, x, y + idx * lh);
                        });

                        ctx.restore();
                    });
                }

                img.style.display = 'none';
                canvas.style.display = 'block';
            };

            nativeImg.onerror = function() {
                console.log('Image load failed');
            };
        })();
        <?php endforeach; ?>
    });
    </script>
</body>
</html>