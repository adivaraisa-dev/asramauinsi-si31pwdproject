// Ambil elemen popup dan isinya
const popup = document.getElementById("imagePopup");
const popupImg = document.getElementById("popupImg");

// Ambil semua gambar yang ada di dalam galeri (sesuaikan class-nya dengan HTML Anda)
const galleryImages = document.querySelectorAll(".gallery-item img");

// Pasang event klik pada setiap gambar
galleryImages.forEach((img) => {
  img.addEventListener("click", function () {
    popup.style.display = "flex"; // Tampilkan popup
    popupImg.src = this.src; // Masukkan gambar yang diklik ke dalam popup
  });
});

// Fungsi untuk menutup popup saat tombol X atau area gelap diklik
function closePopup() {
  popup.style.display = "none";
}
