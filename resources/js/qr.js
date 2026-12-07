document.addEventListener("DOMContentLoaded", function () {
    const qrTrigger = document.getElementById("qr-trigger");

    if (qrTrigger) {
        qrTrigger.addEventListener("click", function () {
            // Schaltet die CSS-Klasse "zoomed" ein und aus
            this.classList.toggle("zoomed");
        });
    }
});
