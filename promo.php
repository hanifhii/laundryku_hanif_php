<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Promo Laundry</title>
    <!-- Link ke Bootstrap dan Font Awesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f9f9f9;
        }

        .promo-card {
            background-color: #ffffff;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 20px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            text-align: center;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .promo-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
        }

        .promo-card h5 {
            font-size: 18px;
            font-weight: bold;
            color: #333;
        }

        .promo-card p {
            font-size: 14px;
            color: #666;
            margin-bottom: 10px;
        }

        .promo-card .btn {
            background-color: #28a745;
            color: white;
            font-weight: bold;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            display: inline-block;
        }

        .promo-card .btn:hover {
            background-color: #218838;
        }

        .promo-card .discount {
            font-size: 24px;
            font-weight: bold;
            color: #ff5722;
        }

        .promo-card .promo-duration {
            font-size: 14px;
            font-style: italic;
            color: #888;
        }

        .container h2 {
            margin-top: 20px;
            margin-bottom: 30px;
            text-align: center;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Promo Menarik dari Laundry Kami</h2>
        <div class="row justify-content-center">
            <!-- Promo 1 -->
            <div class="col-md-4 mb-3">
                <div class="promo-card">
                    <h5>Diskon Laundry Kiloan</h5>
                    <p class="discount">Diskon 20%</p>
                    <p>Cuci pakaian kiloan lebih hemat selama periode promo ini.</p>
                    <p class="promo-duration">Berlaku hingga 31 Januari 2025</p>
                    <a href="https://wa.me/6288224250991" class="btn"><i class="fab fa-whatsapp"></i> Pesan Sekarang</a>
                </div>
            </div>
            <!-- Promo 2 -->
            <div class="col-md-4 mb-3">
                <div class="promo-card">
                    <h5>Paket Cuci Sepatu</h5>
                    <p class="discount">Harga Mulai Rp. 20.000</p>
                    <p>Dapatkan sepatu bersih dan wangi dengan harga promo spesial.</p>
                    <p class="promo-duration">Berlaku hingga 15 Februari 2025</p>
                    <a href="https://wa.me/6288224250991" class="btn"><i class="fab fa-whatsapp"></i> Pesan Sekarang</a>
                </div>
            </div>
            <!-- Promo 3 -->
            <div class="col-md-4 mb-3">
                <div class="promo-card">
                    <h5>Gratis Antar Jemput</h5>
                    <p class="discount">Tanpa Biaya Tambahan</p>
                    <p>Nikmati layanan antar jemput gratis untuk semua jenis paket.</p>
                    <p class="promo-duration">Berlaku hingga 28 Februari 2025</p>
                    <a href="https://wa.me/6288224250991" class="btn"><i class="fab fa-whatsapp"></i> Pesan Sekarang</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
