<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Go Cafe - <?= $data['judul']; ?></title>
  
  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
  <!-- Custom CSS -->
  <link rel="stylesheet" href="<?= BASEURL; ?>/css/style.css">
</head>

<body>

  <nav class="navbar navbar-expand-lg navbar-light sticky-top">
    <div class="container">
      <!-- Brand always visible -->
      <a class="navbar-brand fw-bold" href="<?= BASEURL; ?>">
        <i class="bi bi-cup-hot-fill text-primary"></i> GO CAFE
      </a>

      <!-- Desktop Navigation (Hidden on Mobile) -->
      <div class="collapse navbar-collapse d-none d-lg-block" id="navbarNav">
        <ul class="navbar-nav ms-auto align-items-center gap-2">
          
          <li class="nav-item">
            <a class="nav-link" href="<?= BASEURL; ?>">Home</a>
          </li>

          <?php if (isset($_SESSION['login'])) : ?>
          <li class="nav-item">
            <a class="nav-link" href="<?= BASEURL; ?>/menu">Menu</a>
          </li>
          <?php endif; ?>

          <li class="nav-item">
            <a class="nav-link" href="<?= BASEURL; ?>/about">About</a>
          </li>

          <?php if (isset($_SESSION['login'])) : ?>

            <?php if ($_SESSION['role'] == 'admin') : ?>
               <!-- Admin Links -->
               <li class="nav-item">
                <a class="nav-link" href="<?= BASEURL; ?>/admin">Dashboard</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="<?= BASEURL; ?>/admin/pesanan">Laporan</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="<?= BASEURL; ?>/admin/qr_code">QR Code</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="<?= BASEURL; ?>/akun">
                  <img src="<?= BASEURL; ?>/img/profile/<?= $_SESSION['gambar'] ?? 'default.jpg'; ?>" 
                       alt="Profile" 
                       class="rounded-circle border border-2 border-primary object-fit-cover" 
                       width="40" height="40"
                       onerror="this.src='https://ui-avatars.com/api/?name=<?= $_SESSION['username']; ?>&background=random'">
                </a>
              </li>

            <?php else : ?>
              <!-- Customer Links (Desktop) -->
              <li class="nav-item">
                <a class="nav-link position-relative" href="<?= BASEURL; ?>/keranjang">
                  <i class="bi bi-cart3 fs-5"></i>
                  <?php if (isset($_SESSION['keranjang']) && count($_SESSION['keranjang']) > 0) : ?>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger shadow-sm" style="font-size: 0.6rem;">
                      <?= count($_SESSION['keranjang']); ?>
                    </span>
                  <?php endif; ?>
                </a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="<?= BASEURL; ?>/akun">
                  <img src="<?= BASEURL; ?>/img/profile/<?= $_SESSION['gambar'] ?? 'default.jpg'; ?>" 
                       alt="Profile" 
                       class="rounded-circle border border-2 border-primary object-fit-cover" 
                       width="40" height="40"
                       onerror="this.src='https://ui-avatars.com/api/?name=<?= $_SESSION['username']; ?>&background=random'">
                </a>
              </li>
            <?php endif; ?>

          <?php else : ?>
            <!-- Guest Link -->
             <li class="nav-item ms-2">
              <a class="btn btn-primary btn-sm rounded-pill px-4 shadow-sm" href="<?= BASEURL; ?>/login">
                Login
              </a>
            </li>
          <?php endif; ?>
        </ul>
      </div>
    </div>
  </nav>