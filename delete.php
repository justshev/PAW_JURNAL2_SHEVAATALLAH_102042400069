<?php
//Sertakan koneksi database yang telah dibuat
require "./connect.php";

if (isset($_GET['id'])) {
    $id = (int)$_GET["id"];
    // (3) Buat perintah SQL DELETE untuk menghapus data dari tabel proyek berdasarkan id
    $stmt = mysqli_prepare($conn, "DELETE FROM proyek WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    // (4) Buatkan perkondisi jika eksekusi query berhasil
    if (mysqli_stmt_affected_rows($stmt) > 0) {
        header("Location: list_proyek.php");
    } else {
        echo "
        <script>
            alert('Data failed');
            document.location.href = list_proyek.php;
        </script>
        ";
        exit;
    }
}

// Tutup koneksi ke database setelah selesai menggunakan database
mysqli_close($conn);
?>
