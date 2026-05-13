<?php
include 'koneksi.php'; 


if (isset($_GET['id'])) {
    $id = $_GET['id'];

    
    $delete_query = "DELETE FROM customer WHERE id = '$id'";
    if (mysqli_query($koneksi, $delete_query)) {
        echo "<script>alert('Data berhasil dihapus!'); window.location='dashboard.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }

    mysqli_close($koneksi); 
} else {
    echo "ID tidak ditemukan.";
}
?>
