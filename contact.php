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
   <title>Contact | <?= $contact['company_name'] ?> </title>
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
                     <h2 class="breadcrumb__title">Contact</h2>
                     <div class="breadcrumb__menu">
                        <nav>
                           <ul>
                              <li><span><a href="<?= $site ?>">Home</a></span></li>
                              <li><span>Contact</span></li>
                           </ul>
                        </nav>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <!-- Breadcrumb area start  -->

      <!-- Contact area start -->
      <div class="contact-area section-space">
         <div class="container">
            <div class="row g-5">
               <div class="col-xxl-4 col-xl-4 col-lg-6">
                  <div class="contact-info-item text-center">
                     <div class="contact-info-icon">
                        <span><i class="fa-light fa-location-dot"></i></span>
                     </div>
                     <div class="contact-info-content">
                        <h4>Our Location</h4>
                        <p><a href="#"> <?= $contact['address'] ?></a></p>
                     </div>
                  </div>
               </div>
               <div class="col-xxl-4 col-xl-4 col-lg-6">
                  <div class="contact-info-item text-center">
                     <div class="contact-info-icon">
                        <span><i class="fa-light fa-envelope"></i></span>
                     </div>
                     <div class="contact-info-content">
                        <h4>Our Email Address</h4>
                        <span><a href="mailto:<?= $contact['email'] ?>"><?= $contact['email'] ?></a></span>
                        <span><a href="mailto:<?= $contact['contact_email'] ?>">
                              <?= $contact['contact_email'] ?>
                           </a></span>
                     </div>
                  </div>
               </div>
               <div class=" col-xxl-4 col-xl-4 col-lg-6">
                  <div class="contact-info-item text-center">
                     <div class="contact-info-icon">
                        <span><i class="fa-thin fa-phone"></i></span>
                     </div>
                     <div class="contact-info-content">
                        <h4>Contact Phone Number</h4>
                        <span><a href="mailto:91<?= $contact['phone'] ?>"><?= $contact['phone'] ?></a></span>
                        <span><a href="mailto:91<?= $contact['wp_number'] ?>"><?= $contact['wp_number'] ?></a></span>
                        <!-- 9366801220 -->
                     </div>
                  </div>
               </div>
            </div>
            <div class="contact-wrapper pt-80">
               <div class="row gy-50">
                  <div class="col-xxl-6 col-xl-6">
                     <div class="contact-map">
                        <iframe src="https://www.google.com/maps?q=Digital+Box,+Yamuna+Nagar&output=embed"></iframe>
                     </div>
                  </div>
                  <div class="col-xxl-6 col-xl-6">
                     <div class="contact-from">
                        <form action="<?= $site ?>process_contact.php" method="post">
                           <div class="row">
                              <div class="col-lg-6">
                                 <div class="contact__from-input">
                                    <input type="text" name="fname" placeholder="Full Name*">
                                 </div>
                              </div>
                              <div class="col-lg-6">
                                 <div class="contact__from-input">
                                    <input type="text" name="email" placeholder="Email Address*">
                                 </div>
                              </div>
                              <div class="col-lg-6">
                                 <div class="contact__from-input">
                                    <input type="tel" name="phone" placeholder="Phone Number">
                                 </div>
                              </div>
                              <div class="col-lg-6">
                                 <div class="contact__from-input">
                                    <input type="date">
                                 </div>
                              </div>
                              <div class="col-lg-6">
                                 <div class="contact__select mb-20">
                                    <select name="subject">
                                       <option value="0">Pediatric Clinic</option>
                                       <option value="2">DOGRIsis Clinic</option>
                                       <option value="3">Cardiac Clinic</option>
                                       <option value="1">Medical Pharmacy</option>
                                       <option value="1">Rehabilitation Therapy</option>
                                       <option value="1">Laryngological Clinic</option>
                                    </select>
                                 </div>
                              </div>
                              <div class="col-lg-6">
                                 <div class="contact__select mb-20">
                                    <select>
                                       <option value="0">Choose Doctor</option>
                                       <option value="2">Dr. Jalen Kothenbeutel</option>
                                       <option value="3">Dr. Jade Dayal</option>
                                       <option value="1">Dr. Zander Nishida</option>
                                       <option value="1">Dr. Mattie Tellers</option>
                                       <option value="1">Dr. Jade Dayal </option>
                                    </select>
                                 </div>
                              </div>
                              <div class="col-lg-12">
                                 <div class="contact__from-input">
                                    <textarea name="Message" placeholder="Your Message"></textarea>
                                 </div>
                              </div>
                              <div class="col-12">
                                 <div class="appointment__btn">
                                    <button class="fill-btn" type="submit">
                                       <span class="fill-btn-inner">
                                          <span class="fill-btn-normal">send now<i
                                                class="fa-regular fa-angle-right"></i></span>
                                          <span class="fill-btn-hover">send now<i
                                                class="fa-regular fa-angle-right"></i></span>
                                       </span>
                                    </button>
                                 </div>
                              </div>
                           </div>
                        </form>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <!-- Contact area end -->

   </main>
   <!-- Body main wrapper end -->


   <?php include('footer.php') ?>
</body>

</html>