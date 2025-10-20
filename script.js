// --- Pop-up Feedback ---
document.addEventListener("DOMContentLoaded", () => {
  const form = document.getElementById("feedbackForm");

  form.addEventListener("submit", (e) => {
    e.preventDefault(); // supaya tidak reload halaman

    alert("Terima kasih banyak atas pesan dan feedback yang Anda berikan.\nMasukan Anda sangat berharga bagi kami, dan tim kami akan segera memprosesnya.\nKami berkomitmen untuk terus menyajikan yang terbaik di Latar Candi Singosari.");

    form.reset(); 
  });
});


const menuItems = document.querySelectorAll(".menu-item");
function checkScroll() {
  const triggerBottom = window.innerHeight * 0.85; // di mulai mulai 85% saat layar

  menuItems.forEach(item => {
    const boxTop = item.getBoundingClientRect().top;

    if (boxTop < triggerBottom) {
      item.classList.add("show");
    } else {
      item.classList.remove("show");
    }
  });    
}

window.addEventListener("scroll", checkScroll);
checkScroll(); 




