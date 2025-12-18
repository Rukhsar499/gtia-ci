<?= view('header'); ?>

<!-- Breadcrumb -->
<div class="breadcrumb-area" data-bgimage="assets/images/bg/breadcrumb-bg-01.jpg" data-black-overlay="4">
   <div class="container">
      <div class="in-breadcrumb">
         <div class="row">
            <div class="col">
               <h1>
                  <?php echo (isset($blogs_details[0]['blog_title']) && $blogs_details[0]['blog_title'] != '') ? $blogs_details[0]['blog_title'] : ''; ?>
               </h1>
               <!-- breadcrumb-list start -->
               <ul class="breadcrumb-list">
                  <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                  <li class="breadcrumb-item active"><a href="blog.html">Blog</a></li>
                  <li class="breadcrumb-item active">
                     <?php echo (isset($blogs_details[0]['blog_title']) && $blogs_details[0]['blog_title'] != '') ? $blogs_details[0]['blog_title'] : ''; ?>
                  </li>
               </ul>
               <!-- breadcrumb-list end -->
            </div>
         </div>
      </div>
   </div>
</div>
<!--// Breadcrumb -->
<section class="b-detail section-pb section-pt-90 blog2">
   <div class="container">
      <div class="row">
         <div class="col-lg-4 col-md-4 col-12">
            <div class="register-wrap c-form">
               <div class="register-inner">
                  <div class="register-title text-center">

                     <h3>APPLY NOW</h3>
                  </div>
                  <div class="register-from-area">
                     <form id="counsellingForms" method="post">
                        <div class="input-box">
                           <input type="text" placeholder="Name" name="candidate_name" required>
                        </div>
                        <div class="input-box">
                           <input type="email" placeholder="E-mail" name="email_id" required>
                        </div>
                        <div class="input-box">
                           <input type="text" placeholder="Phone Number" name="candidate_number" pattern="[6-9][0-9]{9}" 
                              required>
                        </div>
                         <div class="input-box">
                           <input type="text" name="postal_code" class="pincode-input" placeholder="Enter Pincode">
                        </div>
                         <div class="input-box">
                           <input type="text" class="location-input" readonly placeholder="Location">
                              <input type="hidden" class="location-id-input" style="display:none;">
                        </div>
                        <div class="input-box">
                           <select class="form-select" aria-label="Default select example" name="course" id="coursedropdown_1"
                              required>
                              <option selected disabled> Select Course</option>
                              <?php if (!empty($courses)): ?>
                                        <?php foreach ($courses as $c): ?>
                                            <option value="<?= esc($c['CourseId']) ?>">
                                                <?= esc($c['CourseName']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <option disabled>No courses available</option>
                                    <?php endif; ?>
                              <!-- <option value="Income Tax">Income Tax</option> -->
                           </select>
                        </div>
                        <!-- <div class="input-box">
                           <select class="form-select" aria-label="Default select example" name="location" id="location"
                              required>
                              <option value=""> Select Location</option>
                              <option value="Sealdah (Main Center)">Sealdah (Main Center)</option>
                              <option value="Kasba">Kasba</option>
                              <option value="Park Street">Park Street</option>
                              <option value="Malda Town">Malda Town</option>
                              <option value="Rishra">Rishra</option>
                           </select>
                        </div> -->
                        <div style="display: flex;justify-content: center;transform: scale(.94);padding: 10px 0px;">
                           <div class="g-recaptcha" data-sitekey="6Letj0krAAAAAG0W4lgL1gvsfS6jzVjZnh-OxyfC"
                              data-callback="verifyCaptcha"></div>
                        </div>
                        <div class="submit-button">
                           <input type="submit" name="submit" id="form-submit" value="Submit" class="Submit">
                        </div>
                     </form>
                  </div>
               </div>
            </div>
            <div class="single-widget widget-related">
               <h4 class="widget-title">
                  <span>OUR COURSES</span>
               </h4>
               <ul>
                  <li class="single-related">
                     <div class="single-related-image">
                        <a href="professional-business-accountant-course.html"><img
                              src="<?= base_url('assets/images/busniess-small.png') ?>" alt="Professional Business Accountant Course"></a>
                     </div>
                     <div class="single-related-contents">
                        <p>Diploma in Professional Business Accountant Course</p>
                        <div class="post_meta">
                           <ul>
                              <li>
                                 <p>By: <a href="professional-business-accountant-course.html">Admin</a>
                                 </p>
                              </li>
                              <li>
                                 <p>Job Guarantee Courses</p>
                              </li>
                           </ul>
                        </div>
                     </div>
                  </li>
                  <li class="single-related">
                     <div class="single-related-image">
                        <a href="executive-business-accountant-course.html"><img
                              src="<?= base_url('assets/images/diploma-small.png') ?>"
                              alt="diploma in executive business accountant Course"></a>
                     </div>
                     <div class="single-related-contents">
                        <p>Diploma In Executive Business Accountant Course</p>
                        <div class="post_meta">
                           <ul>
                              <li>
                                 <p>By: <a href="executive-business-accountant-course.html">Admin</a>
                                 </p>
                              </li>
                              <li>
                                 <p>Job Guarantee Courses</p>
                              </li>
                           </ul>
                        </div>
                     </div>
                  </li>
                  <li class="single-related">
                     <div class="single-related-image">
                        <a href="tally-erp-course.html"><img src="<?= base_url('assets/images/tally-small.png') ?>"
                              alt="tallyPrime course"></a>
                     </div>
                     <div class="single-related-contents">
                        <p>TallyPrime Course</p>
                        <div class="post_meta">
                           <ul>
                              <li>
                                 <p>By: <a href="tally-erp-course.html">Admin</a></p>
                              </li>
                              <li>
                                 <p>Certificate Courses</p>
                              </li>
                           </ul>
                        </div>
                     </div>
                  </li>
                  <li class="single-related">
                     <div class="single-related-image">
                        <a href="gst-goods-and-services-tax-course.html"><img
                              src="<?= base_url('assets/images/gst-small.png') ?>" alt=""></a>
                     </div>
                     <div class="single-related-contents">
                        <p>Goods & Services Tax (GST) Course</p>
                        <div class="post_meta">
                           <ul>
                              <li>
                                 <p>By: <a href="gst-goods-and-services-tax-course.html">Admin</a>
                                 </p>
                              </li>
                              <li>
                                 <p>Certificate Courses</p>
                              </li>
                           </ul>
                        </div>
                     </div>
                  </li>
                  <li class="single-related">
                     <div class="single-related-image">
                        <a href="microsoft-office-course.html"><img
                              src="<?= base_url('assets/images/microsoft-small.png') ?>" alt=""></a>
                     </div>
                     <div class="single-related-contents">
                        <p>Microsoft Office Course</p>
                        <div class="post_meta">
                           <ul>
                              <li>
                                 <p>By: <a href="microsoft-office-course.html">Admin</a>
                                 </p>
                              </li>
                              <li>
                                 <p>Certificate Courses</p>
                              </li>
                           </ul>
                        </div>
                     </div>
                  </li>
               </ul>
            </div>
            <div class="col-lg-12">
               <div class="single-widget widget-categories">
                  <h4 class="widget-title">
                     <span> CATEGORY</span>
                  </h4>
                  <ul>
                     <li><span class="categories-name">Job Guarantee Courses</span></li>
                     <li><span class="categories-name">Certificate Courses</span></li>

                  </ul>
               </div>
            </div>

         </div>

         <div class="col-lg-8 col-md-8 col-12">
            <div class="blog-details-area">
               <div class="blog-details-image">
                  <?php

                  $bImage = (isset($blogs_details[0]['blog_logo']) && $blogs_details[0]['blog_logo'] != '') ? $blogs_details[0]['blog_logo'] : '';
                  $blogImage ="http://localhost/backend/resource/assets/images/blogs/" . $bImage;
                  ?>
                  <img src="<?php echo $blogImage; ?>"
                     alt="<?php echo (isset($blogs_details[0]['blog_logo_alt']) && $blogs_details[0]['blog_logo_alt'] != '') ? $blogs_details[0]['blog_logo_alt'] : ''; ?>"
                     class="img-fluid">
               </div>
               <div class="">
                  <?php echo (isset($blogs_details[0]['blog_description']) && $blogs_details[0]['blog_description'] != '') ? $blogs_details[0]['blog_description'] : ''; ?>
               </div>
            </div>
         </div>

      </div>
   </div>
</section>

<script>
    const BASE_URL = "<?= base_url() ?>";
</script>

<?= view('footer'); ?>