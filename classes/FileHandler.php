<?php
require_once __DIR__ . '/../config/constants.php';

class FileHandler {

    public static function uploadPhoto(array $file, int $userId): string|false {
        if ($file['error'] !== UPLOAD_ERR_OK) return false;

        // Validate size
        if ($file['size'] > MAX_PHOTO_SIZE) return false;

        // Validate MIME type
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        if (!in_array($mimeType, ALLOWED_IMAGE_TYPES)) return false;

        // Validate image with getimagesize (magic bytes check)
        if (!getimagesize($file['tmp_name'])) return false;

        // Generate unique filename
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = 'photo_' . $userId . '_' . time() . '.' . strtolower($ext);

        // Ensure directory exists
        if (!is_dir(PHOTO_PATH)) {
            mkdir(PHOTO_PATH, 0755, true);
        }

        // Move file
        if (move_uploaded_file($file['tmp_name'], PHOTO_PATH . $filename)) {
            return $filename;
        }

        return false;
    }

    public static function uploadPDF(array $file, string $prefix = 'project'): string|false {
        if ($file['error'] !== UPLOAD_ERR_OK) return false;

        // Validate size
        if ($file['size'] > MAX_PDF_SIZE) return false;

        // Validate MIME type
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        if (!in_array($mimeType, ALLOWED_DOC_TYPES)) return false;

        // Check PDF magic bytes
        $handle = fopen($file['tmp_name'], 'rb');
        $header = fread($handle, 4);
        fclose($handle);
        if ($header !== '%PDF') return false;

        // Generate unique filename
        $filename = $prefix . '_' . time() . '_' . bin2hex(random_bytes(4)) . '.pdf';

        // Ensure directory exists
        if (!is_dir(PROJECT_PATH)) {
            mkdir(PROJECT_PATH, 0755, true);
        }

        if (move_uploaded_file($file['tmp_name'], PROJECT_PATH . $filename)) {
            return $filename;
        }

        return false;
    }

    public static function deleteFile(string $path): bool {
        if (file_exists($path) && is_file($path)) {
            return unlink($path);
        }
        return false;
    }

    public static function getPhotoUrl(?string $filename): string {
        if ($filename && file_exists(PHOTO_PATH . $filename)) {
            return BASE_URL . 'uploads/photos/' . $filename;
        }
        return BASE_URL . 'assets/img/default-avatar.png';
    }
}
