
$(window).on('load', function () {
    setTimeout(() => {
        $('#exampleModal').modal('show');
    }, 10000)

});

$("#counsellingForm").on("submit", function (e) {
    e.preventDefault();

    $.ajax({
        url: "/submit-counselling",
        Method: "POST",
        data: $("#counsellingForm").serialize(),
        success: function (res) {
            alert("Form submitted successfully!");
            $("#counsellingForm")[0].reset();
            $("#exampleModal").modal("hide");

             window.location.href = "/thank-you";
        },
        error: function (xhr) {
            alert("Something went wrong!");
            console.log(xhr.responseText);
        }
    });
});

$('#exampleModal').on('show.bs.modal', function () {
    $.get('/get-courses', function (courses) {
        const dropdown = $('#coursedropdown');
        dropdown.empty();
        dropdown.append('<option selected disabled>Course Interested In</option>');
        courses.forEach(c => {
            dropdown.append('<option value="' + c.CourseId + '">' + c.CourseName + '</option>');
        });
    });
});

// $('#pincode').on('keyup', function () {

//     let pin = $(this).val();

//     if (pin.length === 6) {   // call API only when pincode is 6 digits
//         $.ajax({
//             url: "https://api.gtiaindia.org/api/v1/get_location_by_pincode?pincode=" + pin,
//             method: "GET",
//             headers: {
//                 "X-Api-Key": "eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9_eyJpc3MiOiJodHRwczovL2FwaTIudHV0b3BpYS5pbi9hcGkvZ2VuZXJhdGUtdG9rZW4iLCJpYXQiOjE3MDA1NjQwNTMsImV4cCI6"
//             },
            
//             success: function (res) {
//                 if (res.status && res.data.length > 0) {
//                     let branch = res.data[0].BranchName;
//                     $('#location').val(branch); // AUTO-FILL LOCATION
//                 } else {
//                     $('#location').val("");
//                 }
//             },
            
//             error: function () {
//                 $('#location').val("");
//             }
            
//         });
//       console.log("Form JS Loaded!");  
//     }
// });






// Event delegation to work even if modal loads dynamically

// const BASE_URL = "<?= base_url() ?>/";

$(document).on("input", ".pincode-input", function () {

    let pincode = $(this).val().trim();
    let form = $(this).closest("form");

    let locationInput   = form.find(".location-input");
    let locationIdInput = form.find(".location-id-input");

    console.log("PINCODE:", pincode);

    if (pincode.length === 6) {
        $.ajax({
            url: BASE_URL + "get-location",
            type: "GET",
            dataType: "json",
            data: { pincode: pincode },

            success: function (response) {

                if (
                    response.status === "success" &&
                    response.data?.data?.length > 0
                ) {
                    locationInput.val(response.data.data[0].BranchName);
                    locationIdInput.val(response.data.data[0].BranchId);
                } else {
                    locationInput.val("Location not found");
                }
            },

            error: function () {
                locationInput.val("Error fetching location");
            }
        });
    } else {
        locationInput.val("");
        locationIdInput.val("");
    }
});









