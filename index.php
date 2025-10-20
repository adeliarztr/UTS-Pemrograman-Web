<?php
// ====== KONEKSI KE DATABASE POSTGRESQL ======
$conn = pg_connect("host=localhost port=5432 dbname=Latar_Candi user=postgres password=12345");

if (!$conn) {
  die(" Koneksi ke database gagal: " . pg_last_error());
}

// ambil data dari tabel tb_pelanggan
$result = pg_query($conn, "SELECT * FROM tb_pelanggan");
?>
<!DOCTYPE html>
<html>

<head>
    <title>Latar Candi Cafe Singosari</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <!-- Navbar -->
    <header>
        <nav class="navbar">
            <div class="logo">
                <img src="images/logo.png" alt="Logo Café" />
                <h2>Latar Candi Singosari</h2>
            </div>
            <ul class="nav-links">
                <li><a href="#home">Home</a></li>
                <li><a href="#menu">Menu</a></li>
                <li><a href="#about">About</a></li>
                <li><a href="#service">Service</a></li>
                <li><a href="#info">More Info</a></li>
            </ul>
        </nav>
    </header>

    <!-- Home -->
    <section id="home" class="home">
        <div class="overlay"></div>
        <div class="content">
            <h1>Latar Candi Singhasari</h1>
            <p>Tempat hangat untuk menikmati sajian kopi dan kuliner terbaik dengan pemandangan bersejarah.</p>
            <a href="#menu" class="btn">Lihat Menu</a>
        </div>
    </section>

    <!-- Menu -->
    <section id="menu" class="section menu">
        <h2>Menu Best Seller</h2>
        <div class="menu-list">
            <div class="menu-item">
                <img src="images/Ken Umang (Affogato).png" alt="Ken Umang (Affogato)">
                <h3>Ken Umang (Affogato)</h3>
                <p> Kombinasi sempurna es krim vanilla yang manis creamy dengan intensitas espresso pilihan, booster
                    energi terbaikmu.</p>
                <span class="price">Rp 22.000</span>
            </div>
            <div class="menu-item">
                <img src="images/Avocad.png" alt="Avocado Smoothies">
                <h3>Avocado Smoothies</h3>
                <p>Smoothie alpukat yang creamy dan tebal, dipadukan dengan cokelat lezat di lapisan atas dan
                    disempurnakan dengan topping es krim vanilla.</p>
                <span class="price">Rp 18.000</span>
            </div>
            <div class="menu-item">
                <img src="images/Hazelnut coffe.png" alt="Hazelnut Coffee Cream">
                <h3>Hazelnut Coffee Cream</h3>
                <p> Minuman kopi modern yang menyajikan espresso dengan hint hazelnut yang mewah, diaduk dengan susu
                    creamy yang menyegarkan.</p>
                <span class="price">Rp 22.000</span>
            </div>
            <div class="menu-item">
                <img src="images/KelentingAbang.png" alt="Kelenting Abang">
                <h3>Kelenting Abang</h3>
                <p>Minuman dingin beraroma buah strawberry segar dengan sentuhan rasa asam manis yang sparkling dan
                    menyegarkan.</p>
                <span class="price">Rp 17.000</span>
            </div>
            <div class="menu-item">
                <img src="images/Beef Bulgogi.png" alt="Beef Bulgogi">
                <h3>Beef Bulgogi</h3>
                <p>Perpaduan daging sapi Bulgogi yang empuk berlumur saus manis gurih dengan nasi hangat dan segarnya
                    irisan sayuran.</p>
                <span class="price">Rp 35.000</span>
            </div>
            <div class="menu-item">
                <img src="images/Cromboloni Burger .png" alt="Cromboloni Burger">
                <h3>Cromboloni Burger</h3>
                <p>Rasakan sensasi Cromboloni butter yang lembut dan berlapis, dipadu daging ayam crispy, dan sayuran
                    segar dalam satu gigitan yang unik.</p>
                <span class="price">Rp 23.000</span>
            </div>
            <div class="menu-item">
                <img src="images/Nasi Jeruk Bebek Latar Candi.png" alt="Nasi Jeruk Bebek Latar Candi">
                <h3>Nasi Jeruk Bebek Latar Candi</h3>
                <p>Bebek goreng yang gurih dipadukan dengan nasi jeruk dan dua jenis sambal, sambal ijo dan sambal matah
                </p>
                <span class="price">Rp 28.000</span>
            </div>
            <div class="menu-item">
                <img src="images/Strawberry Cream.png" alt="Nareswari Toast">
                <h3>Nareswari Toast</h3>
                <p>Roti panggang tebal bertekstur flaky yang berlimpah saus strawberry manis dan krim chantilly lembut,
                    dengan scoop es krim vanilla.</p>
                <span class="price">Rp 22.000</span>
            </div>
        </div>
    </section>

    <!-- About -->
    <section id="about" class="section about">
        <h2>Tentang Kami</h2>
        <p>
            Latar Candi Singosari merupakan perpaduan harmonis antara warisan budaya dan kelezatan kuliner modern.
            Berdiri di kawasan Candi Singosari, kami menyajikan suasana otentik yang kental dengan sejarah,
            menawarkan kopi berkualitas serta hidangan lokal dan internasional.
        </p>
    </section>

    <!-- Feedback Form -->
    <section id="feedback" class="section feedback">
        <h2>Find Us & GET IN Touch</h2>
        <p>Kami sangat menghargai setiap pesan dan saran dari Anda!</p>
        <form id="feedbackForm">
            <input type="text" id="nama" name="nama" placeholder="Nama Anda" required>
            <input type="email" id="email" name="email" placeholder="Email Anda" required>
            <textarea id="pesan" name="pesan" rows="5" placeholder="Tulis pesan atau masukan di sini..."
                required></textarea>
            <button type="submit" class="btn">Kirim Feedback</button>
        </form>
    </section>

    <!-- Daftar Pelanggan -->
    <section id="pelanggan" class="section pelanggan">
        <h2>Daftar Member Setia Latar Candi Minggu ini </h2>
        <table border="1" cellpadding="8" cellspacing="0">
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Email</th>
                <th>No HP</th>
                <th>Alamat</th>
                <th>Tanggal Daftar</th>
            </tr>

    <?php
    while ($row = pg_fetch_assoc($result)) {
      echo "
      <tr>
        <td>{$row['id']}</td>
        <td>{$row['nama']}</td>
        <td>{$row['email']}</td>
        <td>{$row['no_hp']}</td>
        <td>{$row['alamat']}</td>
        <td>{$row['tanggal_daftar']}</td>
      </tr>";
    }
    ?>
        </table>
    </section>

    <!-- Service -->
    <section id="service" class="section service">
        <h2>Layanan Kami</h2>
        <div class="service-container">
            <div class="service-item">
                <img src="images/dinein.png" alt="Dine In Icon">
                <div>
                    <h3>Dine In</h3>
                    <p>Nikmati setiap suap hidangan lezat dan tegukan minuman segar Anda!
                        Rasakan ketenangan dan indahnya panorama Candi Singosari langsung dari tempat duduk Anda.</p>
                </div>
            </div>
            <div class="service-item">
                <img src="images/takeAway.png" alt="Take Away Icon">
                <div>
                    <h3>Take Away</h3>
                    <p>Bawa pulang kenikmatan menu favorit Anda, dari santapan hingga minuman.
                        Kami pastikan pesanan Anda tetap fresh, hangat, dan siap dinikmati di manapun.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- More Info -->
    <footer id="info" class="footer">
        <div class="footer-map">
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3952.065184079246!2d112.66126661002171!3d-7.888249492101568!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd62befb5ad0fa9%3A0x6a9753742a1d6b06!2sLatar%20Candi%20Singhasari!5e0!3m2!1sid!2sid!4v1760158240896!5m2!1sid!2sid"
                width="100%" height="300" style="border:0; border-radius:10px;" allowfullscreen="" loading="lazy"
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
            <p><a href="https://maps.app.goo.gl/gMw8X4Kpz2GVzdFc6" target="_blank">Lihat di Google Maps</a></p>
        </div>

        <!-- Kolom Kanan: Sosial Media -->
        <div class="footer-info">
            <h2>Ikuti Kami</h2>

            <p>
                <img src="images/ig.png" alt="Instagram Icon" class="social-icon">
                <a href="https://www.instagram.com/latarcandi.singhasari" target="_blank">@latarcandi.singhasari</a>
            </p>

            <p>
                <img src="images/tiktok.png" alt="TikTok Icon" class="social-icon">
                <a href="https://www.tiktok.com/@latarcandi" target="_blank">@latarcandi</a>
            </p>
        </div>

    </footer>

</body>
<script src="script.js"></script>

</html>