<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include_once "config/connect.php";
include_once "util/function.php";

$contact = contact_us();

// Fetch Optimized Data for the 3 Dynamic Sections
$led_mirrors = get_custom_products_by_type('mirror', 8);
$name_plates = get_custom_products_by_type('name_plate', 8);
$led_name_plates = get_custom_products_by_type('led_name_plate', 8);
?>
<!doctype html>
<html class="no-js" lang="zxx">
<head>
   <meta charset="utf-8">
   <meta http-equiv="x-ua-compatible" content="ie=edge">
   <title>HOME | <?= $contact['company_name'] ?? 'Digital Box' ?></title>
   <meta name="description" content="">
   <meta name="viewport" content="width=device-width, initial-scale=1">
   <?php include('link.php') ?>
   
   <style>
      /* ==== CSS FIX FOR UNIFORM PRODUCT CARD HEIGHTS ==== */
      .furniture__product {
         height: 100%;
         display: flex;
         flex-direction: column;
         background: #fff;
         border-radius: 12px;
         overflow: hidden;
         border: 1px solid #f1f5f9;
         transition: all 0.3s;
      }
      .furniture__product:hover {
         box-shadow: 0 10px 20px rgba(0,0,0,0.06);
         border-color: #e2e8f0;
      }
      .product-thumb {
         width: 100%;
         height: 250px; /* Fixed height for image container */
         display: flex;
         align-items: center;
         justify-content: center;
         background: #f8f9fa;
         position: relative;
      }
      .product-thumb img {
         max-width: 100%;
         max-height: 100%;
         object-fit: contain;
         padding: 15px;
      }
      .product-content {
         padding: 15px;
         flex-grow: 1;
         display: flex;
         flex-direction: column;
         justify-content: space-between;
      }
      .product-title {
         font-size: 16px;
         margin-bottom: 10px;
         font-weight: 700;
         display: -webkit-box;
         -webkit-line-clamp: 2; /* limits name to 2 lines */
         -webkit-box-orient: vertical;
         overflow: hidden;
      }
      /* ==== TOOLTIP ACTION BUTTONS ==== */
      .product-action-item {
         position: absolute;
         top: 15px;
         right: 10px;
         display: flex;
         flex-direction: column;
         gap: 8px;
         z-index: 5;
      }
      .product-action-btn {
         width: 40px;
         height: 40px;
         border-radius: 50%;
         background: white;
         border: 1px solid #e2e8f0;
         color: #2d3748;
         font-size: 16px;
         display: flex;
         align-items: center;
         justify-content: center;
         cursor: pointer;
         transition: all 0.3s;
         position: relative;
      }
      .product-action-btn:hover {
         background: #e76f51;
         color: white;
         border-color: #e76f51;
      }
      .product-tooltip {
         position: absolute;
         right: 110%;
         background: #333;
         color: white;
         padding: 4px 10px;
         border-radius: 4px;
         font-size: 12px;
         white-space: nowrap;
         opacity: 0;
         visibility: hidden;
         transition: all 0.3s;
      }
      .product-action-btn:hover .product-tooltip {
         opacity: 1;
         visibility: visible;
      }
   </style>
</head>

<body>
   <?php include('header.php') ?>
   
   <main>
      <!-- Banner area start -->
      <section class="banner-4 p-relative grocery-banner-area fix bg-image"
         data-background="assets/imgs/grocery/banner/bg.png" data-bg-color="#F8FBF0;">
         <div class="swiper banner-active-grocery">
            <div class="swiper-wrapper">
               <?php
               $banner = fetch_banner();
               foreach ($banner as $ban) {
                  ?>
                  <div class="swiper-slide">
                     <div class="banner-item-4 banner1 d-flex align-items-center"
                        style="background: url(<?= $site ?>admin/<?= $ban['banner_path'] ?>)">
                        <div class="container">
                           <div class="row g-5 align-self-center">
                              <div class="col-xxl-8 col-lg-6">
                                 <div class="banner-content-4 grocery__content">
                                    <span>Digital Box</span>
                                    <?= $ban['title'] ?>
                                    <div class="banner-btn-wrapper grocery__btn-group mt-50">
                                       <a class="solid-btn" href="<?= $site ?>product.php">Buy Now<span><i
                                                class="fa-regular fa-angle-right"></i></span></a>
                                    </div>
                                 </div>
                              </div>
                              <div class="col-xxl-4 col-lg-6">
                                 <div class="banner-thumb-wrapper-4 p-relative"></div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               <?php } ?>
            </div>
            <!-- If we need pagination -->
            <div class="banner-dot-inner">
               <div class="banner-dot"></div>
            </div>
         </div>
      </section>
      <!-- Banner area end -->

      <!-- Service area start -->
      <section class="furniture-service pt-100 pb-100">
         <div class="container">
            <div class="row g-4">
               <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6">
                  <div class="furniture-service__item">
                     <div class="fsr-icon">
                        <svg width="80" height="63" viewBox="0 0 80 63" fill="none" xmlns="http://www.w3.org/2000/svg">
                           <g clip-path="url(#clip0_210_55)">
                              <path d="..." fill="#B18B5E" />
                           </g>
                        </svg>
                     </div>
                     <div class="frs-content">
                        <h6>Free Delivery</h6>
                        <p>Free shipping on all order</p>
                     </div>
                  </div>
               </div>
               <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6">
                  <div class="furniture-service__item">
                     <div class="fsr-icon">
                        <svg width="60" height="61" viewBox="0 0 60 61" fill="none" xmlns="http://www.w3.org/2000/svg">
                           <g clip-path="url(#clip0_210_27)">
                              <path d="..." fill="#B18B5E" />
                           </g>
                        </svg>
                     </div>
                     <div class="frs-content">
                        <h6>Money Return</h6>
                        <p>Back guarantee under 7 day</p>
                     </div>
                  </div>
               </div>
               <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6">
                  <div class="furniture-service__item">
                     <div class="fsr-icon">
                        <svg width="64" height="63" viewBox="0 0 64 63" fill="none" xmlns="http://www.w3.org/2000/svg">
                           <path d="..." fill="#B18B5E" />
                        </svg>
                     </div>
                     <div class="frs-content">
                        <h6>Online Support 24/7</h6>
                        <p>Support online 24 hours a day</p>
                     </div>
                  </div>
               </div>
               <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6">
                  <div class="furniture-service__item">
                     <div class="fsr-icon">
                        <svg width="56" height="57" viewBox="0 0 56 57" fill="none" xmlns="http://www.w3.org/2000/svg">
                           <g clip-path="url(#clip0_210_11)">
                              <path d="..." fill="#B18B5E" />
                           </g>
                        </svg>
                     </div>
                     <div class="frs-content">
                        <h6>Reliable</h6>
                        <p>Trusted by 1000+ brands</p>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </section>
      <!-- Service area end -->

      <!-- Off area start -->
      <section class="furniture-off pb-100">
         <div class="container">
            <div class="row g-4">
               <div class="col-lg-6">
                  <a href="product.php" class="furniture-off__item bg-image d-block"
                     data-background="assets/imgs/bg/1.png"
                     style="box-shadow: 1px 1px 2px black, 0 0 25px #9100ff, 0 0 5px darkblue;">
                  </a>
               </div>
               <div class="col-lg-6">
                  <a href="product.php" class="furniture-off__item bg-image d-block"
                     data-background="assets/imgs/bg/2.png"
                     style="box-shadow: black 1px 1px 2px, rgb(0 184 255) 0px 0px 25px, darkblue 0px 0px 5px;">
                  </a>
               </div>
            </div>
         </div>
      </section>
      <!-- Off area end -->

      <!-- ================= SECTION 1: TOP SALE LED MIRRORS ================= -->
      <section class="discount-area p-relative section-space pt-0">
         <div class="container">
            <div class="section-title-wrapper-4 mb-40 text-center">
               <span class="section-subtitle-4 mb-10">top sale</span>
               <h2 class="section-title-4">Top Sale LED Mirrors</h2>
            </div>

            <div class="discount-main p-relative">
               <div class="discount-slider-navigation furniture__navigation">
                  <button type="button" class="discount-slider-button-prev">
                     <i class="fa-regular fa-angle-left"></i>
                  </button>
                  <button type="button" class="discount-slider-button-next">
                     <i class="fa-regular fa-angle-right"></i>
                  </button>
               </div>

               <div class="row align-items-center">
                  <div class="col-xxl-12">
                     <div class="swiper furuniture-active">
                        <div class="swiper-wrapper">
                           <?php foreach($led_mirrors as $row) { ?>
                           <div class="swiper-slide">
                              <div class="product-item furniture__product">
                                 <?php if($row['trending'] == 1){ ?>
                                 <div class="product-badge">
                                    <span class="product-trending">Top Sale</span>
                                 </div>
                                 <?php } ?>

                                 <div class="product-thumb theme-bg-2">
                                    <a href="product-details.php?slug=<?php echo $row['slug_url']; ?>">
                                     <img src="admin/assets/img/uploads/<?php echo $row['pro_img']; ?>" alt="">
                                    </a>
                                    <div class="product-action-item">
                                       <button type="button" class="product-action-btn addToCartBtn"
                                          data-id="<?php echo $row['id']; ?>"
                                          data-name="<?php echo $row['pro_name']; ?>"
                                          data-price="<?php echo $row['selling_price']; ?>"
                                          data-img="uploads/products/<?php echo $row['pro_img']; ?>">
                                          <i class="fas fa-shopping-cart"></i>
                                          <span class="product-tooltip">Add to Cart</span>
                                       </button>
                                       <button type="button" class="product-action-btn"
                                          onclick="window.location.href='product-details.php?slug=<?php echo $row['slug_url']; ?>'">
                                          <i class="fas fa-eye"></i>
                                          <span class="product-tooltip">Quick View</span>
                                       </button>
                                       <button type="button" class="product-action-btn wishlistBtn">
                                          <i class="far fa-heart"></i>
                                          <span class="product-tooltip">Add To Wishlist</span>
                                       </button>
                                    </div>
                                 </div>

                                 <div class="product-content">
                                    <h4 class="product-title">
                                       <a href="product-details.php?slug=<?php echo $row['slug_url']; ?>">
                                          <?php echo $row['pro_name']; ?>
                                       </a>
                                    </h4>
                                    <div class="user-rating">
                                       <i class="fal fa-star"></i><i class="fal fa-star"></i><i class="fal fa-star"></i><i class="fal fa-star"></i><i class="fal fa-star"></i>
                                    </div>
                                    <div class="product-price">
                                       <span class="product-new-price">₹ <?php echo number_format($row['selling_price'],2); ?></span>
                                       <?php if($row['mrp'] > $row['selling_price']): ?>
                                          <span class="old-price">₹ <?php echo number_format($row['mrp'],2); ?></span>
                                       <?php endif; ?>
                                    </div>
                                 </div>
                              </div>
                           </div>
                           <?php } ?>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </section>

      <!-- ================= SECTION 2: PREMIUM NAME PLATES ================= -->
      <section class="discount-area p-relative section-space pt-0">
         <div class="container">
            <div class="section-title-wrapper-4 mb-40 text-center">
               <span class="section-subtitle-4 mb-10">best sellers</span>
               <h2 class="section-title-4">Premium Name Plates</h2>
            </div>
            
            <div class="discount-main p-relative">
               <div class="discount-slider-navigation furniture__navigation">
                  <button type="button" class="discount-slider-button-prev"><i class="fa-regular fa-angle-left"></i></button>
                  <button type="button" class="discount-slider-button-next"><i class="fa-regular fa-angle-right"></i></button>
               </div>
               
               <div class="row align-items-center">
                  <div class="col-xxl-12">
                     <div class="swiper furuniture-active">
                        <div class="swiper-wrapper">
                           <?php foreach($name_plates as $row) { ?>
                           <div class="swiper-slide">
                              <div class="product-item furniture__product">
                                 <?php if($row['trending'] == 1){ ?>
                                 <div class="product-badge">
                                    <span class="product-trending">Popular</span>
                                 </div>
                                 <?php } ?>
                                 <div class="product-thumb theme-bg-2">
                                    <a href="product-details.php?slug=<?php echo $row['slug_url']; ?>">
                                       <img src="admin/assets/img/uploads/<?php echo $row['pro_img']; ?>" alt="">
                                    </a>
                                    <div class="product-action-item">
                                       <button type="button" class="product-action-btn addToCartBtn"
                                          data-id="<?php echo $row['id']; ?>"
                                          data-name="<?php echo $row['pro_name']; ?>"
                                          data-price="<?php echo $row['selling_price']; ?>"
                                          data-img="uploads/products/<?php echo $row['pro_img']; ?>">
                                          <i class="fas fa-shopping-cart"></i>
                                          <span class="product-tooltip">Add to Cart</span>
                                       </button>
                                       <button type="button" class="product-action-btn"
                                          onclick="window.location.href='product-details.php?slug=<?php echo $row['slug_url']; ?>'">
                                          <i class="fas fa-eye"></i>
                                          <span class="product-tooltip">Quick View</span>
                                       </button>
                                       <button type="button" class="product-action-btn wishlistBtn">
                                          <i class="far fa-heart"></i>
                                          <span class="product-tooltip">Add To Wishlist</span>
                                       </button>
                                    </div>
                                 </div>
                                 <div class="product-content">
                                    <h4 class="product-title"><a href="product-details.php?slug=<?php echo $row['slug_url']; ?>"><?php echo $row['pro_name']; ?></a></h4>
                                    <div class="user-rating">
                                       <i class="fal fa-star"></i><i class="fal fa-star"></i><i class="fal fa-star"></i><i class="fal fa-star"></i><i class="fal fa-star"></i>
                                    </div>
                                    <div class="product-price">
                                       <span class="product-new-price">₹ <?php echo number_format($row['selling_price'],2); ?></span>
                                    </div>
                                 </div>
                              </div>
                           </div>
                           <?php } ?>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </section>

      <!-- Ratting area start -->
      <section class="furniture-rating overflow-hidden theme-bg-3">
         <div class="row g-0 align-items-center">
            <div class="col-xl-6">
               <div class="furniture-rating__left-item">
                  <div class="furniture-ad__item frl-item bg-furniture">
                     <div class="fad-content">
                        <h6 class="text-white mb-20 text-uppercase">HOT DEAL on Premium Signage Solutions</h6>
                        <h2 class="text-capitalize text-white">Premium Signage at <br> Unbeatable Prices</h2>
                        <a class="border__btn-f mt-35 bg-white text-black" href="product.php">Buy Now<span><i
                                 class="fa-regular fa-angle-right"></i></span></a>
                     </div>
                  </div>
               </div>
            </div>
            <div class="col-md-6 col-12">
               <div class="video-container">
                  <video autoplay muted loop playsinline controls>
                     <source src="assets/imgs/video.mp4" type="video/mp4">
                     Your browser does not support the video tag.
                  </video>
               </div>
            </div>
         </div>
      </section>

      <!-- ================= SECTION 3: TRENDY LED NAME PLATES ================= -->
      <section class="fruniture-trendy section-space">
         <div class="container">
            <div class="furniture-trendy__header">
               <div class="section-title-wrapper-4 mb-40">
                  <span class="section-subtitle-4 mb-10">THIS MONTH</span>
                  <h2 class="section-title-4">Trendy LED Name Plates</h2>
               </div>
            </div>
            
            <div class="product__filter-tab">
               <div class="tab-content" id="nav-tabContent">
                  <div class="tab-pane fade active show" id="collection" role="tabpanel" aria-labelledby="collection-tab">
                     <div class="row g-4">
                        <?php foreach($led_name_plates as $row) { ?>
                        <div class="col-xxl-3 col-lg-3 col-md-4 col-sm-6 col-6">
                           <div class="product-item furniture__product">
                              <div class="product-thumb theme-bg-2">
                                 <a href="product-details.php?slug=<?php echo $row['slug_url']; ?>">
                                    <img src="admin/assets/img/uploads/<?php echo $row['pro_img']; ?>" alt="">
                                 </a>
                                 <div class="product-action-item">
                                    <button type="button" class="product-action-btn addToCartBtn"
                                       data-id="<?php echo $row['id']; ?>"
                                       data-name="<?php echo $row['pro_name']; ?>"
                                       data-price="<?php echo $row['selling_price']; ?>"
                                       data-img="uploads/products/<?php echo $row['pro_img']; ?>">
                                       <i class="fas fa-shopping-cart"></i>
                                       <span class="product-tooltip">Add to Cart</span>
                                    </button>
                                    <button type="button" class="product-action-btn"
                                       onclick="window.location.href='product-details.php?slug=<?php echo $row['slug_url']; ?>'">
                                       <i class="fas fa-eye"></i>
                                       <span class="product-tooltip">Quick View</span>
                                    </button>
                                    <button type="button" class="product-action-btn wishlistBtn">
                                       <i class="far fa-heart"></i>
                                       <span class="product-tooltip">Add To Wishlist</span>
                                    </button>
                                 </div>
                              </div>
                              <div class="product-content">
                                 <h4 class="product-title">
                                    <a href="product-details.php?slug=<?php echo $row['slug_url']; ?>"><?php echo $row['pro_name']; ?></a>
                                 </h4>
                                 <div class="user-rating">
                                    <i class="fal fa-star"></i><i class="fal fa-star"></i><i class="fal fa-star"></i><i class="fal fa-star"></i><i class="fal fa-star"></i>
                                 </div>
                                 <div class="product-price">
                                    <span class="product-new-price">₹ <?php echo number_format($row['selling_price'],2); ?></span>
                                 </div>
                              </div>
                           </div>
                        </div>
                        <?php } ?>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </section>

      <!-- Ad banner area start -->
      <section class="furniture-ad pb-100">
         <div class="container">
            <div class="row g-4">
               <div class="col-xxl-7 col-xl-6">
                  <div class="furniture-ad__item h-100 bg-image" data-background="assets/imgs/banner/small-banner.png">
                     <div class="fad-content">
                        <h6 class="text-white mb-20 text-uppercase">HOT DEAL on Custom LED & Neon Signs</h6>
                        <h2 class="text-capitalize text-white">Smart Designs. Bright Offers. <br> 30% Off</h2>
                        <a class="border__btn-f mt-35" href="product.php">Buy Now<span><i
                                 class="fa-regular fa-angle-right"></i></span></a>
                     </div>
                  </div>
               </div>
               <div class="col-xxl-5 col-xl-6">
                  <div class="furniture-ad__item  h-100 bg-image"
                     data-background="assets/imgs/furniture/ad/ad-timer.png">
                     <div class="fad-content fad-timer text-center">
                        <h6 class="text-white mb-20 text-uppercase">HOT DEAL furniture</h6>
                        <h2 class="text-capitalize text-white mb-30">Deals OF the Week</h2>
                        <div class="countdown-wrapper">
                           <ul>
                              <li><span id="days">24</span>days</li>
                              <li><span id="hours">1</span>hrs</li>
                              <li><span id="minutes">7</span>mins</li>
                              <li><span id="seconds">43</span>secs</li>
                           </ul>
                        </div>
                        <a class="border__btn-f mt-40" href="product.php">Buy Now<span><i
                                 class="fa-regular fa-angle-right"></i></span></a>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </section>

      <!-- Testiminial area start -->
      <section class="furniture-testimonial section-space bg-image"
         data-background="assets/imgs/furniture/testimonial/bg.jpg">
         <div class="container">
            <div class="section-title-wrapper-4 is-white mb-40 text-center">
               <span class="section-subtitle-4 mb-10">Testimonials</span>
               <h2 class="section-title-4">Client Feedback</h2>
            </div>
            <div class="swiper testimonial-active-3">
               <div class="swiper-wrapper">
                  <?php
                  $testimonial = testimonial();
                  foreach ($testimonial as $test) {
                     ?>
                     <div class="swiper-slide">
                        <div class="furniture-testimonial__item">
                           <div class="ft-head">
                              <div class="ft-info">
                                 <div class="fs-rating">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fal fa-star"></i>
                                 </div>
                                 <h5><?= $test['client_name'] ?></h5>
                                 <span><?= $test['client_title'] ?></span>
                              </div>
                           </div>
                           <p><?= $test['testimonial_text'] ?></p>
                        </div>
                     </div>
                  <?php } ?>
               </div>
            </div>
            <div class="navigation__wrapprer text-center">
               <div class="common-slider-navigation">
                  <button class="testimonial-button-prev"><i class="fa-regular fa-arrow-left"></i></button>
                  <button class="testimonial-button-next"><i class="fa-regular fa-arrow-right"></i></button>
               </div>
            </div>
         </div>
      </section>

      <!-- Blog area start -->
      <section class="blog-area theme-bg-2 section-space">
         <div class="container">
            <div class="row justify-content-center">
               <div class="col-xxl-4 col-xl-4 col-lg-4">
                  <div class="section-title-wrapper-4 text-center section-title-space">
                     <span class="section-subtitle-4 mb-10">Read blog</span>
                     <h2 class="section-title-4">Recent Blog</h2>
                  </div>
               </div>
            </div>
            <div class="row gy-5">
               <div class="col-xxl-6 col-xl-6 col-lg-6">
                  <div class="blog-item-4 furniture__blog-item">
                     <div class="blog-content-4">
                        <div class="blog-tag-wrapper mb-15">
                           <a class="blog-tag" href="#">Chair Design</a>
                        </div>
                        <div class="postbox__meta mb-15">
                           <span><a href="#">By Alex Manie</a></span>
                           <span>07 jan, 2024</span>
                        </div>
                        <h4 class="blog-title">
                           <a href="blog-details.html" class="text-capitalize">arrangement that's nearly perfect.</a>
                        </h4>
                        <a class="round-link" href="blog-details.html"><i class="fa-regular fa-angle-right"></i></a>
                     </div>
                     <div class="blog-item-thumb w-img">
                        <a href="blog-details.html">
                           <img src="assets/imgs/blog/1.png" alt="">
                        </a>
                     </div>
                  </div>
               </div>

               <div class="col-xxl-6 col-xl-6 col-lg-6">
                  <div class="blog-item-4 furniture__blog-item">
                     <div class="blog-content-4">
                        <div class="blog-tag-wrapper mb-15">
                           <a class="blog-tag" href="#">Sofa Design</a>
                        </div>
                        <div class="postbox__meta mb-15">
                           <span><a href="#">By Alex Manie</a></span>
                           <span>07 jan, 2024</span>
                        </div>
                        <h4 class="blog-title">
                           <a href="blog-details.html" class="text-capitalize">Eworkstation arrangement that's</a>
                        </h4>
                        <a class="round-link" href="blog-details.html"><i class="fa-regular fa-angle-right"></i></a>
                     </div>
                     <div class="blog-item-thumb-4 w-img">
                        <a href="blog-details.html">
                           <img src="assets/imgs/blog/2.png" alt="">
                        </a>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </section>

      <!-- Brand area start -->
      <div class="brand-area pt-100 pb-100">
         <div class="container">
            <div class="brand-grid border-0">
               <?php
               $brand = get_best_brand();
               foreach ($brand as $brands) {
                  ?>
                  <div class="brand-item border-0 p-0">
                     <div class="brand-thumb">
                        <img src="<?= $site ?>admin/<?= $brands['logo_path'] ?>" alt="">
                     </div>
                  </div>
               <?php } ?>
            </div>
         </div>
      </div>
   </main>
   
   <?php include('footer.php') ?>
</body>
</html>