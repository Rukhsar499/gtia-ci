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
                                How do we support students who feel nervous on the first day?
                            </button>
                        </h2>
                        <div id="faqOne" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                            <div class="accordion-body pt-0">
                                We understand that many students feel shy or scared when they start. At our GTIA Kasba
                                Centre, we welcome them with warmth. We speak softly, teach slowly, and make sure they
                                feel comfortable. With our care, students slowly open up and begin learning with
                                confidence.


                            </div>
                        </div>
                    </div>

                    <!-- Item 2 -->
                    <div class="accordion-item border-0">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed custom-btn" type="button"
                                data-bs-toggle="collapse" data-bs-target="#faqTwo">
                                Can students without computer knowledge learn well at the GTIA Kasba Centre?
                            </button>
                        </h2>
                        <div id="faqTwo" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Yes, they can. Many students here touch a computer for the first time. We start from the
                                basics. We show them how to use the mouse, keyboard, and simple tools. With patient
                                guidance, students learn step by step.
                            </div>
                        </div>
                    </div>

                    <!-- Item 3 -->
                    <div class="accordion-item border-0">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed custom-btn" type="button"
                                data-bs-toggle="collapse" data-bs-target="#faqThree">
                                Why do students from nearby areas choose our Kasba Centre?
                            </button>
                        </h2>
                        <div id="faqThree" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Students choose us because we offer practical training, clear explanations, and strong
                                support. Our centre is easy to reach from Kasba, Gariahat, Ballygunge, and the
                                surrounding areas. We help students grow with real skills that can get them jobs.
                            </div>
                        </div>
                    </div>

                    <!-- Item 4 -->
                    <div class="accordion-item border-0">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed custom-btn" type="button"
                                data-bs-toggle="collapse" data-bs-target="#faqFour">
                                How do we help students after their course is completed?
                            </button>
                        </h2>
                        <div id="faqFour" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                We guide them with job suggestions, interview practice, and career advice. We want our
                                students to succeed in life. Even after the course ends, we continue to support them
                                whenever they need help.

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