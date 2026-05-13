<?php
include 'koneksi.php'; 

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    
    $query = "SELECT * FROM customer WHERE id = '$id'";
    $result = mysqli_query($koneksi, $query);
    if (!$result) {
        die("Query failed: " . mysqli_error($koneksi));
    }
    
    $row = mysqli_fetch_assoc($result);
    if (!$row) {
        die("Data not found");
    }

    
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $nama = $_POST['nama'];
        $no_telp = $_POST['no_telp'];
        $alamat = $_POST['alamat'];
        $jenis_laundry = $_POST['jenis_laundry'];
        $jenis_paket = $_POST['jenis_paket'];

        
        $update_query = "UPDATE customer SET nama = '$nama', nama = '$nama', no_telp = '$no_telp', alamat = '$alamat', jenis_laundry = '$jenis_laundry', jenis_paket = '$jenis_paket' WHERE id = '$id'";
        if (mysqli_query($koneksi, $update_query)) {
            echo "<script>alert('Data berhasil diperbarui!'); window.location='dashboard.php';</script>";
        } else {
            echo "Error: " . mysqli_error($koneksi);
        }
    }

    mysqli_free_result($result); 
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Customer Laundry</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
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
    <h1>Edit Customer Laundry</h1>
    
    
    <div class="container">
        <form action="edit.php?id=<?php echo $id; ?>" method="POST">
            <div class="form-group">
                <label for="nama">Nama:</label>
                <input type="text" id="nama" name="nama" value="<?php echo htmlspecialchars($row['nama']); ?>" required>
            </div>
            <div class="form-group">
                <label for="no_telp">No Telepon:</label>
                <input type="text" id="no_telp" name="no_telp" value="<?php echo htmlspecialchars($row['no_telp']); ?>" required>
            </div>
            <div class="form-group">
                <label for="alamat">Alamat:</label>
                <input type="text" id="alamat" name="alamat" value="<?php echo htmlspecialchars($row['alamat']); ?>" required>
            </div>
            <div class="form-group">
                <label for="jenis_laundry">Jenis Laundry:</label>
                <select id="jenis_laundry" name="jenis_laundry" required>
                    <option value="Express" <?php echo $row['jenis_laundry'] == 'Express' ? 'selected' : ''; ?>>Express</option>
                    <option value="Reguler" <?php echo $row['jenis_laundry'] == 'Reguler' ? 'selected' : ''; ?>>Reguler</option>
                </select>
            </div>
            <div class="form-group">
                <label for="jenis_paket">Jenis Paket:</label>
                <select id="jenis_paket" name="jenis_paket" required>
                    <option value="Cuci Pakaian" <?php echo $row['jenis_paket'] == 'Cuci Pakaian' ? 'selected' : ''; ?>>Cuci Pakaian</option>
                    <option value="Cuci Sepatu" <?php echo $row['jenis_paket'] == 'Cuci Sepatu' ? 'selected' : ''; ?>>Cuci Sepatu</option>
                    <option value="Cuci Karpet" <?php echo $row['jenis_paket'] == 'Cuci Karpet' ? 'selected' : ''; ?>>Cuci Karpet</option>
                </select>
            </div>
            <div class="form-group">
                <input type="submit" value="Update Customer">
            </div>
        </form>
        <div class="back-link">
            <a href="dashboard.php">Kembali ke Daftar Customer</a>
        </div>
    </div>
</body>
</html>
