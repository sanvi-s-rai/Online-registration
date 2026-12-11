
$(document).ready(function () {

    // Set the maximum date of birth to today
    const today = new Date().toISOString().split("T")[0];
    $("#dob").attr("max", today);

    // Clear error message when the user edits the form
    $("#registrationForm input, #registrationForm select, #registrationForm textarea")
        .on("input change", function () {
            $("#formError").text("");
        });

    // Validate the form before submission
    $("#registrationForm").on("submit", function (event) {

        const phone = $("#phone").val().trim();
        const fullName = $("#fullname").val().trim();
        const errorBox = $("#formError");

        errorBox.text("");

        if (fullName.length < 2) {
            event.preventDefault();
            errorBox.text("Please enter your full name.");
            $("#fullname").focus();
            return;
        }

        if (!/^[6-9][0-9]{9}$/.test(phone)) {
            event.preventDefault();
            errorBox.text("Enter a valid 10-digit Indian mobile number.");
            $("#phone").focus();
            return;
        }

        if (!$("#declaration").is(":checked")) {
            event.preventDefault();
            errorBox.text("Please accept the declaration.");
            $("#declaration").focus();
            return;
        }

        // HTML required-field and input validation
        if (!this.checkValidity()) {
            event.preventDefault();
            errorBox.text("Please check and complete all required fields.");
            this.reportValidity();
            return;
        }

        // Allow normal form submission to process.php
    });

    // Reset form feedback
    $("#registrationForm").on("reset", function () {
        $("#formError").text("");
    });

});
