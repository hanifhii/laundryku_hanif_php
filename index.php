<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Laundry Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet"> <!-- Font Awesome for icons -->
    
    <style>
        /* Professional Navbar Styles */
        .custom-navbar {
            background: linear-gradient(90deg, #0066cc, #003399);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            padding: 10px 0;
        }

        .custom-navbar .navbar-brand {
            font-size: 1.5rem;
            font-weight: bold;
            color: white;
            display: flex;
            align-items: center;
        }

        .custom-navbar .navbar-brand i {
            font-size: 2rem;
            margin-right: 10px;
        }

        .custom-navbar .nav-link {
            color: white;
            font-size: 1.1rem;
            margin-right: 20px;
            transition: color 0.3s ease;
        }

        .custom-navbar .nav-link:hover {
            color: #ffd700;
        }

        .custom-navbar .nav-link.active {
            color: #ffd700;
        }

        .custom-navbar .btn-success {
            background-color: #28a745;
            color: white;
            font-weight: bold;
            transition: background-color 0.3s ease;
        }

        .custom-navbar .btn-success:hover {
            background-color: #218838;
        }

        .custom-navbar .btn-outline-light {
            color: white;
            border-color: white;
            font-weight: bold;
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        .custom-navbar .btn-outline-light:hover {
            background-color: white;
            color: #0066cc;
        }

        @media (max-width: 768px) {
            .custom-navbar .navbar-brand {
                font-size: 1.2rem;
            }

            .custom-navbar .nav-link {
                font-size: 1rem;
            }

            .custom-navbar .btn {
                font-size: 0.9rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg custom-navbar">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-tshirt"></i> RUMAH LAUNDRY
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="#home"><i class="fas fa-home"></i> Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#paket-laundry"><i class="fas fa-cogs"></i> Paket Laundry</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#layanan-kami"><i class="fas fa-briefcase"></i> Layanan Kami</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#promo"><i class="fas fa-tags"></i> Promo</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#kontak-kami"><i class="fas fa-phone"></i> Kontak Kami</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Include separated sections -->
    <section id="home" class="py-5">
        <?php include 'home.php'; ?>
    </section>
    <!-- Paket Laundry Section -->
    <section id="paket-laundry" class="py-5">
        <?php include 'paket-laundry.php'; ?>
    </section>

    <!-- Layanan Kami Section -->
    <section id="layanan-kami" class="py-5 bg-light">
        <?php include 'layanan-kami.php'; ?>
    </section>

    <!-- Testimoni Section -->
    <section id="promo" class="py-5">
        <?php include 'promo.php'; ?>
    </section>

    <!-- Kontak Kami Section -->
    <section id="kontak-kami" class="py-5 bg-light">
        <?php include 'kontak-kami.php'; ?>
    </section>
    <!-- Footer Section -->
    <footer style="background-color: #0d6efd; color: white; padding: 20px 0;">
    <div class="container text-center">
        <h5>Kunjungi Instagram MOS Laundry Express</h5>
        <a href="https://www.instagram.com/hanifhii_" class="btn btn-light btn-sm mt-2">
            <i class="fab fa-instagram text-danger"></i> Instagram
        </a>
        <div class="row mt-4">
            <!-- Hubungi Kami -->
            <div class="col-md-4">
                <div class="d-flex align-items-center justify-content-center">
                    <i class="fas fa-phone-alt fa-2x"></i>
                    <div class="ms-3">
                        <strong>HUBUNGI KAMI</strong>
                        <p>082111655758</p>
                    </div>
                </div>
            </div>
            <!-- Jam Operasional -->
            <div class="col-md-4">
                <div class="d-flex align-items-center justify-content-center">
                    <i class="fas fa-clock fa-2x"></i>
                    <div class="ms-3">
                        <strong>BUKA SETIAP HARI</strong>
                        <p>08.00 - 21.00 WIB</p>
                    </div>
                </div>
            </div>
            <!-- WhatsApp -->
            <div class="col-md-4">
                <div class="d-flex align-items-center justify-content-center">
                    <i class="fab fa-whatsapp fa-2x"></i>
                    <div class="ms-3">
                        <strong>WHATSAPP KAMI</strong>
                        <p>088224250991</p>
                    </div>
                </div>
            </div>
        </div>
        <hr class="my-4" style="border-color: white;">
        <p class="mb-0">Copyright © Rumah Laundry</p>
    </div>
</footer>

<!-- Link Bootstrap JS dan Font Awesome -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
