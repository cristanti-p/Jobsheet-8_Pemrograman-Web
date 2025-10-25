<?php
if (isset($_FILES['file'])) {

    $errors = array();
    $file_name = $_FILES['file']['name'];
    $file_size = $_FILES['file']['size'];
    $file_tmp  = $_FILES['file']['tmp_name'];
    $file_ext  = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

    // ekstensi yang diizinkan
    $allowed_ext = array("pdf","doc","docx","txt");

    // cek ekstensi
    if (!in_array($file_ext, $allowed_ext)) {
        $errors[] = "Ekstensi file yang diizinkan: PDF, DOC, DOCX, TXT.";
    }

    // cek ukuran file (max 2MB)
    if ($file_size > 2 * 1024 * 1024) {
        $errors[] = "Ukuran file maksimal 2 MB.";
    }

    // folder tujuan
    $targetDir = "documents/";
    if (!file_exists($targetDir)) mkdir($targetDir, 0777, true);

    if (empty($errors)) {
        if (move_uploaded_file($file_tmp, $targetDir . $file_name)) {
            echo "File '$file_name' berhasil diunggah.";
        } else {
            echo "Gagal mengunggah file.";
        }
    } else {
        echo implode("<br>", $errors);
    }

} else {
    echo "Tidak ada file yang diunggah.";
}
?>
