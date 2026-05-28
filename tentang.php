<?php
// Mulai session untuk menyimpan data sementara antar request
session_start();

// Memuat konfigurasi koneksi database (file config.php harus menyediakan $koneksi)
require_once 'config.php'; 

// Variabel untuk menampung pesan sukses / error setelah submit
$pesan = '';

// Bagian ini menangani submit form pendaftaran (method POST)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_daftar'])) {
    // Periksa koneksi database sebelum memproses data
    if (!$koneksi) {
        $pesan = 'error|Database tidak terhubung. Periksa konfigurasi.';
    } else {
        // Ambil data langsung dari POST (sanitasi otomatis dilakukan oleh Prepared Statements)
        $nama    = $_POST['nama'];
        $kelas   = $_POST['kelas'];
        $jurusan = $_POST['jurusan'];
        $nis     = $_POST['nis'];
        $email   = $_POST['email'];
        $telepon = $_POST['telepon'];
        $alasan  = $_POST['alasan'];
        
        // Pastikan tabel 'pendaftaran' ada, jika belum buat tabel baru
        $check_table = mysqli_query($koneksi, "SHOW TABLES LIKE 'pendaftaran'");
        if (mysqli_num_rows($check_table) == 0) {
            $sql_create = "CREATE TABLE IF NOT EXISTS pendaftaran (
                id INT AUTO_INCREMENT PRIMARY KEY,
                nama VARCHAR(100) NOT NULL,
                kelas VARCHAR(10) NOT NULL,
                jurusan VARCHAR(50) NOT NULL,
                nis VARCHAR(20) NOT NULL UNIQUE,
                email VARCHAR(100) NOT NULL,
                telepon VARCHAR(20) NOT NULL,
                pengalaman TEXT,
                alasan TEXT NOT NULL,
                tanggal_daftar TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )";
            mysqli_query($koneksi, $sql_create);
        }
        
        // MENGGUNAKAN PREPARED STATEMENT AGAR AMAN DARI SQL INJECTION
        $sql = "INSERT INTO pendaftaran (nama, kelas, jurusan, nis, email, telepon, alasan) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($koneksi, $sql);
        
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "sssssss", $nama, $kelas, $jurusan, $nis, $email, $telepon, $alasan);
            
            if (mysqli_stmt_execute($stmt)) {
                $pesan = 'success|🎉 Pendaftaran berhasil! Data telah disimpan.';
                $_POST = array(); // Reset form
            } else {
                $error_msg = mysqli_stmt_error($stmt);
                if (strpos($error_msg, 'Duplicate entry') !== false || mysqli_errno($koneksi) == 1062) {
                    $pesan = 'error|❌ NIS sudah terdaftar. Gunakan NIS yang berbeda.';
                } else {
                    $pesan = 'error|❌ Gagal: ' . $error_msg;
                }
            }
            mysqli_stmt_close($stmt);
        } else {
            $pesan = 'error|❌ Gagal mempersiapkan query: ' . mysqli_error($koneksi);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang - Ekstra Petanque</title>
    <link rel="stylesheet" href="style.css">
    <style>
    /* Gaya modal dan isi modal */
    .modal { 
        display: none; 
        position: fixed; 
        z-index: 1000; 
        left: 0; 
        top: 0; 
        width: 100%; 
        height: 100%; 
        background: rgba(0,0,0,0.8); 
    }
    .modal-content { 
        background: white; 
        margin: 30px auto; 
        padding: 30px; 
        width: 90%; 
        max-width: 600px; 
        max-height: 80vh; 
        overflow-y: auto; 
        border-radius: 15px; 
        box-shadow: 0 10px 30px rgba(0,0,0,0.3);
    }
    .close { 
        float: right; 
        font-size: 28px; 
        cursor: pointer; 
        color: #e74c3c;
        background: #f8f9fa;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        text-align: center;
        line-height: 40px;
        transition: 0.3s;
        position: sticky;
        top: 0;
        z-index: 10;
    }
    .close:hover {
        background: #e74c3c;
        color: white;
        transform: rotate(90deg);
    }
    
    /* STYLE UNTUK SCROLLBAR MODAL */
    .modal-content::-webkit-scrollbar {
        width: 8px;
    }
    .modal-content::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }
    .modal-content::-webkit-scrollbar-thumb {
        background: #888;
        border-radius: 10px;
    }
    .modal-content::-webkit-scrollbar-thumb:hover {
        background: #555;
    }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <div class="logo-container">
                <img src="logo.png" alt="Logo Sekolah" class="logo">
                <div class="logo-text">
                    <h1>EKSTRA PETANQUE</h1>
                </div>
            </div>
            <nav>
                <a href="index.php">BERANDA</a>
                <a href="tentang.php" class="active">TENTANG</a>
                <a href="prestasi.php">PRESTASI</a>
            </nav>
        </div>
    </header>

    <section class="content">
        <div class="container">
            <h2>TENTANG EKSTRA PETANQUE</h2>
            
            <div class="about-content">
                <p style="text-align:center; font-size: 1.2rem; color: #555;">
                    Ekstrakurikuler Petanque SMK Negeri 1 Denpasar adalah wadah bagi siswa untuk mengembangkan bakat, strategi, dan sportivitas dalam olahraga Petanque.
                </p>
                
                <div class="about-grid">
                    <!-- Visi -->
                    <div class="about-card">
                        <h3>🎯 VISI</h3>
                        <p>Membentuk siswa berprestasi dengan karakter sportif, disiplin, dan berintegritas tinggi melalui olahraga Petanque.</p>
                    </div>
                    
                    <!-- Misi -->
                    <div class="about-card">
                        <h3>📋 MISI</h3>
                        <ul>
                            <li>Melatih teknik dasar dan lanjutan petanque</li>
                            <li>Mengembangkan sportivitas dan fair play</li>
                            <li>Mempersiapkan atlet untuk kompetisi</li>
                            <li>Membangun kerjasama tim dan kepemimpinan</li>
                            <li>Menjaga kesehatan fisik dan mental siswa</li>
                        </ul>
                    </div>
                    
                    <!-- Jadwal -->
                    <div class="about-card">
                        <h3>📅 JADWAL LATIHAN</h3>
                        <p><strong>Hari:</strong> Jumat & Sabtu</p>
                        <p><strong>Waktu:</strong> 15.00 - 17.00 WIB</p>
                        <p><strong>Tempat:</strong> Lapangan SMKN 1 Denpasar</p>
                        <p><strong>Durasi:</strong> 2 jam/sesi</p>
                    </div>
                    
                    <!-- Keanggotaan -->
                    <div class="about-card">
                        <h3>👥 KEANGGOTAAN</h3>
                        <p>Terbuka untuk semua siswa SMKN 1 Denpasar:</p>
                        <ul>
                            <li>Kelas X, XI, XII</li>
                            <li>Semua jurusan (TKJ, RPL, MM, dll)</li>
                            <li>Pemula dan berpengalaman</li>
                            <li>Minimal 1 tahun sisa studi</li>
                        </ul>
                    </div>
                    
                    <!-- Manfaat -->
                    <div class="about-card">
                        <h3>🌟 MANFAAT</h3>
                        <ul>
                            <li>Meningkatkan strategi dan konsentrasi</li>
                            <li>Melatih ketepatan dan koordinasi</li>
                            <li>Mengembangkan kerjasama tim</li>
                            <li>Pengalaman organisasi dan kepemimpinan</li>
                            <li>Sertifikat dan piagam prestasi</li>
                            <li>Networking dengan atlet lain</li>
                        </ul>
                    </div>
                    
                    <!-- Informasi & Pendaftaran -->
                    <div class="about-card">
                        <h3>📝 INFORMASI & PENDAFTARAN</h3>
                        <p><strong>📅 Pendaftaran:</strong> Dibuka setiap semester</p>
                        <p><strong>💰 Biaya:</strong> GRATIS (disubsidi sekolah)</p>
                        <p><strong>📍 Lokasi:</strong> Lapangan Petanque Lumintang</p>
                        <p><strong>📞 Kontak:</strong> 0812-3843-8800 (Kak Raka)</p>
                        
                        <button class="btn" onclick="bukaForm()" style="margin-top:20px; width:100%; padding:15px; font-size:1.1rem;">
                            📋 DAFTAR SEKARANG
                        </button>
                        
                        <p style="margin-top:10px; font-size:0.9rem; color:#666;">
                            *Formulir akan dibuka dalam popup
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- MODAL FORM -->
    <div id="modalForm" class="modal">
        <div class="modal-content">
            <span class="close" onclick="tutupForm()">&times;</span>
            <h2 style="color: #2c3e50; margin-bottom: 20px;">📝 FORMULIR PENDAFTARAN</h2>
            <p style="color: #666; margin-bottom: 25px;">Isi data dengan benar. Tanda * wajib diisi.</p>
            
            <?php if ($pesan): 
                $type = explode('|', $pesan)[0];
                $message = explode('|', $pesan)[1];
            ?>
                <div style="
                    background: <?php echo $type=='success'?'#d4edda':'#f8d7da'; ?>;
                    color: <?php echo $type=='success'?'#155724':'#721c24'; ?>;
                    padding: 15px;
                    margin-bottom: 20px;
                    border-radius: 8px;
                    border: 1px solid <?php echo $type=='success'?'#c3e6cb':'#f5c6cb'; ?>;
                    font-weight: 500;
                ">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="" onsubmit="return validateForm()">
                <!-- Nama -->
                <div style="margin-bottom:20px;">
                    <label style="display:block; margin-bottom:8px; font-weight:600; color:#2c3e50;">
                        Nama Lengkap *
                    </label>
                    <input type="text" name="nama" 
                           value="<?php echo isset($_POST['nama']) ? htmlspecialchars($_POST['nama']) : ''; ?>"
                           style="width:100%; padding:12px; border:2px solid #ddd; border-radius:8px; font-size:1rem;"
                           placeholder="Masukkan nama lengkap"
                           required>
                </div>
                
                <!-- Kelas dan Jurusan -->
                <div style="display:flex; gap:15px; margin-bottom:20px;">
                    <div style="flex:1;">
                        <label style="display:block; margin-bottom:8px; font-weight:600; color:#2c3e50;">
                            Kelas *
                        </label>
                        <select name="kelas" style="width:100%; padding:12px; border:2px solid #ddd; border-radius:8px; font-size:1rem;" required>
                            <option value="">-- Pilih Kelas --</option>
                            <option value="X" <?php echo (isset($_POST['kelas']) && $_POST['kelas']=='X')?'selected':''; ?>>X</option>
                            <option value="XI" <?php echo (isset($_POST['kelas']) && $_POST['kelas']=='XI')?'selected':''; ?>>XI</option>
                            <option value="XII" <?php echo (isset($_POST['kelas']) && $_POST['kelas']=='XII')?'selected':''; ?>>XII</option>
                        </select>
                    </div>
                    
                    <div style="flex:1;">
                        <label style="display:block; margin-bottom:8px; font-weight:600; color:#2c3e50;">
                            Jurusan *
                        </label>
                        <select name="jurusan" style="width:100%; padding:12px; border:2px solid #ddd; border-radius:8px; font-size:1rem;" required>
                            <option value="">-- Pilih Jurusan --</option>
                            <option value="TKJ" <?php echo (isset($_POST['jurusan']) && $_POST['jurusan']=='TKJ')?'selected':''; ?>>TKJ</option>
                            <option value="RPL" <?php echo (isset($_POST['jurusan']) && $_POST['jurusan']=='RPL')?'selected':''; ?>>RPL</option>
                            <option value="MM" <?php echo (isset($_POST['jurusan']) && $_POST['jurusan']=='MM')?'selected':''; ?>>MM</option>
                            <option value="AKL" <?php echo (isset($_POST['jurusan']) && $_POST['jurusan']=='AKL')?'selected':''; ?>>AKL</option>
                            <option value="OTKP" <?php echo (isset($_POST['jurusan']) && $_POST['jurusan']=='OTKP')?'selected':''; ?>>OTKP</option>
                            <option value="BDP" <?php echo (isset($_POST['jurusan']) && $_POST['jurusan']=='BDP')?'selected':''; ?>>BDP</option>
                            <option value="Lainnya" <?php echo (isset($_POST['jurusan']) && $_POST['jurusan']=='Lainnya')?'selected':''; ?>>Lainnya</option>
                        </select>
                    </div>
                </div>
                
                <!-- NIS (POLA DIPERBAIKI: Menerima 5-15 digit agar tidak terkunci) -->
                <div style="margin-bottom:20px;">
                    <label style="display:block; margin-bottom:8px; font-weight:600; color:#2c3e50;">
                        NIS (Nomor Induk Siswa) *
                    </label>
                    <input type="text" name="nis" id="nis"
                           value="<?php echo isset($_POST['nis']) ? htmlspecialchars($_POST['nis']) : ''; ?>"
                           style="width:100%; padding:12px; border:2px solid #ddd; border-radius:8px; font-size:1rem;"
                           placeholder="Contoh: 202312345"
                           required
                           pattern="[0-9]{5,15}"
                           title="Masukkan 5 sampai 15 digit angka NIS">
                    <small style="color:#666; font-size:0.9rem;">* Berupa digit angka (minimal 5 digit)</small>
                </div>
                
                <!-- Email dan Telepon -->
                <div style="display:flex; gap:15px; margin-bottom:20px;">
                    <div style="flex:1;">
                        <label style="display:block; margin-bottom:8px; font-weight:600; color:#2c3e50;">
                            Email *
                        </label>
                        <input type="email" name="email" 
                               value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
                               style="width:100%; padding:12px; border:2px solid #ddd; border-radius:8px; font-size:1rem;"
                               placeholder="nama@example.com"
                               required>
                    </div>
                    
                    <div style="flex:1;">
                        <label style="display:block; margin-bottom:8px; font-weight:600; color:#2c3e50;">
                            WhatsApp *
                        </label>
                        <input type="tel" name="telepon" 
                               value="<?php echo isset($_POST['telepon']) ? htmlspecialchars($_POST['telepon']) : ''; ?>"
                               style="width:100%; padding:12px; border:2px solid #ddd; border-radius:8px; font-size:1rem;"
                               placeholder="081234567890"
                               required
                               pattern="[0-9]{10,14}"
                               title="Masukkan 10-14 digit nomor HP/WhatsApp">
                    </div>
                </div>
                
                <!-- Alasan Bergabung -->
                <div style="margin-bottom:20px;">
                    <label style="display:block; margin-bottom:8px; font-weight:600; color:#2c3e50;">
                        Alasan Bergabung *
                    </label>
                    <textarea name="alasan" id="alasan"
                              style="width:100%; padding:12px; border:2px solid #ddd; border-radius:8px; font-size:1rem; height:120px;"
                              placeholder="Jelaskan alasan Anda ingin bergabung dengan Ekstra Petanque..."
                              required><?php echo isset($_POST['alasan']) ? htmlspecialchars($_POST['alasan']) : ''; ?></textarea>
                    <small style="color:#666; font-size:0.9rem;">* Minimal gunakan 20 karakter agar alasan jelas</small>
                </div>
                
                <!-- Syarat dan Ketentuan -->
                <div style="margin-bottom:25px; padding:15px; background:#f8f9fa; border-radius:8px;">
                    <h4 style="color:#2c3e50; margin-bottom:10px;">📋 SYARAT & KETENTUAN</h4>
                    <div style="display:flex; align-items:flex-start; gap:10px;">
                        <input type="checkbox" name="setuju" id="setuju" required
                               style="margin-top:5px; width:20px; height:20px;">
                        <label for="setuju" style="color:#555; line-height:1.5;">
                            Saya menyatakan bahwa data yang diisi adalah benar dan siap mengikuti 
                            seluruh kegiatan Ekstra Petanque dengan penuh tanggung jawab. Saya akan 
                            mematuhi peraturan dan jadwal yang telah ditetapkan.
                        </label>
                    </div>
                </div>
                
                <!-- Tombol Submit -->
                <button type="submit" name="submit_daftar" 
                    style="
                    background: linear-gradient(135deg, #27ae60 0%, #2ecc71 100%);
                    color: white;
                    width: 100%;
                    padding: 15px;
                    border: none;
                    border-radius: 8px;
                    font-size: 1.1rem;
                    font-weight: bold;
                    cursor: pointer;
                    transition: 0.3s;
                    box-shadow: 0 4px 15px rgba(39, 174, 96, 0.3);
                    margin-top: 20px;
                    margin-bottom: 30px;
                    "
                    onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 20px rgba(39, 174, 96, 0.4)';"
                    onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(39, 174, 96, 0.3)';">
                    📨 KIRIM PENDAFTARAN
                </button>
                
                <p style="text-align:center; margin-top:15px; color:#666; font-size:0.9rem;">
                    Data akan disimpan dalam database sekolah
                </p>
            </form>
        </div>
    </div>

    <footer>
        <div class="container">
            <p>Copyright &copy; 2025 - Ekstra Petanque SMK Negeri 1 Denpasar</p>
            <p>Developed with ❤️ by Nanda | Database Connected: <?php echo (isset($koneksi) && $koneksi) ? '✅' : '❌'; ?></p>
        </div>
    </footer>

    <script>
    function bukaForm() {
        document.getElementById('modalForm').style.display = 'block';
        document.body.style.overflow = 'hidden';
    }
    
    // Auto-buka form modal jika halaman reload membawa pesan error/sukses dari PHP
    <?php if ($pesan): ?>
    window.addEventListener('DOMContentLoaded', (event) => {
        bukaForm();
    });
    <?php endif; ?>
    
    function tutupForm() {
        document.getElementById('modalForm').style.display = 'none';
        document.body.style.overflow = 'auto';
    }
    
    // Validasi client-side (Checkbox & Panjang Alasan)
    function validateForm() {
        const checkbox = document.getElementById('setuju');
        const alasan = document.getElementById('alasan').value;

        if (!checkbox.checked) {
            alert('Anda harus menyetujui syarat dan ketentuan!');
            return false;
        }

        if (alasan.trim().length < 20) {
            alert('Mohon berikan alasan bergabung yang lebih jelas (minimal 20 karakter).');
            return false;
        }
        
        return true;
    }
    
    window.onclick = function(event) {
        var modal = document.getElementById('modalForm');
        if (event.target == modal) {
            tutupForm();
        }
    }
    
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            tutupForm();
        }
    });
    </script>
</body>
</html>