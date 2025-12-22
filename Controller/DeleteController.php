<?php
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config.php';

use Cloudinary\Cloudinary;

class DeleteController {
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
    
    public function delete() {
        // Check if public_id is provided
        if (!isset($_POST['public_id']) || empty($_POST['public_id'])) {
            header("Location: ../index.php?error=no_public_id");
            exit;
        }
        
        $publicId = $_POST['public_id'];
        $resourceType = $_POST['resource_type'] ?? 'image';
        
        try {
            // Delete from Cloudinary
            $result = $this->cloudinary->uploadApi()->destroy($publicId, [
                'resource_type' => $resourceType
            ]);
            
            // Check if deletion was successful
            if ($result['result'] === 'ok') {
                header("Location: ../index.php?delete=success");
            } else {
                header("Location: ../index.php?error=delete_failed");
            }
            exit;
            
        } catch (Exception $e) {
            header("Location: ../index.php?error=" . urlencode($e->getMessage()));
            exit;
        }
    }
}
?>