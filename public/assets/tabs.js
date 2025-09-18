function switchTab(tabName) {
    // Hide all tab contents
    $(".tabs").addClass("hidden");

    // Remove active state from all tab buttons
    $(".tab-button").each(function () {
        $(this)
            .removeClass("text-blue-600 bg-blue-50 border-b-2 border-blue-600")
            .addClass("text-gray-600");

        if ($(this).data("tab") === "logout") {
            $(this).removeClass("text-gray-600").addClass("text-red-600");
        }
    });

    const tab = tabName + "-tab";
    console.log(tab)
    // Show selected tab content
    $("#" + tab).removeClass("hidden");

    // Add active state to selected tab button
    const $activeButton = $(`.tab-button[data-tab="${tabName}"]`);
    if (tabName === "logout") {
        $activeButton
            .removeClass("text-red-600")
            .addClass("text-red-700 bg-red-50");
    } else {
        $activeButton
            .removeClass("text-gray-600")
            .addClass("text-blue-600 bg-blue-50 border-b-2 border-blue-600");
    }
}

// Add click event listeners to tab buttons
$(document).on("click", ".tab-button", function () {
    switchTab($(this).data("tab"));
});
