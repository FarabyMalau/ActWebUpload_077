<?php
$target_dir = "uploads/";

if (isset($_POST["submit"]) && isset($_FILES["fileToUpload"])) {
    $target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);
    
    // Periksa apakah berkas sudah ada
    if (file_exists($target_file)) {
        echo "<script>alert('Maaf, berkas sudah ada.'); window.location.href='index.html';</script>";
        exit;
    }

    // Periksa ukuran berkas (Maksimal 500KB)
    if ($_FILES["fileToUpload"]["size"] > 500000) {
        echo "<script>alert('Maaf, ukuran berkas terlalu besar (Maksimal 500KB).'); window.location.href='index.html';</script>";
        exit;
    }

    // Proses pemindahan file biner asli ke folder uploads
    if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {
        echo "<script>
                alert('Berkas " . htmlspecialchars(basename($_FILES["fileToUpload"]["name"])) . " berhasil diunggah!');
                window.location.href = 'lihat.php';
              </script>";
    } else {
        echo "<script>alert('Maaf, terjadi kesalahan saat mengunggah berkas.'); window.location.href='index.html';</script>";
    }
} else {
    header("Location: index.html");
}
?>