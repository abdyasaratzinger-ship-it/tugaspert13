<link rel="stylesheet" href="style.css"> 

<?php include 'header.php'; ?>

<main>
    

    <section id="about-me-section" class="content-section about-me">
              <div class="container">
        <h2 class="section-title">ABOUT ME</h2>
    </div>
    <div class="container about-container">
    

        <div class="about-photo-wrapper">
            <img src="asset/adix.jpeg" alt="" class="profile-photo">
        </div>

        <div class="about-content-wrapper">
            
            <h2 class="main-title-about">Adix Studio (Adix)</h2>
            
            <p class="intro-text">
                Halo! Saya Abdyasya Ratzinger Kahulubi, seorang Mahasiswa Unpam Semester 5
            </p>

            <div class="info-cards-grid">
                <div class="info-card">
                    <i class="fas fa-calendar-alt"></i>
                    <span class="card-label">Lahir</span>
                    <span class="card-value">20 Juni 2004</span>
                </div>
                <div class="info-card">
                    <i class="fas fa-heart"></i>
                    <span class="card-label">Hobi</span>
                    <span class="card-value">Tidur</span>
                </div>
                <div class="info-card">
                    <i class="fas fa-map-marker-alt"></i>
                    <span class="card-label">Domisili</span>
                    <span class="card-value">Bogor, Indonesia</span>
                </div>
                <div class="info-card">
                    <i class="fas fa-code"></i>
                    <span class="card-label">Keahlian Utama</span>
                    <span class="card-value">tidur juga</span>
                </div>
            </div>

            <div class="social-icons-about">
                <a href="https://x.com/adix125i" target="_blank" class="sosmed-icon"><i class="fab fa-twitter"></i></a>
                <a href="https://www.instagram.com/adixly" target="_blank" class="sosmed-icon"><i class="fab fa-instagram"></i></a>
                <a href="https://www.tiktok.com/@akunnbaikk1" target="_blank" class="sosmed-icon"><i class="fab fa-tiktok"></i></a>
            </div>

        </div> </div>
</section>

<?php include 'tugas.php'; ?>

       
<section id="bagian-submit" class="content-section"> 
    <div style="max-width: 600px; margin: 0 auto;" class="contact-wrapper">
        
        <h2 class="section-title" style="color: #ffffff; text-align: center; font-weight: 700; margin-bottom: 5px;">Form Kontak</h2>

        <p style="color: #bdc3c7; text-align: center; margin-bottom: 30px; font-size: 15px;">
            Gunakan formulir ini untuk mengirimkan saran, kritik, atau pesan kepada kami.
        </p>

        <form action="process_form.php" 
              method="POST" 
              class="contact-form-new"> 
        
            <div class="form-group">
                <label for="nama">Nama Lengkap:</label>
                <input type="text" id="nama" name="nama" placeholder="Contoh: abdyasya ratzinger" required>
            </div>

            <div class="form-group">
                <label for="media_sosial">Media Sosial (Contoh: @username):</label>
                <input type="text" id="media_sosial" name="media_sosial" placeholder="Contoh: @adixly" required>
            </div>

            <div class="form-group">
                <label for="jenis_kelamin_select">Jenis Kelamin:</label>
                <select id="jenis_kelamin_select" name="jenis_kelamin" required>
                    <option value="" disabled selected>--- Pilih Salah Satu ---</option> 
                    <option value="Pria">Pria</option>
                    <option value="Wanita">Wanita</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="saran">Saran / Pesan:</label>
                <textarea id="saran" name="saran" rows="8" placeholder="Tulis saran atau pesanmu di sini..." required></textarea>
            </div>

            <button type="submit" class="submit-btn-new">Kirim Saran</button>
        </form>
        
        <?php
              // FUNGSI PHP TIDAK DIUBAH
              if (isset($_GET['status']) && $_GET['status'] == 'sukses') {
                  echo "<p class='success-message'>✅ Saran berhasil dikirim dan tersimpan!</p>";
              }
        ?>

    </div>
</section>

<iframe name="hidden_iframe" id="hidden_iframe" style="display:none;" 
        onload="if(submitted) {
                    // Redirect kembali ke halaman utama dengan status sukses
                    window.location.href = 'index.php?status=sukses#contact-form-section'; 
                }">
</iframe>

<script>
    var submitted = false; // Variabel global untuk menandakan submission
    // Tambahkan script untuk form submission ke iframe jika belum ada
    document.querySelector('.contact-form-new').target = 'hidden_iframe'; // Ini harus ada!
    document.querySelector('.contact-form-new').addEventListener('submit', function() {
        submitted = true;
    });
</script>
        </div>
</main>

<?php include 'footer.php'; ?>
<script src="script.js"></script>
