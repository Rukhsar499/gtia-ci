$(document).ready(function () {

    $.get('/get-courses', function (courses) {

        const dropdown = $('#coursedropdown_1');
        dropdown.empty();
        dropdown.append('<option selected disabled>Course Interested In</option>');

        courses.forEach(c => {
            dropdown.append(
                '<option value="' + c.CourseId + '">' + c.CourseName + '</option>'
            );
        });

    });

});