
$(document).ready(function() {

    const form = $("#regForm");

    // Handle form submission
    form.on("submit", function(e) {

        e.preventDefault();

        const button = $("#submitBtn");

        button.prop("disabled", true);
        button.text("Submitting...");

        // Send form data to PHP
        $.ajax({
            url: "register.php",
            type: "POST",
            data: form.serialize(),
            headers: {
                "X-Requested-With": "XMLHttpRequest"
            },

            success: function(response) {

                // Display PHP response
                $("#result").html(response);

                // Scroll to result
                $("#result")[0].scrollIntoView({
                    behavior: "smooth"
                });
            },

            error: function() {

                $("#result").html(
                    '<div class="result error">' +
                    '<h2>Submission Failed</h2>' +
                    '<p>Unable to connect to the server. Try again.</p>' +
                    '</div>'
                );
            },

            complete: function() {

                button.prop("disabled", false);
                button.text("Submit Application");
            }
        });

    });

    // Clear result when form is reset
    form.on("reset", function() {
        $("#result").empty();
    });

});
