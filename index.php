<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Sistem Manajemen Sparepart Motor</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#">Sparepart Motor</a>

            <div class="ms-auto">
                <button class="btn btn-outline-warning btn-sm me-2" data-bs-toggle="modal"
                    data-bs-target="#wishlistModal" onclick="tampilkanWishlist()">
                    Wishlist (<span id="wishlist-count">0</span>)
                </button>

                <button id="btn-theme" class="btn btn-outline-light btn-sm">
                    Mode Gelap
                </button>

                    <?php if (isset($_SESSION['username'])): ?>
                        <span class="navbar-text text-white me-3">
                            Halo, <strong><?php echo $_SESSION['username']; ?></strong>
                        </span>
                        <a href="controller/logout.php" class="btn btn-danger btn-sm">Logout</a>
                    <?php else: ?>
                        <a href="login.php" class="btn btn-warning btn-sm">Login</a>
                    <?php endif; ?>

            </div>
        </div>
    </nav>

    <div class="hero-section text-center">
        <div>
            <h1 class="display-4">Sistem Manajemen Sparepart Motor</h1>
            <p class="lead">Kelola data sparepart, stok, dan transaksi penjualan dengan sistem modern.</p>
        </div>
    </div>

    <div class="container mt-5">
        <div class="row text-center">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <i class="bi bi-gear statistik-icon statistik-icon-motor"></i>
                        <h5 class="mt-2">Total Sparepart</h5>
                        <h2>85</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <i class="bi bi-box-seam statistik-icon statistik-icon-tersedia"></i>
                        <h5 class="mt-2">Stok Tersedia</h5>
                        <h2>100</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <i class="bi bi-receipt statistik-icon statistik-icon-transaksi"></i>
                        <h5 class="mt-2">Total Transaksi</h5>
                        <h2>12</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container mt-5">
        <h3 class="mb-4">Daftar Sparepart Motor</h3>
        <div class="row justify-content-center" id="container-barang">

            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <img src="assets/oli_mesin.jpg" class="card-img-top" />
                    <div class="card-body">
                        <h5 class="card-title">Oli Mesin Motul</h5>
                        <p class="card-text harga-text">Harga: Rp 75.000</p>
                        <p class="card-text stok-text">Stok: 10</p>
                        <div class="d-flex justify-content-between">
                            <button class="btn btn-primary btn-detail w-50 me-2">Beli</button>
                            <button class="btn btn-outline-danger btn-wishlist w-50"> Wishlist</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <img src="assets/busi.jpg" class="card-img-top" />
                    <div class="card-body">
                        <h5 class="card-title">Busi NGK</h5>
                        <p class="card-text harga-text">Harga: Rp 35.000</p>
                        <p class="card-text stok-text">Stok: 7</p>
                        <div class="d-flex justify-content-between">
                            <button class="btn btn-primary btn-detail w-50 me-2">Beli</button>
                            <button class="btn btn-outline-danger btn-wishlist w-50"> Wishlist</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <img src="assets/kampas_rem.jpg" class="card-img-top" />
                    <div class="card-body">
                        <h5 class="card-title">Kampas Rem Racing</h5>
                        <p class="card-text harga-text">Harga: Rp 120.000</p>
                        <p class="card-text stok-text">Stok: 10</p>
                        <div class="d-flex justify-content-between">
                            <button class="btn btn-primary btn-detail w-50 me-2">Beli</button>
                            <button class="btn btn-outline-danger btn-wishlist w-50"> Wishlist</button>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <div class="modal fade" id="wishlistModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">

                    <div class="modal-header">
                        <h5 class="modal-title">Daftar Wishlist Saya</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <ul class="list-group" id="daftar-wishlist"></ul>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        <button type="button" class="btn btn-danger" onclick="hapusWishlist()">Kosongkan</button>
                    </div>

                </div>
            </div>
        </div>

        <div class="container mt-5 mb-5">
            <h3 class="mb-4">Tambah Sparepart Motor</h3>

            <div class="card p-4">
                <form>

                    <div class="mb-3">
                        <label class="form-label">Nama Sparepart</label>
                        <input type="text" class="form-control" required>
                        <div class="invalid-feedback">Nama sparepart wajib diisi.</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Harga Sparepart</label>
                        <input type="number" class="form-control" required min="1000">
                        <div class="invalid-feedback">Masukkan harga yang valid.</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Kode Sparepart</label>
                        <input type="text" class="form-control" required>
                        <div class="invalid-feedback">Kode sparepart wajib diisi.</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Kategori</label>
                        <select class="form-select">
                            <option>Mesin</option>
                            <option>Kelistrikan</option>
                            <option>Aksesoris</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary">Simpan</button>

                </form>
            </div>
        </div>

        <footer class="footer-full bg-dark text-white text-center py-3 mt-5">
            <p>&copy; Sistem Manajemen Sparepart Motor</p>
        </footer>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        <script src="script.js"></script>

</body>

</html>