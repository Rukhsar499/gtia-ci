<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content popup-wrapper">

            <button type="button" class="btn-close btn-close-custom" data-bs-dismiss="modal"
                aria-label="Close"></button>
            <div class="modal-header-image">
                <div class="modal-header-overlay"></div>
            </div>
            <div class="modal-body p-4 p-md-5">
                <div class="text-center mb-4">
                    <h4 class="modal-title-custom" id="modalLabel">Book a Free Counseling Session</h4>
                    <p class="modal-subtitle">Fill the form & our team will contact you shortly to guide your journey.
                    </p>
                </div>

                <form id="counsellingForm" method="post">

                    <div class="row g-3">

                        <div class="col-md-6">
                            <div class="input-group">
                                <span class="input-group-text"><i class="fa fa-person"></i></span>
                                <input type="text" class="form-control" name="candidate_name" placeholder="Full name"
                                    required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="input-group">
                                <span class="input-group-text"><i class="fa fa-envelope"></i></span>
                                <input type="email" class="form-control" name="email_id" placeholder="Email Address"
                                    required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="input-group">
                                <span class="input-group-text"><i class="fa fa-phone"></i></span>
                                <input type="tel" class="form-control" name="candidate_number"
                                    placeholder="Phone Number" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="input-group">
                                <span class="input-group-text"><i class="fa-solid fa-location-crosshairs"></i></span>
                                <input type="text" name="postal_code" class="pincode-input form-control" placeholder="Enter Pincode">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="input-group">
                                <span class="input-group-text"><i class="fa-solid fa-location-crosshairs"></i></span>
                                <input type="text" class="location-input form-control" placeholder="location" readonly>
                                <input type="hidden" class="location-id-input" style="display: none;">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="input-group">
                                <span class="input-group-text"><i class="fa fa-book"></i></span>
                                <select class="form-select popup-course" name="course" id="coursedropdown" required>
                                    <option selected disabled>Course Interested In</option>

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
                     <div class="col-12">
                            <button type="submit" class="btn btn-submit">Submit Application</button>
                        </div>

                    </div>
                </form>

            </div>
        </div>
    </div>
</div>

<script>
    const BASE_URL = "<?= base_url() ?>";
</script>






