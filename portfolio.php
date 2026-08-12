<?php
include_once "config/connect.php";
include_once "util/function.php";

$contact = contact_us();
$gallery = get_gallery();
?>
<!doctype html>
<html class="no-js" lang="zxx">

<head>
   <meta charset="utf-8">
   <meta http-equiv="x-ua-compatible" content="ie=edge">
   <title>Portfolio | <?= $contact['company_name'] ?></title>
   <meta name="description" content="">
   <meta name="viewport" content="width=device-width, initial-scale=1">

   <?php include('link.php') ?>
</head>

<body>

   <!-- preloader start -->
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
                     <h2 class="breadcrumb__title">Portfolio</h2>
                     <div class="breadcrumb__menu">
                        <nav>
                           <ul>
                              <li><span><a href="<?= $site ?>">Home</a></span></li>
                              <li><span>Portfolio</span></li>
                           </ul>
                        </nav>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <!-- Breadcrumb area start  -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.1.0/magnific-popup.min.css" />

      <section class="project-area theme-bg-4 section-space p-relative fix">
         <div class="container">
            <div class="row g-5">
               <?php
               foreach ($gallery as $g) {
                  ?>
                  <div class="col-xxl-4 col-xl-4 col-lg-4 col-md-6">
                     <div class="project-item">
                        <div class="project-thumb w-img p-relative">
                           <img src="<?= $g ?>" alt="Portfolio">
                           
                           <a class="gallery-zoom-trigger" href="<?= $g ?>">
                              <div class="zoom-overlay-icon" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: rgba(231, 111, 81, 0.9); color: white; width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center; opacity: 0; transition: all 0.3s; cursor: pointer; z-index: 5;">
                                 <i class="fa fa-zoom fa-magnifying-glass-plus" style="font-size: 1.2rem;"></i>
                              </div>
                           </a>
                        </div>
                      
                     </div>
                  </div>
               <?php } ?>

            </div>
            
            <div class="row">
               <div class="col-xxl-12">
                  <div class="pagination__wrapper mt-50">
                     <div class="bd-basic__pagination d-flex align-items-center justify-content-center">
                        <nav>
                           <ul>
                              <li><a href="#">1</a></li>
                              <li><a href="#">2</a></li>
                              <li><span class="current">3</span></li>
                              <li><a href="#"><i class="fa-regular fa-angle-right"></i></a></li>
                           </ul>
                        </nav>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </section>
      <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.1.0/jquery.magnific-popup.min.js"></script>

      <script>
      $(document).ready(function() {
          // CSS Fallback hover style for overlay icon injection safely via jQuery
          $('.project-thumb').hover(
              function() { $(this).find('.zoom-overlay-icon').style ? $(this).find('.zoom-overlay-icon').css('opacity', '1') : null; },
              function() { $(this).find('.zoom-overlay-icon').style ? $(this).find('.zoom-overlay-icon').css('opacity', '0') : null; }
          );

          // Initialize Magnific Popup Engine on Loop Grid
          $('.project-area').magnificPopup({
              delegate: '.gallery-zoom-trigger', // Target only zoom anchors elements
              type: 'image',
              gallery: {
                  enabled: true, // Allows user to slide left/right between cards inside page context
                  navigateByImgClick: true,
                  preload: [0,1]
              },
              image: {
                  tError: '<a href="%url%">The image #%curr%</a> could not be loaded.',
                  titleSrc: function(item) {
                      return item.el.attr('title') || 'Project Showcase Preview';
                  }
              },
              removalDelay: 300, // Smooth transition animation delay matrix
              mainClass: 'mfp-fade' // Custom fade styling token
          });
      });
      </script>

      <style>
      .mfp-fade.mfp-bg { opacity: 0; transition: all 0.3s ease-out; }
      .mfp-fade.mfp-bg.mfp-ready { opacity: 0.8; }
      .mfp-fade.mfp-bg.mfp-removing { opacity: 0; }
      .mfp-fade.mfp-wrap .mfp-content { opacity: 0; transition: all 0.3s ease-out; }
      .mfp-fade.mfp-wrap.mfp-ready .mfp-content { opacity: 1; }
      .mfp-fade.mfp-wrap.mfp-removing .mfp-content { opacity: 0; }
      .project-thumb:hover .zoom-overlay-icon { opacity: 1 !important; transform: translate(-50%, -50%) scale(1.1) !important; }
      </style>

   </main>
   <!-- Body main wrapper end -->

   <!-- Footer area start -->
   <?php include('footer.php') ?>
</body>


</html>