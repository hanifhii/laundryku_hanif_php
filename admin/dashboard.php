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

        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 20px;
        }

        thead th {
            background-color: #0066cc;
            color: white;
            text-align: center;
            padding: 10px;
        }

        tbody td {
            padding: 10px;
            text-align: center;
            vertical-align: middle;
        }

        tbody tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        tbody tr:hover {
            background-color: #d9e9ff;
        }

        .action-links a {
            margin: 0 5px;
            text-decoration: none;
        }

        .action-links a:hover {
            text-decoration: underline;
        }

        .btn-add {
            display: inline-block;
            background-color: #0066cc;
            color: white;
            padding: 10px 15px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            transition: background-color 0.3s ease, transform 0.3s ease;
        }

        .btn-add:hover {
            background-color: #007bff;
            transform: scale(1.05);
        }

        .btn-container {
            margin-top: 20px;
            text-align: right;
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
    <nav class="navbar navbar-expand-lg custom-navbar mb-5">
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
                        <a class="nav-link" href="#layanan-kami"><i class="fas fa-briefcase"></i>Jenis Paket</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <body>
    <div class="container mt-4">
    <h1 class="text-center">Daftar Customer Laundry</h1>
    <div class="table-responsive">
        <table class="table table-bordered table-striped mx-auto" style="max-width: 80%;">
            <thead>
                <tr style="background-color: #0066cc; color: white;">
                    <th>ID</th>
                    <th>Nama</th>
                    <th>No Telepon</th>
                    <th>Alamat</th>
                    <th>Jenis Laundry</th>
                    <th>Jenis Paket</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                include "koneksi.php"; 
                $query = mysqli_query($koneksi, "SELECT * FROM customer");
                if (!$query) {
                    die("Query gagal: " . mysqli_error($koneksi));
                }
                $c = 1; 
                while ($row = mysqli_fetch_assoc($query)) {
                    echo "<tr>";
                    echo "<td>" . $c . "</td>";
                    echo "<td>" . htmlspecialchars($row['nama']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['no_telp']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['alamat']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['jenis_laundry']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['jenis_paket']) . "</td>";
                    echo "<td class='action-links'>
                            <a href='edit.php?id=" . $row['id'] . "' class='btn btn-warning btn-sm'>Edit</a>
                            <a href='delete.php?id=" . $row['id'] . "' class='btn btn-danger btn-sm' onclick='return confirm(\"Apakah Anda yakin ingin menghapus data ini?\")'>Delete</a>
                        </td>";
                    echo "</tr>";
                    $c++;
                }
                mysqli_free_result($query); 
                mysqli_close($koneksi); 
                ?>
            </tbody>
        </table>
    </div>
    <div class="btn-container">
        <a href="add.php" class="btn-add">Tambah Customer</a>
    </div>
</div>


<!-- Link Bootstrap JS dan Font Awesome -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
