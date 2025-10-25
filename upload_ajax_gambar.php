<?php
$targetDir = "uploads/";

if (!file_exists($targetDir)) {
    mkdir($targetDir, 0777, true);
}

if (isset($_FILES['images'])) {
    $totalFiles = count($_FILES['images']['name']);
    $allowedExt = array("jpg", "jpeg", "png", "gif");
    $maxSize = 5 * 1024 * 1024; // 5 MB

    $response = "";

    for ($i = 0; $i < $totalFiles; $i++) {
        $fileName = $_FILES['images']['name'][$i];
        $fileTmp = $_FILES['images']['tmp_name'][$i];
        $fileSize = $_FILES['images']['size'][$i];
        $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        if (in_array($fileExt, $allowedExt) && $fileSize <= $maxSize) {
            $targetFile = $targetDir . $fileName;
            if (move_uploaded_file($fileTmp, $targetFile)) {
                $response .= "File $fileName berhasil diunggah.<br>";
                $response .= "<img src='$targetFile' width='200'><br>";
            } else {
                $response .= "Gagal mengunggah file $fileName.<br>";
            }
        } else {
            $response .= "File $fileName tidak valid atau terlalu besar.<br>";
        }
    }

    echo $response;
} else {
    echo "Tidak ada file yang diunggah.";
}
?>
