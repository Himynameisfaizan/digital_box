<?php
include_once "config/connect.php";
include_once "util/function.php";

$contact = contact_us();

// Get policy slug from URL parameter
$slug = isset($_GET['slug']) ? mysqli_real_escape_string($conn, $_GET['slug']) : 'privacy-policy';

// Query to fetch the policy
$sql = "SELECT * FROM policies WHERE slug = '{$slug}' AND is_active = 1 LIMIT 1";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    $policy = mysqli_fetch_assoc($result);
} else {
    // If policy not found, show 404 or default content
    $policy = [
        'title' => 'Policy Not Found',
        'content' => '<div class="alert alert-warning">The requested policy could not be found.</div>',
        'meta_description' => '',
        'meta_keywords' => '',
        'policy_type' => '',
        'version' => '',
        'effective_date' => '',
        'last_updated_by' => ''
    ];
}

// For SEO purposes, you can also pass meta data to link.php if needed
$page_meta_description = $policy['meta_description'];
$page_meta_keywords = $policy['meta_keywords'];

?>
<!doctype html>
<html class="no-js" lang="zxx">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>
        <?= htmlspecialchars($policy['title']) ?> |
        <?= htmlspecialchars($contact['company_name']) ?>
    </title>

    <?php if (!empty($policy['meta_description'])): ?>
        <meta name="description" content="<?= htmlspecialchars($policy['meta_description']) ?>">
    <?php endif; ?>

    <?php if (!empty($policy['meta_keywords'])): ?>
        <meta name="keywords" content="<?= htmlspecialchars($policy['meta_keywords']) ?>">
    <?php endif; ?>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <?php include('link.php') ?>
</head>

<body>

    <?php include('header.php') ?>

    <!-- Body main wrapper start -->
    <main>

        <!-- Breadcrumb area start  -->
        <div class="breadcrumb__area theme-bg-1 p-relative z-index-11 pt-95 pb-95">
            <div class="breadcrumb__thumb" data-background="assets/imgs/bg/breadcrumb-bg.jpg"></div>
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xxl-12">
                        <div class="breadcrumb__wrapper text-center">
                            <h2 class="breadcrumb__title">
                                <?= htmlspecialchars($policy['title']) ?>
                            </h2>
                            <div class="breadcrumb__menu">
                                <nav>
                                    <ul>
                                        <li><span><a href="<?= $site ?>">Home</a></span></li>
                                        <li><span>
                                                <?= htmlspecialchars($policy['title']) ?>
                                            </span></li>
                                    </ul>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Breadcrumb area start  -->

        <!-- Cart area start  -->
        <div class="cart-area section-space">
            <div class="container">
                <?php if (!empty($policy['version']) || !empty($policy['effective_date'])): ?>
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="policy-meta-info text-muted small">
                                <?php if (!empty($policy['policy_type'])): ?>
                                    <span class="badge bg-secondary me-2">
                                        <?= htmlspecialchars($policy['policy_type']) ?>
                                    </span>
                                <?php endif; ?>

                                <?php if (!empty($policy['version'])): ?>
                                    <span class="me-3"><i class="fa fa-tag"></i> Version:
                                        <?= htmlspecialchars($policy['version']) ?>
                                    </span>
                                <?php endif; ?>

                                <?php if (!empty($policy['effective_date'])): ?>
                                    <span class="me-3"><i class="fa fa-calendar"></i> Effective:
                                        <?= date('F j, Y', strtotime($policy['effective_date'])) ?>
                                    </span>
                                <?php endif; ?>

                                <?php if (!empty($policy['last_updated_by'])): ?>
                                    <span><i class="fa fa-user"></i> Last Updated By:
                                        <?= htmlspecialchars($policy['last_updated_by']) ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="row">
                    <div class="col-12">
                        <?= $policy['content'] ?>
                    </div>
                </div>
            </div>
        </div>
        <!-- Cart area end  -->

    </main>
    <!-- Body main wrapper end -->

    <!-- Footer area start -->
    <?php include('footer.php') ?>
</body>

</html>