<?php

function uploadProductImage($file)
{
    if (
        !isset($file['error']) ||
        $file['error'] === UPLOAD_ERR_NO_FILE
    ) {
        return null;
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException(
            'Image upload failed.'
        );
    }

    if (!is_uploaded_file($file['tmp_name'])) {
        throw new RuntimeException(
            'Invalid uploaded file.'
        );
    }

    if ($file['size'] > 5 * 1024 * 1024) {
        throw new RuntimeException(
            'Image size must not exceed 5 MB.'
        );
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);

    $mime = $finfo->file($file['tmp_name']);

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
    ];

    $imageInfo = @getimagesize($file['tmp_name']);

    if (
        !isset($allowed[$mime]) ||
        $imageInfo === false ||
        ($imageInfo['mime'] ?? '') !== $mime
    ) {
        throw new RuntimeException(
            'Only valid image files are allowed.'
        );
    }

    $filename = bin2hex(random_bytes(16))
              . '.'
              . $allowed[$mime];

    $directory = __DIR__ . '/../images/';

    if (!is_dir($directory) || !is_writable($directory)) {
        throw new RuntimeException(
            'The image directory is not writable.'
        );
    }

    if (!move_uploaded_file(
        $file['tmp_name'],
        $directory . $filename
    )) {
        throw new RuntimeException(
            'Unable to save uploaded image.'
        );
    }

    return $filename;
}