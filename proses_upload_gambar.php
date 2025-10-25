<?php
// Folder penyimpanan file gambar
$targetDirectory = "uploads_gambar/";

// Buat folder jika belum ada
if (!file_exists($targetDirectory)) {
    mkdir($targetDirectory, 0777, true);
}

// Cek apakah ada file gambar yang diunggah
if (isset($_FILES['gambar']) && $_FILES['gambar']['name'][0] != '') {
    $totalFiles = count($_FILES['gambar']['name']);
    $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];

    // Loop semua gambar yang diupload
    for ($i = 0; $i < $totalFiles; $i++) {
        $fileName = $_FILES['gambar']['name'][$i];
        $fileTmp  = $_FILES['gambar']['tmp_name'][$i];
        $fileExt  = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $targetFile = $targetDirectory . basename($fileName);

        // Cek apakah ekstensi file termasuk gambar yang diizinkan
        if (in_array($fileExt, $allowedExtensions)) {
            if (move_uploaded_file($fileTmp, $targetFile)) {
                echo "Gambar <strong>$fileName</strong> berhasil diunggah.<br>";
                // Tampilkan thumbnail dengan lebar 200px
                echo "<img src='$targetFile' width='200' style='height:auto; border:1px solid #ccc; margin:5px;'><br>";
            } else {
                echo "Gagal mengunggah gambar <strong>$fileName</strong>.<br>";
            }
        } else {
            echo "File <strong>$fileName</strong> bukan gambar yang valid.<br>";
        }
    }
} else {
    echo "Tidak ada gambar yang diunggah.";
}
?>
