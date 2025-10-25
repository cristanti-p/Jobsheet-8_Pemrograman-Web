<?php
// Lokasi penyimpanan file yang diunggah
$targetDirectory = "documents/";

// Periksa apakah direktori oenyimpanan ada, jika tidak maka buat
if (!file_exists($targetDirectory)) {
    mkdir($targetDirectory,0777, true);
}

if ($_FILES['file']['name'][0]) {
    $totalFiles = count($_FILES['file']['name']);

    // Loop melalui semua file yang diunggah
    for ($i=0; $i < $totalFiles; $i++) { 
        $fileName = $_FILES['file']['name'][$i];
        $targetfile = $targetDirectory . $fileName;

        // Pindahkan file yang diunggah ke direktori penyimpanan
        if (move_uploaded_file($_FILES['file']['tmp_name'][$i], $targetfile)) {
            echo "File $fileName berhasil diunggah.<br>";
        } else {
            echo "Gagal mengunggah file $fileName.<br>";
        }
    }
} else {
    echo "Tidak ada file yang diunggah.";
}
?>