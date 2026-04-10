<?php
function uploadImage($file)
{
    $targetDir = "uploads/";

    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    if (!isset($file) || $file['error'] !== 0) {
        return null;
    }

    $allowedTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/webp'];

    if (!in_array($file['type'], $allowedTypes)) {
        return null;
    }

    $fileName = time() . "_" . basename($file["name"]);
    $targetFile = $targetDir . $fileName;

    if (move_uploaded_file($file["tmp_name"], $targetFile)) {
        return $targetFile;
    }

    return null;
}
?>