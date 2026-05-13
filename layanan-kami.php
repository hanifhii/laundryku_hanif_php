<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Layanan Kami</title>
    <!-- Link ke Bootstrap dan Font Awesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        /* Styling untuk Layanan Kami */
        .service-card {
            background-color: #ffffff;
            border: 1px solid #ddd;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            text-align: center;
            padding: 20px;
        }

        .service-card:hover {
            transform: translateY(-10px);
            box-shadow: 0px 10px 20px rgba(0, 0, 0, 0.1);
        }

        .service-card i {
            color: #ffb400;
        }

        .service-card h5 {
            font-size: 18px;
            font-weight: bold;
            color: #333;
        }

        .service-card p {
            font-size: 14px;
            color: #666;
        }

        .text-center {
            text-align: center;
        }

        .mb-4 {
            margin-bottom: 20px;
        }

        .mb-5 {
            margin-bottom: 40px;
        }

        /* Responsif untuk kolom */
        @media (max-width: 768px) {
            .col-lg-3 {
                margin-bottom: 20px;
            }
        }

        @media (max-width: 576px) {
            .col-md-6 {
                text-align: left;
            }
        }

        /* Menyelaraskan kolom */
        .row {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
        }

        .col-lg-3 {
            flex: 1 1 22%; /* Menyediakan ruang untuk 4 layanan sejajar */
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2 class="text-center mb-5">Layanan Kami</h2>
        <div class="row text-center">
            <!-- Laundry Satuan & Wet Clean -->
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="service-card shadow-sm p-4 rounded">
                    <!-- Ganti logo dengan gambar -->
                    <img src="https://img.icons8.com/ios/50/000000/t-shirt.png" class="mb-3" alt="Laundry Satuan" style="width: 60px; height: 60px;">
                    <h5 class="mb-3">LAUNDRY SATUAN & WET CLEAN</h5>
                    <p>Kami membantu merawat pakaian kesayangan kamu seperti Batik, Dress, Jas, Blouse dsb dengan pengerjaan lebih detail.</p>
                </div>
            </div>
            <!-- Laundry Sepatu & Tas -->
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="service-card shadow-sm p-4 rounded">
                    <!-- Ganti logo dengan gambar -->
                    <img src="https://img.icons8.com/ios/50/000000/sneakers.png" class="mb-3" alt="Laundry Sepatu" style="width: 60px; height: 60px;">
                    <h5 class="mb-3">LAUNDRY SEPATU & TAS</h5>
                    <p>Kami membantu merawat sepatu dan tas kesayangan yang terbuat dari berbagai macam bahan agar bersih dan wangi.</p>
                </div>
            </div>
<!-- Laundry Perlengkapan Bayi -->
<div class="col-lg-3 col-md-6 mb-4">
    <div class="service-card shadow-sm p-4 rounded">
        <!-- Ganti logo dengan gambar box bayi -->
        <img src="https://img.icons8.com/ios/50/000000/crib.png" class="mb-3" alt="Perlengkapan Bayi" style="width: 60px; height: 60px;">
        <h5 class="mb-3">LAUNDRY PERLENGKAPAN BAYI</h5>
        <p>Kami membantu merawat perlengkapan bayi Anda seperti stroller, box bayi, dan car seat dengan menggunakan sabun anti-bacterial.</p>
    </div>
</div>


            <!-- Laundry Cuci Karpet dengan logo karpet -->
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="service-card shadow-sm p-4 rounded">
                    <!-- Logo karpet -->
                    <img src="https://img.icons8.com/ios/50/000000/rug.png" class="mb-3" alt="Karpet" style="width: 60px; height: 60px;">
                    <h5 class="mb-3">LAUNDRY CUCI KARPET</h5>
                    <p>Kami membantu merawat karpet kesayangan kamu sehingga karpet kamu bersih dan bebas dari debu serta tungau.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
