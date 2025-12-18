$(document).on("input", "#pincode1", function () {

    let pincode = $(this).val().trim();
    console.log("PINCODE TYPED:", pincode);

    if (pincode.length === 6) {
        getLocation(pincode);
    } else {
        $("#location_1").val("");
        $("#locationid_1").val("");
    }
});

function getLocation(pincode) {

    $.ajax({
        url: BASE_URL + "get-location",
        type: "GET",
        dataType: "json",
        data: { pincode: pincode },

        beforeSend: function () {
            console.log("AJAX Request Sent for pincode:", pincode);
        },

        success: function (response) {
            console.log("API Response:", response);

            if (
                response.status === "success" &&
                response.data &&
                response.data.data &&
                response.data.data.length > 0
            ) {
                $("#location_1").val(response.data.data[0].BranchName);
                $("#locationid_1").val(response.data.data[0].BranchId);
            } else {
                $("#location_1").val("Location not found");
            }
        },

        error: function (xhr) {
            console.log("AJAX Error:", xhr.responseText);
            $("#location_1").val("Error fetching location");
        }
    });
}

$("#counsellingForms").on("submit", function (e) {
    e.preventDefault();

    $.ajax({
        url: "/submit-counsellings",
        Method: "POST",
        data: $("#counsellingForms").serialize(),
        success: function (res) {
            alert("Form submitted successfully!");
            $("#counsellingForms")[0].reset();
           

             window.location.href = "/thank-you";
        },
        error: function (xhr) {
            alert("Something went wrong!");
            console.log(xhr.responseText);
        }
    });
});
