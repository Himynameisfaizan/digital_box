<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include_once "config/connect.php";
include_once "util/function.php";

$contact = contact_us();
// Explicitly fetch only required columns using optimized function
$featuredProducts = get_product(8);
?>
<!doctype html>
<html class="no-js" lang="zxx">

<head>
   <meta charset="utf-8">
   <meta http-equiv="x-ua-compatible" content="ie=edge">
   <title>HOME | <?= $contact['company_name'] ?></title>
   <meta name="description" content="">
   <meta name="viewport" content="width=device-width, initial-scale=1">
   <?php include('link.php') ?>
   <style>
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
/* Preloader ko force hide karein aur page instant show karein */
.preloader, #preloader, .loader {
   display: none !important;
   opacity: 0 !important;
   visibility: hidden !important;
}
body {
   overflow: auto !important;
}
   </style>
</head>

<body>
   <?php include('header.php') ?>
   <!-- Body main wrapper start -->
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
                        <!-- SVG Icon -->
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
                        <!-- SVG Icon -->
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
                        <!-- SVG Icon -->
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
                        <!-- SVG Icon -->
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
                  <a href="product-details.html" class="furniture-off__item bg-image d-block"
                     data-background="assets/imgs/bg/1.png"
                     style="box-shadow: 1px 1px 2px black, 0 0 25px #9100ff, 0 0 5px darkblue;">
                  </a>
               </div>
               <div class="col-lg-6">
                  <a href="product-details.html" class="furniture-off__item bg-image d-block"
                     data-background="assets/imgs/bg/2.png"
                     style="box-shadow: black 1px 1px 2px, rgb(0 184 255) 0px 0px 25px, darkblue 0px 0px 5px;">
                  </a>
               </div>
            </div>
         </div>
      </section>
      <!-- Off area end -->

      <!-- Top sale area start (OPTIMIZED SINGLE SECTION) -->
      <section class="discount-area p-relative section-space pt-0">
         <div class="container">
            <div class="section-title-wrapper-4 mb-40 text-center">
               <span class="section-subtitle-4 mb-10">top sale</span>
               <h2 class="section-title-4">Featured Product</h2>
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
                           <?php foreach ($featuredProducts as $row) { ?>
                              <div class="swiper-slide">
                                 <div class="product-item furniture__product">

                                    <!-- BADGE -->
                                    <?php if (!empty($row['trending']) && $row['trending'] == 1) { ?>
                                       <div class="product-badge">
                                          <span class="product-trending">Top Sale</span>
                                       </div>
                                    <?php } ?>

                                    <!-- IMAGE -->
                                    <div class="product-thumb theme-bg-2">
                                       <a href="product-details.php?slug=<?php echo $row['slug_url']; ?>">
                                          <img src="admin/assets/img/uploads/<?php echo $row['pro_img']; ?>" alt="">
                                       </a>

                                       <!-- ACTION BUTTONS -->
                                       <div class="product-action-item">
                                          <!-- ADD TO CART -->
                                          <button type="button" class="product-action-btn addToCartBtn"
                                             data-id="<?php echo $row['id']; ?>"
                                             data-name="<?php echo $row['pro_name']; ?>"
                                             data-price="<?php echo $row['selling_price']; ?>"
                                             data-img="uploads/products/<?php echo $row['pro_img']; ?>">
                                             🛒
                                             <span class="product-tooltip">Add to Cart</span>
                                          </button>

                                          <!-- QUICK VIEW -->
                                          <button type="button" class="product-action-btn"
                                             onclick="window.location.href='product-details.php?slug=<?php echo $row['slug_url']; ?>'">
                                             👁
                                             <span class="product-tooltip">Quick View</span>
                                          </button>

                                          <!-- WISHLIST -->
                                          <button type="button" class="product-action-btn">
                                             ❤
                                             <span class="product-tooltip">Add To Wishlist</span>
                                          </button>
                                       </div>
                                    </div>

                                    <!-- CONTENT -->
                                    <div class="product-content">
                                       <h4 class="product-title">
                                          <a href="product-details.php?slug=<?php echo $row['slug_url']; ?>">
                                             <?php echo $row['pro_name']; ?>
                                          </a>
                                       </h4>

                                       <div class="user-rating">
                                          <i class="fal fa-star"></i>
                                          <i class="fal fa-star"></i>
                                          <i class="fal fa-star"></i>
                                          <i class="fal fa-star"></i>
                                          <i class="fal fa-star"></i>
                                       </div>

                                       <div class="product-price">
                                          <span class="product-new-price">
                                             ₹ <?php echo number_format($row['selling_price'], 2); ?>
                                          </span>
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
      <!-- Top sale area end -->

      <!-- Ratting area start -->
      <section class="furniture-rating overflow-hidden theme-bg-3">
         <div class="row g-0 align-items-center">
            <div class="col-xl-6">
               <div class="furniture-rating__left-item">
                  <div class="furniture-ad__item frl-item bg-furniture">
                     <div class="fad-content">
                        <h6 class="text-white mb-20 text-uppercase">HOT DEAL on Premium Signage Solutions</h6>
                        <h2 class="text-capitalize text-white">Premium Signage at <br>Unbeatable Prices</h2>
                        <a class="border__btn-f mt-35 bg-white text-black" href="product-details.html">Buy Now<span><i
                                 class="fa-regular fa-angle-right"></i></span></a>
                     </div>
                  </div>
               </div>
            </div>
            <div class="col-md-6 col-12">
               <div class="video-container">
                  <video autoplay muted loop playsinline controls>
                     <source src="assets/imgs/video.mp4" type="video/mp4">
                  </video>
               </div>
            </div>
         </div>
      </section>
      <!-- Ratting area end -->

      <!-- Ad banner area start -->
      <section class="furniture-ad pb-100">
         <div class="container">
            <div class="row g-4">
               <div class="col-xxl-7 col-xl-6">
                  <div class="furniture-ad__item h-100 bg-image" data-background="assets/imgs/banner/small-banner.png">
                     <div class="fad-content">
                        <h6 class="text-white mb-20 text-uppercase">HOT DEAL on Custom LED & Neon Signs</h6>
                        <h2 class="text-capitalize text-white">Smart Designs. Bright Offers. <br> 30% Off</h2>
                        <a class="border__btn-f mt-35" href="product-details.html">Buy Now<span><i
                                 class="fa-regular fa-angle-right"></i></span></a>
                     </div>
                  </div>
               </div>
               <div class="col-xxl-5 col-xl-6">
                  <div class="furniture-ad__item h-100 bg-image"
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
                        <a class="border__btn-f mt-40" href="product-details.html">Buy Now<span><i
                                 class="fa-regular fa-angle-right"></i></span></a>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </section>
      <!-- Ad banner area end -->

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
      <!-- Testiminial area end -->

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
      <!-- Brand area end -->
   </main>
   <!-- Body main wrapper end -->
   <?php include('footer.php') ?>
</body>

</html>