const submitForm = async (form) => {
    event.preventDefault();
    const $form = $(form);
    const $btn = $form.find('[type="submit"]');
    $form.find(".error-msg").html("");
    const URL = $form.attr("action");
    const formData = $form.serialize();
    try {
        $btn.prop("disabled", true).addClass("opacity-50 cursor-not-allowed"); // Disable button
        const response = await $.post(`${URL}`, formData);

        if (response.status) {
            $form.find("#balance").html(response.data.balance);
            $form.find("#success-msg").removeClass("hidden");
            $form[0].reset();
            $(".user-balance").html(response.data.balance); // show the balance on initial tab
            setTimeout(() => {
                $form.find("#success-msg").addClass("hidden");
            }, 3000); // hides success message after 0.5s

            return;
        }
        // If response.status is false, throw a controlled error
        throw new Error("Unexpected server response");
    } catch (error) {
        console.log(error);
        processError(error, form);
    } finally {
        $btn.prop("disabled", false).removeClass(
            "opacity-50 cursor-not-allowed"
        ); // Enable Button

        // refresh the datatable
        $("#statements-table").DataTable().ajax.reload(null, false); // false = keep current page
    }
};

const processError = (errors, form) => {
    let msg = "Server Error, Please try again later!";
    if (errors.status === 422) {
        msg = errors.responseJSON.message;
    }

    $(form).find(".error-msg").html(msg);
};
