<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Peminjaman - FIK UPN Veteran Jakarta</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body class="bg-light">

    <?php
        include 'component/navbar.php'
    
    ?>
    

    <!-- Scrolling Text Alert -->
    <div class="bg-warning text-dark py-2" style="margin-top: 70px; overflow: hidden;">
        <div class="marquee-container">
            <marquee behavior="scroll" direction="left" scrollamount="5">
                <strong>PERHATIAN:</strong> 
                Sebelum menggunakan sistem peminjaman, harap baca cara penggunaan terlebih dahulu untuk menghindari kesalahan dalam proses peminjaman. 
                Terima kasih atas perhatiannya! 
                <span class="mx-4">|</span>
                <strong><i class="bi bi-exclamation-triangle-fill me-2"></i>PENTING:</strong> 
                Pastikan data yang Anda masukkan sudah benar sebelum mengajukan peminjaman.
            </marquee>
        </div>
    </div>

    <!-- Hero Section -->
    <section class="bg-white" style="padding-top: 30px;">
        <div class="container py-5">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <h1 class="display-4 fw-bold text-dark mb-4">
                        Sistem Peminjaman<br>
                        <span class="text-primary">Ruangan & Sarpras</span>
                    </h1>
                    <p class="lead text-muted mb-4">
                        Sistem ini menyediakan layanan peminjaman ruangan dan sarana prasarana di lingkungan Fakultas Ilmu Komputer UPN Veteran Jakarta secara mudah dan terintegrasi.
                    </p>
                    
                </div>
                <div class="col-lg-6">
                    <img src="assets/img/fik.webp" alt="FIK Building" class="img-fluid rounded">
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-5 bg-light" id="features">
        <div class="container py-5">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold text-dark">Fitur Unggulan</h2>
                <p class="lead text-muted">Kemudahan dalam satu sistem terintegrasi</p>
            </div>
            
            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="card border-0 shadow-sm h-100 text-center p-4 bg-primary ">
                        <div class="card-body ">
                            <div class="text-white rounded-3 d-inline-flex p-3 mb-3">
                                <i class="bi bi-lightning-charge-fill fs-1"></i>
                            </div>
                            <h5 class="card-title fw-bold text-white">Proses Cepat</h5>
                            <p class="card-text text-white">Ajukan peminjaman dalam hitungan menit dengan proses yang mudah dan efisien</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-3">
                    <div class="card border-0 shadow-sm h-100 text-center p-4 bg-success ">
                        <div class="card-body">
                            <div class="text-white rounded-3 d-inline-flex p-3 mb-3">
                                <i class="bi bi-calendar-check fs-1"></i>
                            </div>
                            <h5 class="card-title fw-bold text-white">Real-time Booking</h5>
                            <p class="card-text text-white">Lihat ketersediaan ruangan secara real-time dan hindari bentrok jadwal</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-3">
                    <div class="card border-0 shadow-sm h-100 text-center p-4 bg-info">
                        <div class="card-body">
                            <div class=" text-white rounded-3 d-inline-flex p-3 mb-3">
                                <i class="bi bi-shield-check fs-1"></i>
                            </div>
                            <h5 class="card-title fw-bold text-white">Aman & Terpercaya</h5>
                            <p class="card-text text-white">Data Anda aman dengan sistem keamanan yang terjamin</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-3">
                    <div class="card border-0 shadow-sm h-100 text-center p-4 bg-warning">
                        <div class="card-body">
                            <div class="text-white rounded-3 d-inline-flex p-3 mb-3">
                                <i class="bi bi-bell fs-1"></i>
                            </div>
                            <h5 class="card-title fw-bold text-white">Notifikasi Status</h5>
                            <p class="card-text text-white">Dapatkan update status peminjaman Anda secara otomatis</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Steps Section -->
    <section class="py-5 bg-white" id="panduan">
        <div class="container py-5">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold text-dark">Cara Menggunakan</h2>
                <p class="lead text-muted">4 langkah mudah untuk meminjam ruangan atau sarpras</p>
            </div>
            
            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="card border-0 shadow-sm h-100 text-center p-4">
                        <div class="card-body">
                            <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                <span class="fs-3 fw-bold">1</span>
                            </div>
                            <h5 class="card-title fw-bold">Pilih Menu</h5>
                            <p class="card-text text-muted">Pilih menu Pinjam Ruangan atau Pinjam Sarpras sesuai kebutuhan Anda</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-3">
                    <div class="card border-0 shadow-sm h-100 text-center p-4">
                        <div class="card-body">
                            <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                <span class="fs-3 fw-bold">2</span>
                            </div>
                            <h5 class="card-title fw-bold">Isi Formulir</h5>
                            <p class="card-text text-muted">Lengkapi data diri dan detail peminjaman dengan benar</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-3">
                    <div class="card border-0 shadow-sm h-100 text-center p-4">
                        <div class="card-body">
                            <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                <span class="fs-3 fw-bold">3</span>
                            </div>
                            <h5 class="card-title fw-bold">Upload Dokumen</h5>
                            <p class="card-text text-muted">Upload KAK atau dokumen pendukung jika diperlukan</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-3">
                    <div class="card border-0 shadow-sm h-100 text-center p-4">
                        <div class="card-body">
                            <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                <span class="fs-3 fw-bold">4</span>
                            </div>
                            <h5 class="card-title fw-bold">Tunggu Persetujuan</h5>
                            <p class="card-text text-muted">Admin akan memproses dan memberikan konfirmasi peminjaman Anda</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-5 bg-primary text-white">
        <div class="container py-4">
            <div class="row text-center g-4">
                <div class="col-6 col-md-3">
                    <div class="p-3">
                        <h2 class="display-3 fw-bold mb-2">2</h2>
                        <p class="fs-5 mb-0">Gedung</p>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="p-3">
                        <h2 class="display-3 fw-bold mb-2">20+</h2>
                        <p class="fs-5 mb-0">Ruangan</p>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="p-3">
                        <h2 class="display-3 fw-bold mb-2">50+</h2>
                        <p class="fs-5 mb-0">Sarpras</p>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="p-3">
                        <h2 class="display-3 fw-bold mb-2">100+</h2>
                        <p class="fs-5 mb-0">Pengguna</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-4">
                    <h5 class="fw-bold mb-3">Sistem Peminjaman FIK</h5>
                    <p class="text-white-50">
                        Fakultas Ilmu Komputer<br>
                        UPN Veteran Jakarta
                    </p>
                </div>
                <div class="col-md-4">
                    <h5 class="fw-bold mb-3">Menu</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="pinjam_ruangan.php" class="text-white-50 text-decoration-none">Pinjam Ruangan</a></li>
                        <li class="mb-2"><a href="pinjam_sarpras.php" class="text-white-50 text-decoration-none">Pinjam Sarpras</a></li>
                        <li class="mb-2"><a href="#panduan" class="text-white-50 text-decoration-none">Panduan</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h5 class="fw-bold mb-3">Kontak</h5>
                    <p class="text-white-50 mb-2">
                        <i class="bi bi-envelope me-2"></i>fik@upnvj.ac.id
                    </p>
                    <p class="text-white-50 mb-2">
                        <i class="bi bi-telephone me-2"></i>(021) 7656971
                    </p>
                    <p class="text-white-50 mb-0">
                        <i class="bi bi-geo-alt me-2"></i>Jakarta Selatan
                    </p>
                </div>
            </div>
            <hr class="border-secondary my-4">
            <div class="text-center text-white-50">
                <p class="mb-0">© 2025 Sistem Peminjaman FIK UPN Veteran Jakarta. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
