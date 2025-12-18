<?php include('header.php') ?>
<section class="center-banner">
    <div class="container-fluid">
        <div class="text-center">
            <h4 style="color:#444;"><b>Empower Your Journey With </b></h4>
            <h1 id="gre">George Telegraph Institute Of Accounts </h1>
        </div>
        <div class="banner-text">
            <div class="row">
                <div class="col-lg-5 col-md-5 col-12">
                    <form class="form-mb ftyg" id="counsellingForms" method="post">
                        <div class="row">
                            <div class="col-lg-6 col-md-6 col-12">
                                <div class="mb-3">
                                    <label for="exampleInputEmail1" class="form-label">Name</label>
                                    <input type="text" class="form-control center-name" placeholder="Name"
                                        name="candidate_name">
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-12">
                                <div class="mb-3">
                                    <label for="exampleInputEmail1" class="form-label">Email</label>
                                    <input type="email" class="form-control center-name" placeholder="Email"
                                        name="email_id">
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-12">
                                <div class="mb-3">
                                    <label for="exampleInputEmail1" class="form-label">Phone</label>
                                    <input type="text" class="form-control center-name" placeholder="Phone"
                                        name="candidate_number">
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-12">
                                <div class="mb-3">
                                    <select class="form-select form-control c-course"
                                        aria-label="Default select example" name="course" id="coursedropdown_1">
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
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-12">
                                <div class="mb-3">
                                    <label for="exampleInputEmail1" class="form-label">Pincode</label>
                                    <input type="text" class="form-control center-name pincode-input" name="postal_code"
                                        required>
                                </div>
                            </div>

                            <div class="col-lg-6 col-md-6 col-12">
                                <div class="mb-3">
                                    <label for="exampleInputEmail1" class="form-label">Location</label>
                                    <input type="text" class="form-control center-name location-input" readonly
                                        required>
                                    <input type="hidden" class="location-id-input" style="display:none;">
                                </div>
                            </div>

                            <div class="col-lg-6 col-md-6 col-12 mx-auto">
                                <div class="mt-4">
                                    <button type="submit" class="sungt">Submit</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="col-lg-1 col-md-1 col-1"></div>
                <div class="col-lg-6 col-md-5 col-12">
                    <div class="bannr-img">
                        <img src="assets/images/bnr-img.webp" alt="" class="img-fluid">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="stats-bar container mbs">
    <div class="stats-wrapper d-flex align-items-center justify-content-between flex-wrap">
        <div class="stat-item text-center">
            <h4 class="text-white">500K+</h4>
            <p>Satisfied Students</p>
        </div>

        <div class="divider d-none d-lg-block"></div>

        <div class="stat-item text-center">
            <h4 class="text-white">90%</h4>
            <p>Practical Training</p>
        </div>

        <div class="divider d-none d-lg-block"></div>

        <div class="stat-item text-center">
            <h4 class="text-white">26+</h4>
            <p>Years of Excellence</p>
        </div>

        <div class="divider d-none d-lg-block"></div>

        <div class="stat-item text-center">
            <h4 class="text-white">Live</h4>
            <p>Projects</p>
        </div>

        <div class="divider d-none d-lg-block"></div>
        <a href="#" class="connect-btn">Connect To Center</a>
    </div>
</section>

<section class="explores mbs">
    <div class="container">
        <div class="row">
            <div class="col-lg-10 col-md-8 col-12">
                <h2 class="chosd">Explore Best Advanced Excel, Accounting, Excel, <br> GST, SAP FICO, Tally Prime
                    Courses</h2>
            </div>

        </div>
        <div class="owl-carousel course-slider owl-theme">

            <div class="course-card">
                <div class="course-img">
                    <img src="assets/images/courses/profesiional-business-accountant.jpg" alt="">
                </div>
                <div class="course-body">
                    <h6>Advance Diploma In Professional Business Accountant</h6>
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="mb-0 mt-0"><b>Duration :</b> 18 Months</p>
                            <p><b>Eligibility :</b> Class XII</p>
                        </div>
                        <div>
                            <a href="<?= base_url('professional-business-accountant-course') ?>"
                                class="end-now mt-2">View More</a>
                        </div>
                    </div>
                </div>
            </div>


            <!-- Duplicate Cards -->
            <div class="course-card">
                <div class="course-img">
                    <img src="assets/images/courses/diploma-in-executive-business-accountant.jpg" alt="">
                </div>
                <div class="course-body">
                    <h6>Diploma in Executive Business Accountant</h6>
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="mb-0 mt-0"><b>Duration :</b> 12 Months</p>
                            <p><b>Eligibility :</b> Class XII</p>
                        </div>
                        <div>
                            <a href="<?= base_url('executive-business-accountant-course') ?>" class="end-now mt-2">View
                                More</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="course-card">
                <div class="course-img">
                    <img src="assets/images/courses/tally-prime.jpg" alt="">
                </div>
                <div class="course-body">
                    <h6>TallyPrime</h6>
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="mb-0 mt-0"><b>Duration :</b> 03 Months</p>
                            <p><b>Eligibility :</b> Class XII</p>
                        </div>
                        <div>
                            <a href="<?= base_url('tally-erp-course') ?>" class="end-now mt-2">View More</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="course-card">
                <div class="course-img">
                    <img src="assets/images/courses/certificate-course-in-tax.jpg" alt="">
                </div>
                <div class="course-body">
                    <h6>Certificate Course In Goods & Services Tax</h6>
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="mb-0 mt-0"><b>Duration :</b> 2 Months</p>
                            <p><b>Eligibility :</b> Class XII</p>
                        </div>
                        <div>
                            <a href="<?= base_url('gst-goods-and-services-tax-course') ?>" class="end-now mt-2">View
                                More</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="course-card">
                <div class="course-img">
                    <img src="assets/images/courses/certificate-course-in-ms-office.jpg" alt="">
                </div>
                <div class="course-body">
                    <h6>Microsoft Office Advance Excel</h6>
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="mb-0 mt-0"><b>Duration :</b> 2 Months</p>
                            <p><b>Eligibility :</b> Class X</p>
                        </div>
                        <div>
                            <a href="<?= base_url('microsoft-office-course.html') ?>" class="end-now mt-2">View More</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
</section>

<section class="why-chose mbs">
    <div class="container">
        <h2 class="chosd">Why Choose Us?</h2>
        <p class="usd">
            By choosing The George Telegraph Institute of Accounts, you benefit from a century-long legacy of
            exceptional education. Our accounting training centers cover every aspect of accounting, guided by
            experienced instructors who bring real-world insights into the classroom.

            We prioritize hands-on learning through workshops and internships, ensuring that students gain valuable
            experience. Our state-of-the-art facilities for accounting courses in Kolkata, along with access to the
            latest accounting software, create an ideal learning environment.

            We offer comprehensive career support, including assistance in finding excellent jobs and internships. Our
            extensive alumni network serves as mentors for your career journey. With flexible study options, affordable
            tuition fees, and a strong commitment to student success, our Accounting & Taxation Course is the perfect
            choice for aspiring accountants.

            At George Telegraph Institute of Accounts, your academic and professional achievements are our top priority.
        </p>
        <div class="row gy-3">
            <div class="col-lg-3 col-md-3 col-12">
                <div class="blue-box">
                    <img src="assets/images/skill.png" alt="" width="60px" class="mb-3">
                    <h5 class="text-white"><b>Skilled Faculty</b></h5>
                    <p>
                        Seek guidance from seasoned mentors and outstanding educators who will support you on your
                        journey.
                    </p>
                </div>
            </div>
            <div class="col-lg-3 col-md-3 col-12">
                <div class="blue-box">
                    <img src="assets/images/training.png" alt="" width="60px" class="mb-3">
                    <h5 class="text-white"><b>Best Classroom</b></h5>
                    <p>
                        Gain hands-on experience in top-notch classroom facilities designed for an engaging visual
                        learning experience.
                    </p>
                </div>
            </div>
            <div class="col-lg-3 col-md-3 col-12">
                <div class="blue-box">
                    <img src="assets/images/piggy-bank.png" alt="" width="60px" class="mb-3">
                    <h5 class="text-white"><b>Affordable Courses</b></h5>
                    <p>
                        Everyone is encouraged to sign up for our courses, as they are very affordable.
                    </p>
                </div>
            </div>
            <div class="col-lg-3 col-md-3 col-12">
                <div class="blue-box">
                    <img src="assets/images/update.png" alt="" width="60px" class="mb-3">
                    <h5 class="text-white"><b>Updated Syllabus</b></h5>
                    <p>
                        We provide an updated syllabus for each of our courses.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="mbs">
    <div class="container">
        <div class="principle">
            <div class="container">
                <div class="text-center mb-4">
                    <h2 style="color:#315ca7;" class="dsk">Principal Desk</h2>
                </div>
                <div class="row">
                    <div class="col-lg-5">
                        <!-- testimonial-wrap -->
                        <div class="">
                            <div class="image-mars text-center">
                                <img src="assets/images/gora-duuta.webp" alt="Gora Dutta" class="img-fluid">
                            </div>

                        </div>
                    </div>
                    <div class="col-lg-7">
                        <div class="gora-tetx">
                            <p>It is with great enthusiasm that I extend a warm welcome to each of you as you
                                start your journey at our esteemed institution, a beacon of learning and
                                excellence for over a hundred years. Our commitment to high-quality education is
                                unwavering, and we are dedicated to providing comprehensive training in your
                                chosen field. With the expert guidance of our faculty and your earnest efforts,
                                I am confident we will achieve outstanding outcomes.</p>
                            <p>The pursuit of your subject requires serious commitment, as it prepares you for a
                                career that not only fulfills but also sustains you. It is crucial to understand
                                that the efficacy of our lectures and rigorous tutoring is contingent upon your
                                ability to absorb, retain, and actively apply the knowledge shared. We are
                                always here to support your academic journey.</p>

                        </div>
                    </div><!--// testimonial-wrap -->
                </div>

            </div>
        </div>
    </div>
</section>

<section class="centers mbs">
    <div class="container">
        <div class="text-center">
            <h2 class="chosd mb-4" style="color:#fff;">Our Centers</h2>
        </div>
        <div class="row gy-5">
            <div class="col-lg-4 col-sm-12">
                <div class="contact-infors n-ce">
                    <div class="contact-title">
                        <h4 id="saelad"><b>Sealdah (Main Campus)</b></h4>
                    </div>
                    <div class="contact-address">
                        <div class="d-flex mb-3">
                            <img src="assets/images/pin.png" alt="sealdah">136, BB Ganguly Street,
                            Baithakkhana, Lebutala,
                            near Sealdah (Main Center) Railway Station, Kolkata: 700012
                        </div>
                        <div class="d-flex mb-3"><img src="assets/images/emails.png" alt="sealdah-mail" width="20px"><a
                                href="mailto:enquiry@gtiaindia.org"></i>
                                enquiry@gtiaindia.org</a></div>
                        <div class="d-flex mb-3"><img src="assets/images/phone-receiver.png" alt="sealdah-phone"
                                width="20px"><a href="tel:+917604014542"></i> 7604014542</a></div>
                        <a href="sealdah" class="end-now mt-2">Enquire Now</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-sm-12">
                <div class="contact-infors n-ce">
                    <div class="contact-title">
                        <h4 id="saelad"><b>Kasba</b></h4>
                    </div>
                    <div class="contact-address">
                        <div class="d-flex mb-3">
                            <img src="assets/images/pin.png" alt="sealdah">1357, Rajdanga Main Road, Rajdanga
                            Chakraborty Para Sector A, East Kolkata Twp Kolkata - 700107
                        </div>
                        <div class="d-flex mb-3"><img src="assets/images/emails.png" alt="sealdah-mail" width="20px"><a
                                href="mailto:enquiry@gtiaindia.org"></i>
                                enquiry@gtiaindia.org</a></div>
                        <div class="d-flex mb-3"><img src="assets/images/phone-receiver.png" alt="sealdah-phone"
                                width="20px"><a href="tel:+917604014541"></i> 7604014541</a></div>
                        <a href="kasba" class="end-now mt-2">Enquire Now</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-sm-12">
                <div class="contact-infors n-ce">
                    <div class="contact-title">
                        <h4 id="saelad"><b>Park Street</b></h4>
                    </div>
                    <div class="contact-address">
                        <div class="d-flex mb-3">
                            <img src="assets/images/pin.png" alt="sealdah">Queens Mansion, Gate No: 2, 1st Floor, Suite
                            No: 12 & 12A, Park Street, Kolkata: 700016, Opposite The Park hotel
                        </div>
                        <div class="d-flex mb-3"><img src="assets/images/emails.png" alt="sealdah-mail" width="20px"><a
                                href="mailto:enquiry@gtiaindia.org"></i>
                                enquiry@gtiaindia.org</a></div>
                        <div class="d-flex mb-3"><img src="assets/images/phone-receiver.png" alt="sealdah-phone"
                                width="20px"><a href="tel:+916292318851"></i> 6292318851</a></div>
                        <a href="park-street" class="end-now mt-2">Enquire Now</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-2 col-md-2 col-sm-1"></div>
            <div class="col-lg-4 col-sm-12">
                <div class="contact-infors n-ce">
                    <div class="contact-title">
                        <h4 id="saelad"><b>Malda Town</b></h4>
                    </div>
                    <div class="contact-address">
                        <div class="d-flex mb-3">
                            <img src="assets/images/pin.png" alt="Malda-Town">1st floor, 1 No. Govt. Colony, P.O: Malda,
                            P.S: English Bazar, West Bengal - 732101
                        </div>
                        <div class="d-flex mb-3"><img src="assets/images/emails.png" alt="Malda-Town-mail"
                                width="20px"><a href="mailto:enquiry@gtiaindia.org"></i>
                                enquiry@gtiaindia.org</a></div>
                        <div class="d-flex mb-3"><img src="assets/images/phone-receiver.png" alt="Malda-Town-phone"
                                width="20px"><a href="tel:+919832469456"></i> 9832469456</a></div>
                        <a href="malda" class="end-now mt-2">Enquire Now</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-sm-12">
                <div class="contact-infors n-ce">
                    <div class="contact-title">
                        <h4 id="saelad"><b>Rishra</b></h4>
                    </div>
                    <div class="contact-address">
                        <div class="d-flex mb-3">
                            <img src="assets/images/pin.png" alt="Rishra">Life Time, Matri Villa, 22, Sadhan Kanan, 1st
                            Floor, Rishra, Hooghly, Pin: 712250
                        </div>
                        <div class="d-flex mb-3"><img src="assets/images/emails.png" alt="Rishra-mail" width="20px"><a
                                href="mailto:enquiry@gtiaindia.org">
                                enquiry@gtiaindia.org</a></div>
                        <div class="d-flex mb-3"><img src="assets/images/phone-receiver.png" alt="Rishra-phone"
                                width="20px"><a href="tel:+918981012776"> 8981012776</a> / <a href="tel:+917890010315">
                                7890010315</a></div>
                        <a href="rishra" class="end-now mt-2">Enquire Now</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-2 col-md-2 col-sm-1"></div>
        </div>
    </div>
</section>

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
                                What is GTIA, and why should I join it?
                            </button>
                        </h2>
                        <div id="faqOne" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                            <div class="accordion-body pt-0">
                                GTIA is a training institute for practical skills in jobs, like GST, accounting, Tally,
                                and many more. It helps those who may not have studied much before but want real skills
                                to get work. If learning with clear teaching and hands-on practice sounds good, GTIA
                                gives a ready path into jobs or business help.

                            </div>
                        </div>
                    </div>

                    <!-- Item 2 -->
                    <div class="accordion-item border-0">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed custom-btn" type="button"
                                data-bs-toggle="collapse" data-bs-target="#faqTwo">
                                Can someone with no experience or education still learn at GTIA?
                            </button>
                        </h2>
                        <div id="faqTwo" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Yes, GTIA welcomes students who have little or no prior knowledge. The classes start
                                from the basic level, and each step is explained by the teachers in plain, simple
                                language. With regular attendance and practice, any background student can learn well
                                and become job-ready.

                            </div>
                        </div>
                    </div>

                    <!-- Item 3 -->
                    <div class="accordion-item border-0">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed custom-btn" type="button"
                                data-bs-toggle="collapse" data-bs-target="#faqThree">
                                What will I get after finishing a course at GTIA?
                            </button>
                        </h2>
                        <div id="faqThree" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                After completing the course, the student gets a certificate, but more than a
                                certificate, the practical skills they gain on how to make GST bills, file returns,
                                operate accounting software, and serve small businesses help them in getting employment
                                or getting started with serving clients on their own.

                            </div>
                        </div>
                    </div>

                    <!-- Item 4 -->
                    <div class="accordion-item border-0">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed custom-btn" type="button"
                                data-bs-toggle="collapse" data-bs-target="#faqFour">
                                With this training, how can I actually make money?
                            </button>
                        </h2>
                        <div id="faqFour" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                With GTIA training, a student becomes useful for many businesses: small shops, online
                                sellers, offices, and traders. He or she can help them with their accounts, tax filings,
                                bills, and records. Such work pays. Even if someone starts small, good work brings
                                trust, more clients, and better income over time.

                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>


<section class="place">
    <div class="text-center">
        <h2 class="chosd mb-4">Our Placement Partners</h2>
    </div>

    <div class="container">
        <div class="row">
            <div class="col-lg-2 col-md-2 col-6">
                <div class="text2">
                    <img src="assets/images/icon/itc-company.png" alt="itc">
                </div>
            </div>

            <div class="col-lg-2 col-md-2 col-6">
                <div class="text2">
                    <img src="assets/images/icon/eveready-company.png" alt="eveready company">
                </div>
            </div>
            <div class="col-lg-2 col-md-2 col-6">
                <div class="text2">
                    <img src="assets/images/icon/sail-company.png" alt="sail company">
                </div>
            </div>
            <div class="col-lg-2 col-md-2 col-6">
                <div class="text2">
                    <img src="assets/images/icon/godrej-company.png" alt="godrej company">
                </div>
            </div>
            <div class="col-lg-2 col-md-2 col-6">
                <div class="text2">
                    <img src="assets/images/icon/ibm-company.png" alt="ibm company">
                </div>
            </div>
            <div class="col-lg-2 col-md-2 col-6">
                <div class="text2">
                    <img src="assets/images/icon/axis-bank.png" alt="axis bank">
                </div>
            </div>
            <div class="col-lg-2 col-md-2 col-6">
                <div class="text2">
                    <img src="assets/images/icon/apollo.png" alt="apollo">
                </div>
            </div>
            <div class="col-lg-2 col-md-2 col-6">
                <div class="text2">
                    <img src="assets/images/icon/tata-company.png" alt="tata company">
                </div>
            </div>
            <div class="col-lg-2 col-md-2 col-6">
                <div class="text2">
                    <img src="assets/images/icon/cocacola-company.png" alt="cocacola">
                </div>
            </div>
            <div class="col-lg-2 col-md-2 col-6">
                <div class="text2">
                    <img src="assets/images/icon/wipro-company.png" alt="wipro company">
                </div>
            </div>
            <div class="col-lg-2 col-md-2 col-6">
                <div class="text2">
                    <img src="assets/images/icon/fortis.png" alt="fortis">
                </div>
            </div>
            <div class="col-lg-2 col-md-2 col-6">
                <div class="text2">
                    <a href="placement.html">
                        <buttons>
                            View All
                            <div class="arrow-wrapper">
                                <div class="arrow"></div>
                            </div>
                        </buttons>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include('footer.php') ?>