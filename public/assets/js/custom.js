document.getElementById("btnSubmit").addEventListener("click", function () {
    this.disabled = true; // Disable button

    // Show spinner, hide text
    document.getElementById("btnSpinner").classList.remove("d-none");
    document.getElementById("btnSave").classList.add("d-none");
    document.getElementById("btnText").innerText = "Loading...";

    // Submit form
    this.closest("form").submit();
});
