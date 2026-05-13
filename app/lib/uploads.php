<?php
// app/lib/uploads.php

function uploadImage($fileArray) {
    $targetDir = UPLOAD_DIR . '/';
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    $fileName = basename($fileArray["name"]);
    $fileType = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    $newName = uniqid('prod_', true) . '.' . $fileType;
    $targetFilePath = $targetDir . $newName;

    $allowedTypes = array('jpg', 'png', 'jpeg', 'gif', 'webp');
    if (in_array($fileType, $allowedTypes)) {
        if (move_uploaded_file($fileArray["tmp_name"], $targetFilePath)) {
            return $newName;
        }
    }
    return false;
}
