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
                                How do you support students in Malda who come from small towns and villages?
                            </button>
                        </h2>
                        <div id="faqOne" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                            <div class="accordion-body pt-0">
                                We welcome them with understanding and patience. We know many students travel from rural
                                areas. So we teach slowly, in simple words. We make sure they feel at home in our Malda
                                Town Centre. We guide them like family.

                            </div>
                        </div>
                    </div>

                    <!-- Item 2 -->
                    <div class="accordion-item border-0">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed custom-btn" type="button"
                                data-bs-toggle="collapse" data-bs-target="#faqTwo">
                                Can a student with limited education still learn job skills here?
                            </button>
                        </h2>
                        <div id="faqTwo" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Yes. Many students who join us have gaps in their education. We teach from the basics.
                                We repeat lessons until they understand. Our goal is to make every student skillful and
                                confident.


                            </div>
                        </div>
                    </div>

                    <!-- Item 3 -->
                    <div class="accordion-item border-0">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed custom-btn" type="button"
                                data-bs-toggle="collapse" data-bs-target="#faqThree">
                                What makes GTIA Malda Town Centre helpful for career growth?

                            </button>
                        </h2>
                        <div id="faqThree" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Malda has many small businesses, shops, offices, and trading units. They all need
                                trained people. We teach students the exact skills these businesses look for. This
                                increases their chances of getting good work in Malda and nearby areas.

                            </div>
                        </div>
                    </div>

                    <!-- Item 4 -->
                    <div class="accordion-item border-0">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed custom-btn" type="button"
                                data-bs-toggle="collapse" data-bs-target="#faqFour">
                                How do we guide students when they feel lost or confused?
                            </button>
                        </h2>
                        <div id="faqFour" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                We talk to them gently. We listen to their problems. We explain everything again if
                                needed. We want our students to feel supported. With our help, they gain clarity and
                                move forward with hope.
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