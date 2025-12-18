<?php include('header.php') ?>
<section class="center-banner">
    <div class="container">
        <div class="text-center">
            <h4 style="color:#444;"><b>Empower Your Journey With </b></h4>
            <h1 id="gre">George Telegraph Institute Of Accounts </h1>
        </div>
        <div class="banner-text">
            <div class="row">
                <div class="col-lg-5 col-md-12 col-12">
                   <?php include('center-form.php') ?>
                </div>
                <div class="col-lg-2 col-md-2 col-0"></div>
                <div class="col-lg-5 col-md-5 col-12">
                    <div class="bannr-img">
                        <img src="assets/images/hands.png" alt="" class="img-fluid" height="400px">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include('connect.php') ?>
<?php include('explore.php') ?>
<?php include('industry.php') ?>
<?php include('students.php') ?>
<?php include('map.php') ?>

<section class="faq-section mbs">
    <div class="container">
        <div class="row align-items-center">

            <!-- LEFT SIDE -->
            <div class="col-md-5 mb-4">
                <h2 class="fw-bold display-5" style="color:#000;">Any questions?<br>We got you.</h2>
                <p class="mt-3 text-muted">
                    Explore our FAQs to find everything you need to know — quick, clear, and straight to the point.
                </p>

                <a href="#" class=" btn-faq mt-3">More FAQs</a>
            </div>

            <!-- RIGHT SIDE ACCORDION -->
            <div class="col-md-7">
                <div class="accordion custom-accordion" id="faqAccordion">

                    <!-- Item 1 -->
                    <div class="accordion-item border-0">
                        <h2 class="accordion-header">
                            <button class="accordion-button custom-btn" type="button" data-bs-toggle="collapse"
                                data-bs-target="#faqOne" aria-expanded="true">
                                Why is GTIA Park Street Centre special for students?
                            </button>
                        </h2>
                        <div id="faqOne" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                            <div class="accordion-body pt-0">
                                GTIA Park Street Centre is located in the heart of the city. Many students come here
                                because they know we offer strong training, good discipline, and supportive teachers. We
                                create an environment where every student feels respected and valued.
                            </div>
                        </div>
                    </div>

                    <!-- Item 2 -->
                    <div class="accordion-item border-0">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed custom-btn" type="button"
                                data-bs-toggle="collapse" data-bs-target="#faqTwo">
                                Can weak students understand the lessons here?
                            </button>
                        </h2>
                        <div id="faqTwo" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Yes. We teach in very simple language. We break lessons into small steps so weak
                                students can follow easily. We give extra help when needed. We aim to make learning
                                possible for everyone.

                            </div>
                        </div>
                    </div>

                    <!-- Item 3 -->
                    <div class="accordion-item border-0">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed custom-btn" type="button"
                                data-bs-toggle="collapse" data-bs-target="#faqThree">
                                How does GTIA Park Street Centre help students build confidence?
                            </button>
                        </h2>
                        <div id="faqThree" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                We talk to students with kindness. We correct mistakes politely. We give them chances to
                                practice again and again. Slowly, they gain confidence. They start believing that they
                                can learn and achieve something good in life.

                            </div>
                        </div>
                    </div>

                    <!-- Item 4 -->
                    <div class="accordion-item border-0">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed custom-btn" type="button"
                                data-bs-toggle="collapse" data-bs-target="#faqFour">
                                What kind of skills do students learn that help them find jobs?
                            </button>
                        </h2>
                        <div id="faqFour" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                We teach practical skills like Tally, GST, accounting, office work, and computer basics.
                                These skills are in high demand in many offices. Students become job-ready with our
                                training.
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>


<?php include('partner.php') ?>

<?php include('footer.php') ?>