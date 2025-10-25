<?php
if (isset($_POST["submit"])) {
    $targetdir = "uploads/"; // Direktori tujuan
    $targetfile = $targetdir . basename($_FILES["myfile"]["name"]);
    $filetype = strtolower(pathinfo($targetfile, PATHINFO_EXTENSION));

    $allowedExtensions = array("text", "pdf", "doc", "docx");
    $maxsize = 3 * 1024 * 1024; 

    if (in_array($filetype, $allowedExtensions) && $_FILES["myfile"]["size"] <= $maxsize) {
        if (move_uploaded_file($_FILES["myfile"]["tmp_name"], $targetfile)) {
            echo "<p>File berhasil diunggah ke: " . $targetfile . "</p>";

            // ===TAMPILKAN THUMBNAIL ===
            echo "<h3>Pratinjau Gambar:</h3>";
            echo "<img src='" . $targetfile . "' width='200' style='height:auto; border:1px solid #ccc;'>";
        } else {
            echo "Gagal mengunggah file.";
        }
    } else {
        echo "File tidak valid atau melebihi ukuran maksimum yang diizinkan.";
    }
}
?>
