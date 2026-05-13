<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak Kami</title>
    <!-- Link ke Bootstrap dan Font Awesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f9f9f9;
        }

        .contact-section {
            margin-top: 30px;
        }

        .contact-card {
            background-color: #ffffff;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .contact-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
        }

        .contact-card h5 {
            font-size: 18px;
            font-weight: bold;
            color: #333;
        }

        .contact-card p {
            font-size: 14px;
            color: #666;
            margin-bottom: 10px;
        }

        .contact-card .icon {
            font-size: 30px;
            color: #0066cc;
            margin-bottom: 10px;
        }

        .contact-form {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .contact-form .btn {
            background-color: #28a745;
            color: white;
        }

        .contact-form .btn:hover {
            background-color: #218838;
        }

        .map-container {
            margin-top: 30px;
            text-align: center;
        }

        .map-container iframe {
            border: 0;
            width: 100%;
            height: 400px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>
    <div class="container">
        <h2 class="text-center mt-4">Kontak Kami</h2>
        <p class="text-center mb-4">Kami siap membantu Anda! Hubungi kami melalui informasi berikut atau kirimkan pesan langsung.</p>

        <div class="row contact-section">
            <!-- Alamat -->
            <div class="col-md-4 mb-4">
                <div class="contact-card">
                    <div class="icon"><i class="fas fa-map-marker-alt"></i></div>
                    <h5>Alamat Kami</h5>
                    <p>Jl. Slamet Riyadi, Surakarta</p>
                </div>
            </div>
            <!-- Nomer Telepon -->
            <div class="col-md-4 mb-4">
                <div class="contact-card">
                    <div class="icon"><i class="fas fa-phone-alt"></i></div>
                    <h5>Telepon</h5>
                    <p><a href="tel:+622112345678">+62 21 123 45678</a></p>
                </div>
            </div>
            <!-- Email -->
            <div class="col-md-4 mb-4">
                <div class="contact-card">
                    <div class="icon"><i class="fas fa-envelope"></i></div>
                    <h5>Email</h5>
                    <p><a href="mailto:info@laundry.com">info@laundry.com</a></p>
                </div>
            </div>
        </div>

        <!-- Map Section -->
        <div class="map-container">
            <h5>Lokasi Kami</h5>
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d31698.873373749937!2d110.812005536861!3d-7.57033816208456!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7a166da58e8d45%3A0xf5f27df3b82c5768!2sJl.%20Slamet%20Riyadi%2C%20Surakarta!5e0!3m2!1sen!2sid!4v1681234567890!5m2!1sen!2sid" allowfullscreen="" loading="lazy"></iframe>
        </div>
    </div>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
