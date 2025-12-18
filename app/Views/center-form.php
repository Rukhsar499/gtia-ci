<form class="form-mb" id="counsellingForms" method="post">
    <div class="row">
        <div class="col-lg-6 col-md-6 col-12">
            <div class="mb-3">
                <label for="exampleInputEmail1" class="form-label">Name</label>
                <input type="text" class="form-control center-name" name="candidate_name" placeholder="Name" required>
            </div>
        </div>
        <div class="col-lg-6 col-md-6 col-12">
            <div class="mb-3">
                <label for="exampleInputEmail1" class="form-label">Email</label>
                <input type="email" class="form-control center-name" name="email_id" placeholder="Email" required>
            </div>
        </div>
        <div class="col-lg-6 col-md-6 col-12">
            <div class="mb-3">
                <label for="exampleInputEmail1" class="form-label">Phone</label>
                <input type="text" class="form-control center-name" name="candidate_number" placeholder="Phone"
                    required>
            </div>
        </div>
        <div class="col-lg-6 col-md-6 col-12">
            <div class="mb-3">
                <select class="form-select form-control c-course" aria-label="Default select example" name="course"
                    id="coursedropdown_1" required>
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
                <input type="text" class="form-control center-name pincode-input" name="postal_code" required>
            </div>
        </div>

         <div class="col-lg-6 col-md-6 col-12">
            <div class="mb-3">
                <label for="exampleInputEmail1" class="form-label">Location</label>
                <input type="text" class="form-control center-name location-input" readonly required>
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