<?php
include_once "config/connect.php";
include_once "util/function.php";

$contact = contact_us();
$footer_logo = get_footer_logo();

?>
<!-- Footer area start -->
<footer class="footer-bg">
   <div class="footer-area pt-100 pb-20">
      <div class="footer-style-4">
         <div class="container">
            <div class="footer-grid-3">
               <div class="footer-widget-4">
                  <div class="footer-logo mb-35">
                     <a href="<?= $site ?>">
                        <img style="box-shadow: 1px 1px 2px #d33535, 0 0 25px #9100ff, 0 0 5px darkblue;"
                           src="<?= $site . $logo ?>" alt="<?= $contact['company_name'] ?>">
                     </a>
                  </div>

                  <p>It helps designers plan out where the content will sit, the content to be written and approved.
                  </p>
                  <div class="theme-social">
                     <a class="furniture-bg-hover" href="<?= $contact['facebook'] ?>"><i
                           class="fa-brands fa-facebook-f"></i></a>
                     <a class="furniture-bg-hover" href="<?= $contact['twitter'] ?>"><i
                           class="fa-brands fa-twitter"></i></a>
                     <a class="furniture-bg-hover" href="<?= $contact['linkdin'] ?>"><i
                           class="fa-brands fa-linkedin-in"></i></a>
                     <a class="furniture-bg-hover" href="<?= $contact['instagram'] ?>"><i
                           class="fa-brands fa-instagram"></i></a>
                  </div>
               </div>
               <div class="footer-widget-4">
                  <div class="footer-widget-title">
                     <h4>Services</h4>
                  </div>
                  <div class="footer-link">
                     <ul>
                        <li><a href="<?= $site ?>login.php">Log In</a></li>
                        <li><a href="<?= $site ?>wishlist.php">Wishlist</a></li>
                        <li><a href="<?= $site ?>return-policy/">Return Policy</a></li>
                        <li><a href="<?= $site ?>privacy-policy/">Privacy policy</a></li>
                        <li><a href="<?= $site ?>faq.php">Shopping FAQs</a></li>
                     </ul>
                  </div>
               </div>
               <div class="footer-widget-4">
                  <div class="footer-widget-title">
                     <h4>Company</h4>
                  </div>
                  <div class="footer-link">
                     <ul>
                        <li><a href="<?= $site ?>">Home</a></li>
                        <li><a href="<?= $site ?>about.php">About us </a></li>
                        <li><a href="<?= $site ?>about.html">Pages</a></li>
                        <li><a href="<?= $site ?>blog.html">Blog</a></li>
                        <li><a href="<?= $site ?>contact.php">Contact us</a></li>
                     </ul>
                  </div>
               </div>
               <div class="footer-widget footer-col-4">
                  <div class="footer-widget-title">
                     <h4>Contact</h4>
                  </div>
                  <div class="footer-info mb-35">
                     <p class="w-75">Have questions or need assistance? Feel free to contact us — our team is always
                        ready to help you.</p>
                     <div class="footer-info-item d-flex align-items-start pb-15 pt-15">
                        <div class="footer-info-icon mr-20">
                           <span> <i class="fa-solid fa-location-dot furniture-icon"></i></span>
                        </div>
                        <div class="footer-info-text">
                           <a class="furniture-clr-hover" target="_blank"
                              href="https://www.google.com/maps/place/"><?= $contact['address'] ?></a>
                        </div>
                     </div>
                     <div class="footer-info-item d-flex align-items-start">
                        <div class="footer-info-icon mr-20">
                           <span><i class="fa-solid fa-phone furniture-icon"></i></span>
                        </div>
                        <div class="footer-info-text">
                           <a class="furniture-clr-hover" href="tel:91<?= $contact['phone'] ?>"><?= $contact['phone'] ?>
                           </a>
                           <p><?= $contact['working_hours'] ?></p>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
   <div class="container">
      <div class="footer-copyright-area b-t">
         <div class="footer-copyright-wrapper">
            <div class="footer-copyright-text">
               <p class="mb-0">© <?= $contact['copyright'] ?>
                  <a target="_blank" class="furniture-clr-hover text-warning"
                     href="<?= $site ?>"><?= $contact['company_name'] ?></a>
               </p>
            </div>
            <div class="footer-payment d-flex align-items-center gap-2">
               <div class="footer-payment-item mb-0">
                  <div class="footer-payment-thumb">
                     <img src="assets/imgs/icons/payoneer.png" alt="">
                  </div>
               </div>
               <div class="footer-payment-item mb-0">
                  <div class="footer-payment-thumb">
                     <img src="assets/imgs/icons/maser.png" alt="">
                  </div>
               </div>
               <div class="footer-payment-item">
                  <div class="footer-payment-thumb">
                     <img src="assets/imgs/icons/paypal.png" alt="">
                  </div>
               </div>
            </div>
            <div class="footer-conditions">
               <ul>
                  <li><a class="furniture-clr-hover" href="<?= $site ?>terms-and-conditions/">Terms & Condition</a></li>
                  <li><a class="furniture-clr-hover" href="<?= $site ?>privacy-policy/">Privacy Policy</a></li>
               </ul>
            </div>
         </div>
      </div>
   </div>
</footer>
<!-- Footer area end -->
<!-- Swiper JS CDN (Vertical stack white boxes fix karne ke liye) -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<!-- JS here -->
<script src="<?= $site ?>assets/js/jquery-3.6.0.min.js"></script>
<script src="<?= $site ?>assets/js/waypoints.min.js"></script>
<script src="<?= $site ?>assets/js/bootstrap.bundle.min.js"></script>
<script src="<?= $site ?>assets/js/meanmenu.min.js"></script>
<script src="<?= $site ?>assets/js/swiper.min.js"></script>
<script src="<?= $site ?>assets/js/slick.min.js"></script>
<script src="<?= $site ?>assets/js/magnific-popup.min.js"></script>
<script src="<?= $site ?>assets/js/counterup.js"></script>
<script src="<?= $site ?>assets/js/wow.js"></script>
<script src="<?= $site ?>assets/js/ajax-form.js"></script>
<script src="<?= $site ?>assets/js/beforeafter.jquery-1.0.0.min.js"></script>
<script src="<?= $site ?>assets/js/main.js"></script>