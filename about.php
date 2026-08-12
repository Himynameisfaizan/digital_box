<?php
include_once "config/connect.php";
include_once "util/function.php";

$contact = contact_us();
?>
<!doctype html>
<html class="no-js" lang="zxx">

<head>
   <meta charset="utf-8">
   <meta http-equiv="x-ua-compatible" content="ie=edge">
   <title>About | <?= $contact['company_name'] ?></title>
   <meta name="description" content="">
   <meta name="viewport" content="width=device-width, initial-scale=1">

   <?php include('link.php') ?>
</head>

<body>

   <?php include('header.php') ?>
   <!-- Header area end -->

   <!-- Body main wrapper start -->
   <main>

      <!-- Breadcrumb area start  -->
      <div class="breadcrumb__area theme-bg-1 p-relative z-index-11 pt-95 pb-95">
         <div class="breadcrumb__thumb" data-background="assets/imgs/banner/page-bg.png"></div>
         <div class="container">
            <div class="row justify-content-center">
               <div class="col-xxl-12">
                  <div class="breadcrumb__wrapper text-center">
                     <h2 class="breadcrumb__title">About us</h2>
                     <div class="breadcrumb__menu">
                        <nav>
                           <ul>
                              <li><span><a href="<?= $site ?>">Home</a></span></li>
                              <li><span>About Us</span></li>
                           </ul>
                        </nav>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <!-- Breadcrumb area start  -->

      <!-- About area start -->
      <section class="about-area pt-120 pb-120">
         <div class="container">
            <?php
            $about = fetch_about();
            foreach ($about as $a) {
               ?>
               <div class="row g-4">
                  <div class="col-xxl-6 col-xl-6 col-lg-6">
                     <div class="wow  fadeInRight animated" data-wow-delay="0.3s">
                        <div class="mb-20">
                           <span class="mb-15 neon" style="color: #B18B5E;">WE DESIGN Neon Sign Boards</span>
                           <h3><?= $a['title'] ?></h3>
                        </div>
                        <p><?= $a['content'] ?></p>
                        <div class="bd-skill__progress mt-40 mb-60">
                           <div class="bd-progress__skill-item fix">
                              <h5>Furniture</h5>
                              <div class="progress">
                                 <div class="progress-bar wow slideInLeft" data-wow-duration="1s" data-wow-delay=".3s"
                                    role="progressbar" data-width="70%" aria-valuenow="25" aria-valuemin="0"
                                    aria-valuemax="100"
                                    style="width: 70%; visibility: visible; animation-duration: 1s; animation-delay: 0.3s; animation-name: slideInLeft;">
                                 </div>
                              </div>
                              <span class="progress-count">70%</span>
                           </div>
                           <div class="bd-progress__skill-item fix">
                              <h5>Handmade</h5>
                              <div class="progress">
                                 <div class="progress-bar neon wow slideInLeft" data-wow-duration="1s" data-wow-delay=".3s"
                                    role="progressbar" data-width="52%" aria-valuenow="25" aria-valuemin="0"
                                    aria-valuemax="100"
                                    style="width: 52%; visibility: visible; animation-duration: 1s; animation-delay: 0.3s; animation-name: slideInLeft;">
                                 </div>
                              </div>
                              <span class="progress-count ">52%</span>
                           </div>
                           <div class="bd-progress__skill-item fix">
                              <h5>Crafts</h5>
                              <div class="progress">
                                 <div class="progress-bar wow slideInLeft" data-wow-duration="1.5s" data-wow-delay=".3s"
                                    role="progressbar" data-width="80%" aria-valuenow="25" aria-valuemin="0"
                                    aria-valuemax="100"
                                    style="width: 80%; visibility: visible; animation-duration: 1s; animation-delay: 0.3s; animation-name: slideInLeft;">
                                 </div>
                              </div>
                              <span class="progress-count">80%</span>
                           </div>
                        </div>
                        <img class="w-100 hw-1" src="assets/imgs/about/2.png" alt="">
                     </div>
                  </div>
                  <div class="col-xxl-6 col-xl-6 col-lg-6">
                     <img class="w-100 pl-50 " src="<?= $site . "admin/" . $a['image'] ?>" alt="">
                  </div>
               </div>
            <?php } ?>
         </div>
      </section>
      <!-- About area end -->

      <!-- About video area start -->
      <div class="postbox__thumb postbox__video w-img p-relative">
         <a href="blog-details.html">
            <img src="assets/imgs/about/video-bg.png" alt="image">
         </a>
         <a href="https://www.youtube.com/shorts/OVyPRltGbaE" class="play-btn pulse-btn popup-video"><i
               class="fas fa-play"></i></a>
      </div>
      <!-- About video area end -->

      <!-- Support area start -->
      <section class="support-area section-space">
         <div class="container">
            <div class="row g-5">
               <div class="col-xxl-4 col-xl-4 col-lg-4 col-md-6">
                  <div class="support-item">
                     <div class="support-content">
                        <h3>Exclusive offers for you</h3>
                        <p>Get weekly deals, valuable health information and more.</p>
                        <a class="join-btn furniture-btn" href="<?= $site ?>login.php">sing up<span><i
                                 class="fa-regular fa-angle-right"></i></span></a>
                     </div>
                  </div>
               </div>
               <div class="col-xxl-4 col-xl-4 col-lg-4 col-md-6">
                  <div class="support-item is-light-yellow">
                     <div class="support-content">
                        <h3>Join Our Community</h3>
                        <p>Get weekly deals, valuable health information and more.</p>
                        <a class="join-btn furniture-btn" href="<?= $site ?>register.php">Join FREE now<span><i
                                 class="fa-regular fa-angle-right"></i></span></a>
                     </div>
                  </div>
               </div>
               <div class="col-xxl-4 col-xl-4 col-lg-4 col-md-6">
                  <div class="support-item is-pale-pink">
                     <div class="support-content">
                        <h3>Get our FREE app Now!</h3>
                        <p>Get weekly deals, valuable health information and more.</p>
                        <div class="mobile__app-download">
                           <a class="app__download" href="#">
                              <img src="assets/imgs/app/play-store.png" alt="image not found">
                           </a>
                           <a class="app__download" href="#">
                              <img src="assets/imgs/app/apple-store.png" alt="image not found">
                           </a>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </section>
      <!-- Support area end -->

   </main>
   <!-- Body main wrapper end -->

   <!-- Footer area start -->
   <?php include('footer.php') ?>
</body>

</html>