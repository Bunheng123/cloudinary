<?php
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config.php';

use Cloudinary\Cloudinary;

class UploadController {
    private $cloudinary;

    public function __construct() {
        $this->cloudinary = new Cloudinary([
            'cloud' => [
                'cloud_name' => CLOUDINARY_CLOUD_NAME,
                'api_key' => CLOUDINARY_API_KEY,
                'api_secret' => CLOUDINARY_API_SECRET
            ]
        ]);
    }

    public function upload() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_FILES['fileToUpload'])) {
            header("Location: /public/index.php?error=no_file");
            exit;
        }

        $file = $_FILES['fileToUpload'];

        if ($file['error'] !== UPLOAD_ERR_OK) {
            header("Location: /public/index.php?error=upload_failed");
            exit;
        }

        try {
            $this->cloudinary->uploadApi()->upload($file['tmp_name'], [
                'folder' => 'Test',
                'resource_type' => 'auto',
                'use_filename' => true,
                'unique_filename' => true
            ]);

            header("Location: /public/index.php?upload=success");
            exit;

        } catch (Exception $e) {
            header("Location: /public/index.php?error=" . urlencode($e->getMessage()));
            exit;
        }
    }
}
