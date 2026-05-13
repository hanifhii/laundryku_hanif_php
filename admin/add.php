<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Customer Laundry</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        body {
        font-family: Arial, sans-serif;
        background-color: #f4f4f9;
        }

        .container {
            max-width: 600px;
            margin: 30px auto;
            background-color: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        h1 {
            text-align: center;
            color: #0066cc;
            margin-top: 30px;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            font-size: 1.1rem;
            color: #333;
            margin-bottom: 5px;
        }

        .form-group input, .form-group select {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            font-size: 1rem;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        .form-group input[type="submit"] {
            background-color: #0066cc;
            color: white;
            border: none;
            cursor: pointer;
            font-weight: bold;
            transition: background-color 0.3s ease, transform 0.3s ease;
        }

        .form-group input[type="submit"]:hover {
            background-color: #0057b7;
            transform: scale(1.05);
        }

        .back-link {
            text-align: center;
            margin-top: 20px;
        }

        .back-link a {
            color: #0066cc;
            text-decoration: none;
            font-weight: bold;
        }

        .back-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <h1>Tambah Customer Laundry</h1>
    <div class="container">
        <form action="add.php" method="POST">
            <div class="form-group">
                <label for="nama">Nama:</label>
                <input type="text" id="nama" name="nama" required>
            </div>
            <div class="form-group">
                <label for="no_telp">No Telepon:</label>
                <input type="text" id="no_telp" name="no_telp" required>
            </div>
            <div class="form-group">
                <label for="alamat">Alamat:</label>
                <input type="text" id="alamat" name="alamat" required>
            </div>
            <div class="form-group">
                <label for="jenis_laundry">Jenis Laundry:</label>
                <select id="jenis_laundry" name="jenis_laundry" required>
                    <option value="">Pilih Jenis Laundry</option>
                    <option value="Express">Express</option>
                    <option value="Reguler">Reguler</option>
                </select>
            </div>
            <div class="form-group">
                <label for="jenis_paket">Jenis Paket:</label>
                <select id="jenis_paket" name="jenis_paket" required>
                    <option value="">Pilih Jenis Paket</option>
                    <option value="Cuci Pakaian">Cuci Pakaian</option>
                    <option value="Cuci Sepatu">Cuci Sepatu</option>
                    <option value="Cuci Karpet">Cuci Karpet</option>
                </select>
            </div>
            <div class="form-group">
                <input type="submit" value="Tambah Customer">
            </div>
        </form>
        <div class="back-link">
            <a href="dashboard.php">Kembali ke Daftar Customer</a>
        </div>
    </div>
</body>
</html>



<?php
include "koneksi.php";  
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil data dari form
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $no_telp = $_POST['no_telp'];
    $alamat = $_POST['alamat'];
    $jenis_laundry = $_POST['jenis_laundry'];
    $jenis_paket = $_POST['jenis_paket'];

    // Query untuk memasukkan data customer
    $query = "INSERT INTO customer (nama, no_telp, alamat, jenis_laundry, jenis_paket) 
              VALUES ('$nama', '$no_telp', '$alamat', '$jenis_laundry', '$jenis_paket')";
    // Eksekusi query
    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Data Customer berhasil ditambahkan.'); window.location.href = 'dashboard.php';</script>";
    } else {
        echo "<script>alert('Error: " . mysqli_error($koneksi) . "');</script>";
    }
}
?>
