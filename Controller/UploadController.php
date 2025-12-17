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
            header("Location: index.php?error=no_file");  // ← Changed
            exit;
        }
        
        $file = $_FILES['fileToUpload'];
        
        // Validate file
        if ($file['error'] !== UPLOAD_ERR_OK) {
            header("Location: index.php?error=upload_failed");  // ← Changed
            exit;
        }
        
        try {
            // Upload to Cloudinary
            $result = $this->cloudinary->uploadApi()->upload($file['tmp_name'], [
                'folder' => 'Test',
                'resource_type' => 'auto',
                'use_filename' => true,
                'unique_filename' => true
            ]);
            
            // Success
            header("Location: index.php?upload=success");  // ← Changed
            exit;
            
        } catch (Exception $e) {
            header("Location: index.php?error=" . urlencode($e->getMessage()));  // ← Changed
            exit;
        }
    }
}
?>