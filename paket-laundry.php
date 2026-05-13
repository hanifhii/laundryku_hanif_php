<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paket Laundry</title>
    <!-- Link ke Bootstrap dan Font Awesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        /* Styling untuk Paket Laundry */
        .package-card {
            background-color: #ffffff;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 20px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            text-align: center;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .package-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
        }

        .package-card h5 {
            font-size: 18px;
            font-weight: bold;
            color: #333;
        }

        .package-card ul {
            list-style-type: none;
            padding: 0;
        }

        .package-card ul li {
            font-size: 14px;
            color: #666;
            margin-bottom: 10px;
        }

        .package-card ul li i {
            color: #28a745;
            margin-right: 8px;
        }

        .package-card .price {
            font-size: 20px;
            font-weight: bold;
            color: #ffb400;
            margin-top: 15px;
        }

        .package-card .btn {
            background-color: #28a745;
            color: white;
            font-weight: bold;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            display: inline-block;
        }

        .package-card .btn:hover {
            background-color: #218838;
        }

        .text-center {
            text-align: center;
        }

        .mb-4 {
            margin-bottom: 20px;
        }

        .mb-3 {
            margin-bottom: 15px;
        }

        /* Responsif untuk kolom */
        @media (max-width: 768px) {
            .col-md-4 {
                margin-bottom: 20px;
            }
        }

    </style>
</head>
<body>
    <div class="container">
        <h2 class="text-center mb-4">Paket Laundry</h2>
        <div class="row justify-content-center">
            <!-- Package 1 -->
            <div class="col-md-4 mb-3">
                <div class="package-card">
                    <h5>LAUNDRY REGULER DELIVERY</h5>
                    <ul>
                        <li><i class="fas fa-check-circle"></i> Layanan 24 Jam Selesai</li>
                        <li><i class="fas fa-truck"></i> Layanan Antar Jemput</li>
                        <li><i class="fas fa-tshirt"></i> Pakaian Sudah Disetrika</li>
                        <li><i class="fas fa-user-shield"></i> One Machine One Customer</li>
                    </ul>
                    <div class="price">Rp. 8.000 /Kg</div>
                    <a href="https://wa.me/6288224250991?text=Halo,%20saya%20ingin%20memesan%20Laundry%20Reguler%20Delivery" class="btn mt-3">
                        <i class="fab fa-whatsapp"></i> Pesan via WhatsApp
                    </a>
                </div>
            </div>
            <!-- Package 2 -->
            <div class="col-md-4 mb-3">
                <div class="package-card">
                    <h5>LAUNDRY EXPRESS 6 JAM</h5>
                    <ul>
                        <li><i class="fas fa-check-circle"></i> Layanan 6 Jam Selesai</li>
                        <li><i class="fas fa-truck"></i> Layanan Antar Jemput</li>
                        <li><i class="fas fa-tshirt"></i> Pakaian Sudah Disetrika</li>
                        <li><i class="fas fa-user-shield"></i> One Machine One Customer</li>
                    </ul>
                    <div class="price">Rp. 19.000 /Kg</div>
                    <a href="https://wa.me/6288224250991?text=Halo,%20saya%20ingin%20memesan%20Laundry%20Express%206%20Jam" class="btn mt-3">
                        <i class="fab fa-whatsapp"></i> Pesan via WhatsApp
                    </a>
                </div>
            </div>
            <!-- Package 3 -->
            <div class="col-md-4 mb-3">
                <div class="package-card">
                    <h5>LAUNDRY EXPRESS 3 JAM</h5>
                    <ul>
                        <li><i class="fas fa-check-circle"></i> Layanan 3 Jam Selesai</li>
                        <li><i class="fas fa-truck"></i> Layanan Antar Jemput</li>
                        <li><i class="fas fa-tshirt"></i> Pakaian Sudah Disetrika</li>
                        <li><i class="fas fa-user-shield"></i> One Machine One Customer</li>
                    </ul>
                    <div class="price">Rp. 24.000 /Kg</div>
                    <a href="https://wa.me/6288224250991?text=Halo,%20saya%20ingin%20memesan%20Laundry%20Express%203%20Jam" class="btn mt-3">
                        <i class="fab fa-whatsapp"></i> Pesan via WhatsApp
                    </a>
                </div>
            </div>
            <!-- Package 4 -->
            <div class="col-md-4 mb-3">
                <div class="package-card">
                    <h5>CUCI SEPATU</h5>
                    <ul>
                        <li><i class="fas fa-check-circle"></i> Membersihkan Sepatu dengan Detail</li>
                        <li><i class="fas fa-water"></i> Menggunakan Cairan Khusus</li>
                        <li><i class="fas fa-shoe-prints"></i> Aman untuk Semua Jenis Sepatu</li>
                    </ul>
                    <div class="price">Rp. 35.000 /Pasang</div>
                    <a href="https://wa.me/6288224250991?text=Halo,%20saya%20ingin%20memesan%20Cuci%20Sepatu" class="btn mt-3">
                        <i class="fab fa-whatsapp"></i> Pesan via WhatsApp
                    </a>
                </div>
            </div>
            <!-- Package 5 -->
            <div class="col-md-4 mb-3">
                <div class="package-card">
                    <h5>CUCI KARPET</h5>
                    <ul>
                        <li><i class="fas fa-check-circle"></i> Pembersihan Karpet Mendalam</li>
                        <li><i class="fas fa-broom"></i> Menggunakan Alat Khusus</li>
                        <li><i class="fas fa-leaf"></i> Ramah Lingkungan</li>
                    </ul>
                    <div class="price">Rp. 50.000 /m²</div>
                    <a href="https://wa.me/6288224250991?text=Halo,%20saya%20ingin%20memesan%20Cuci%20Karpet" class="btn mt-3">
                        <i class="fab fa-whatsapp"></i> Pesan via WhatsApp
                    </a>
                </div>
            </div>
            <!-- Package 6 -->
            <div class="col-md-4 mb-3">
                <div class="package-card">
                    <h5>CUCI PERLENGKAPAN BAYI</h5>
                    <ul>
                        <li><i class="fas fa-check-circle"></i> Pembersihan Lembut dan Aman</li>
                        <li><i class="fas fa-baby"></i> Khusus untuk Perlengkapan Bayi</li>
                        <li><i class="fas fa-soap"></i> Menggunakan Detergen Hypoallergenic</li>
                    </ul>
                    <div class="price">Rp. 30.000 /Kg</div>
                    <a href="https://wa.me/6288224250991?text=Halo,%20saya%20ingin%20memesan%20Cuci%20Perlengkapan%20Bayi" class="btn mt-3">
                        <i class="fab fa-whatsapp"></i> Pesan via WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
