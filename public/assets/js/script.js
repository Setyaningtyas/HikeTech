// Notifikasi ketika tombol diklik
document.addEventListener("DOMContentLoaded", function () {
    const buttons = document.querySelectorAll(".btn-detail");

    buttons.forEach(function (button) {
        button.addEventListener("click", function () {
            console.log("Pengguna melihat detail produk");
        });
    });
});
