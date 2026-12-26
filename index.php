<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Website Nagita</title>
    <script>
        try {
            const temaSimpan = localStorage.getItem("tema");
            if (temaSimpan) document.documentElement.setAttribute("data-bs-theme", temaSimpan);
        } catch (e) {}
    </script>
        
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
      crossorigin="anonymous">

      <style>
            :root{
                --sage: #d9e6d3;
                --sage-dark: #5d7d5b;
                --pink: #f9e1e5;
                --cream: #fdfaf7;
                --ink: #3a3531;
                --muted: #7a726b;
            }
            .btn-sage {
                background: var(--sage-dark);
                border: none;
                color: #fff;
            }
            body {
                background: var(--charm);
                color: var(--ink);
                font-family: "Segoe UI", system-ui, sans-serif;
            }
            .navbar { background: #fff; border-bottom: 1px solid #ece7dc; }
            .navbar-brand { font-weight: 700;color: var(--sage-dark) !important; }
            .nav-link { color: var(--muted) !important; }
            .nav-link:hover, .nav-link:focus-visible { color: var(--sage-dark) !important; }

            .hero { background: var(--sage); border-radius:1.5rem; }
           .kov-img {
                width: 100%;
                max-width: 180px;
                aspect-ratio: 1 / 1;
                object-fit: cover;
                border-radius: 0.75rem;
                box-shadow: 0 6px 16px rgba(46, 42, 38, .2);
                border: 4px solid #fff;
}

            .section-title { font-weight: 700; color: var(--sage-dark); }
 
    .article-card .card-img-top { aspect-ratio: 16 / 10; object-fit: cover; }
    .article-card .card-footer { background: #f7f5f0; font-size: .75rem; }
 
    .gallery-section { background: var(--pink); }
    .gallery-img {
      width: 100%;
      aspect-ratio: 3 / 2;
      max-width: 700px;
      margin: 0 auto;
      object-fit: cover;
      border-radius: 1rem;
    }
 
    .schedule-card { border: none; border-radius: .75rem; overflow: hidden; }
    .schedule-card .list-group-item { font-size: .9rem; }
 
    .profile-img {
      width: 220px;
      height: 220px;
      object-fit: cover;
      border-radius: 50%;
      border: 6px solid #fff;
      box-shadow: 0 10px 25px rgba(46, 42, 38, .15);
    }
 
    footer { background: #fff; border-top: 1px solid #ece7dc; }

            body { background: var(--body-bg); }
            .navbar { background: var(--nav-bg) !important; border-bottom-color: var(--border-c); }
            .navbar-brand { color: var(--brand) !important; }
            .hero { background: var(--sage); }
            .article-card .card-footer, footer .card-footer { background: var(--foot-bg); }
            .gallery-section { background: var(--pink); }
            footer { background: var(--nav-bg); border-top-color: var(--border-c); }
            footer .text-dark { color: var(--ink) !important; }
            .theme-btn { transition: all .2s ease; }

            [data-bs-theme="dark"] {
                --sage: #2f3d2e;
                --sage-dark: #9cc497;
                --pink: #3a2c31;
                --cream: #1b1d1f;
                --ink: #e8e4df;
                --muted: #a9a29b;
                --body-bg: #17191b;
                --nav-bg: #22252a;
                --foot-bg: #2a2e33;
                --border-c: #3a3e44;
                --brand: #9cc497;
            }
            [data-bs-theme="light"] {
                --body-bg: #ffffff;
                --nav-bg: #ffffff;
                --foot-bg: #f7f5f0;
                --border-c: #ece7dc;
                --brand: #5d7d5b;
            }
        </style>

</head>
<body>
        <nav class="navbar navbar-expand-lg sticky-top">
            <div class="container">
                <a class="navbar-brand" href="#">Daily Journal Nagita</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" 
                data-bs-target="#menu" aria-controls="menu" aria-expanded="false" aria-label="Buka Menu">
                 <span class="navbar-toggler-icon"></span>
                </button>
                
                <div class="collapse navbar-collapse" id="menu">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
                        <li class="nav-item"><a class="nav-link" href="#article">Article</a></li>
                        <li class="nav-item"><a class="nav-link" href="#gallery">Gallery</a></li>
                        <li class="nav-item"><a class="nav-link" href="#schedule">Schedule</a></li>
                        <li class="nav-item"><a class="nav-link" href="#profile">Profile</a></li>
                        <li class="nav-item d-flex align-items-center gap-2 ms-lg-2"><button id="btnLight" type="button" class="btn btn-sm btn-outline-secondary theme-btn">☀️ Light</button><button id="btnDark" type="button" class="btn btn-sm btn-outline-secondary theme-btn">🌙 Dark</button></li>
                        <li class="nav-item"><a class="nav-link text-danger" href="logout.php">Logout (<?= htmlspecialchars($_SESSION['username']) ?>)</a></li>
                    </ul>
                </div>
            </div>
        </nav>

<header id="home" class="container my-4">
    <div class="hero p-4 p-md-5">
        <div class="row align-items-center g-4">
            <div class="col-md-7">
                <h1 class="display-5 fw-bold mb-3">Catat Kenangan, Simpan setiap hari</h1>
                <p class="fs-5 text-secondary mb-4">Mencatat semua kegiatan sehari-hari saya,
                    dari hal kecil sampai momen yang paling berarti</p>
                <a href="#article" class="btn btn-sage px-4">Baca Artikel</a>
            </div>
            <div class="col-md-5 text-center">
                <img class="kov-img" src="gambar/kov.jpeg" alt="Foto kov">
            </div>
        </div>
    </div>
</header>

        <section id="article" class="container py-5">
    <?php require 'koneksi.php'; ?>
    <h2 class="text-center section-title mb-4">Artikel</h2>

    <div class="text-center mb-4">
        <a href="tambah.php" class="btn btn-success">+ Tambah Artikel</a>
    </div>

    <div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center">
        <?php
        $hasil = $conn->query("SELECT * FROM artikel ORDER BY id DESC");
        while ($row = $hasil->fetch_assoc()) :
        ?>
        <div class="col">
            <div class="card article-card h-100 text-center">
                <img class="card-img-top" src="gambar/<?= htmlspecialchars($row['gambar']) ?>" alt="<?= htmlspecialchars($row['judul']) ?>">
                <div class="card-body">
                    <h3 class="h6 fw-bold"><?= htmlspecialchars($row['judul']) ?></h3>
                    <p class="card-text small"><?= htmlspecialchars($row['isi']) ?></p>

                    <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-primary">Edit</a>
                    <a href="hapus.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger"
                       onclick="return confirm('Yakin hapus artikel ini?')">Hapus</a>
                </div>
                <div class="card-footer text-body-secondary"><?= $row['tanggal'] ?></div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</section>

   
        <section id="gallery" class="gallery-section py-5">
            <div class="container">
                <h2 class="text-center section-tittle mb-4">Galery</h2>
                <div id="galleryCarousel" class="carousel slide" data-bs-ride="carousel">

                    <div class="carousel-indicators">
                        <button type="button" data-bs-target="#galleryCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Foto 1"></button>
                        <button type="button" data-bs-target="#galleryCarousel" data-bs-slide-to="1" aria-label="Foto 2"></button>
                        <button type="button" data-bs-target="#galleryCarousel" data-bs-slide-to="2" aria-label="Foto 3"></button>
                    </div>
                    <div class="carousel-inner rounded-4">
                        <div class="carousel-item active">
                            <img class="card-img-top" src="gambar/fav-place.jpeg" alt="Favorite Place">
                        </div>
                        <div class="carousel-item">
                            <img class="card-img-top" src="gambar/perfagub.jpeg" alt="perfagub">
                        </div>
                        <div class="carousel-item">
                            <img class="card-img-top" src="gambar/fgd.jpeg" alt="FGD">
                        </div>
                    </div>

                    <button class="carousel-control-prev" type="button" data-bs-target="#galleryCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Sebelumnya</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#galleryCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Berikutnya</span>
                    </button> 
                </div>
            </div>
        </section>

        
<section id="schedule" class="container py-5">
    <h2 class="text-center section-title mb-2">Jadwal Kuliah &amp; Kegiatan Mahasiswa</h2>
    <p class="text-center text-secondary mb-4">Jadwal kuliah Nagita </p>
    <div class="row row-cols-1 row-cols-md-4 g-4">
 
      <div class="col">
        <div class="card schedule-card h-100 shadow-sm">
          <div class="card-header bg-primary text-white fw-bold text-center">Senin</div>
          <ul class="list-group list-group-flush text-start">
            <li class="list-group-item"><div class="fw-semibold">Basis Data</div><div class="small text-secondary">10.20 - 12.00 &middot; Ruang LAB D.3.M</div></li>
            <li class="list-group-item"><div class="fw-semibold">Sistem Operasi</div><div class="small text-secondary">12.30 - 15.00 &middot; Ruang H.3.2</div></li>
          </ul>
        </div>
      </div>
 
      <div class="col">
        <div class="card schedule-card h-100 shadow-sm">
          <div class="card-header bg-success text-white fw-bold text-center">Selasa</div>
          <ul class="list-group list-group-flush text-start">
            <li class="list-group-item"><div class="fw-semibold">Pendidikan Kewarganegaraan</div><div class="small text-secondary">08.40 - 10.20 &middot; Kulino</div></li>
            <li class="list-group-item"><div class="fw-semibold">Probabilitas dan Statistik</div><div class="small text-secondary">12.30 - 15.00 &middot; Ruang H.4.3</div></li>
          </ul>
        </div>
      </div>
 
      <div class="col">
        <div class="card schedule-card h-100 shadow-sm">
          <div class="card-header bg-danger text-white fw-bold text-center">Rabu</div>
          <ul class="list-group list-group-flush text-start">
            <li class="list-group-item"><div class="fw-semibold">Keterampilan Interpersonal</div><div class="small text-secondary">07.00 - 08.40 &middot; Ruang H.4.2</div></li>
            <li class="list-group-item"><div class="fw-semibold">Pemrograman Berbasis Web</div><div class="small text-secondary">14.10 - 15.50 &middot; Ruang LAB D.2.K</div></li>
          </ul>
        </div>
      </div>
 
      <div class="col">
        <div class="card schedule-card h-100 shadow-sm">
          <div class="card-header bg-warning text-dark fw-bold text-center">Kamis</div>
          <ul class="list-group list-group-flush text-start">
            <li class="list-group-item"><div class="fw-semibold">Rekayasa Perangkat Lunak</div><div class="small text-secondary">07.00 - 09.30 &middot; Ruang H.3.1</div></li>
            <li class="list-group-item"><div class="fw-semibold">Basis Data</div><div class="small text-secondary">12.30 - 14.10 &middot; Ruang H.5.4</div></li>
          </ul>
        </div>
      </div>
 
      <div class="col">
        <div class="card schedule-card h-100 shadow-sm">
          <div class="card-header bg-info text-dark fw-bold text-center">Jumat</div>
          <ul class="list-group list-group-flush text-start">
            <li class="list-group-item"><div class="fw-semibold">Technopreneurship</div><div class="small text-secondary">08.40 - 10.20 &middot; Ruang H.5.12</div></li>
            <li class="list-group-item"><div class="fw-semibold">Logika Informatika</div><div class="small text-secondary">12.30 - 15.00 &middot; Ruang H.3.1</div></li>
          </ul>
        </div>
      </div>
 
      <div class="col">
        <div class="card schedule-card h-100 shadow-sm">
          <div class="card-header bg-secondary text-white fw-bold text-center">Sabtu</div>
          <ul class="list-group list-group-flush text-start">
            <li class="list-group-item"><div class="fw-semibold">Tidak ada jadwal</div>
        </div>
      </div>
 
      <div class="col">
        <div class="card schedule-card h-100 shadow-sm">
          <div class="card-header bg-dark text-white fw-bold text-center">Minggu</div>
          <div class="card-body text-center text-secondary">Tidak ada jadwal</div>
        </div>
      </div>
 
    </div>
  </section>
 

  <section id="profile" class="container py-5">
    <h2 class="text-center section-title mb-4">Profile Mahasiswa</h2>
    <div class="row align-items-center g-4">
      <div class="col-md-4 text-center">
           <img class="profile-img" src="foto.jpg" alt="Foto profil Nagita" 
           style="width:220px; height:220px; object-fit:cover; border-radius:50%;">
      </div>
      <div class="col-md-8">
        <div class="card shadow-sm border-0 rounded-4">
          <div class="card-body">
            <table class="table table-borderless text-center align-middle mb-0">
              <tbody>
                <tr><th scope="row" class="text-end">NIM</th><td class="text-start">A11.2025.16296</td></tr>
                <tr><th scope="row" class="text-end">Nama</th><td class="text-start">Nagita Asrus Pasani</td></tr>
                <tr><th scope="row" class="text-end">Program Studi</th><td class="text-start">S1-Teknik Informatika</td></tr>
                <tr><th scope="row" class="text-end">Email</th><td class="text-start">nagitaasrus@gmail.com</td></tr>
                <tr><th scope="row" class="text-end">Telepon</th><td class="text-start">+62 812 2819 1119</td></tr>
                <tr><th scope="row" class="text-end">Alamat</th><td class="text-start">Jl.Sadewa 3 Pendrikan Kidul</td></tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </section>
 
  <footer class="py-4">
    <div class="container text-center text-secondary small">
      <div class="d-flex justify-content-center gap-3 mb-2 fs-4">
        <a href="#" class="text-dark" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
        <a href="#" class="text-dark" aria-label="Twitter"><i class="bi bi-twitter-x"></i></a>
        <a href="#" class="text-dark" aria-label="WhatsApp"><i class="bi bi-whatsapp"></i></a>
      </div>
      <div>&copy; 2026 Nagita</div>
    </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script type="text/javascript">
        const root = document.documentElement;
        const btnDark = document.getElementById("btnDark");
        const btnLight = document.getElementById("btnLight");

        function setTema(tema) {
            root.setAttribute("data-bs-theme", tema);
            try { localStorage.setItem("tema", tema); } catch (e) {}
            btnDark.classList.toggle("btn-dark", tema === "dark");
            btnDark.classList.toggle("btn-outline-secondary", tema !== "dark");
            btnLight.classList.toggle("btn-light", tema === "light");
            btnLight.classList.toggle("btn-outline-secondary", tema !== "light");
        }

        btnDark.addEventListener("click", function () { setTema("dark"); });
        btnLight.addEventListener("click", function () { setTema("light"); });

        // Terapkan tema saat halaman dimuat (default: light)
        setTema(root.getAttribute("data-bs-theme") || "light");
    </script>
</body>
</html>