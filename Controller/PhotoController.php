<?php
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config.php';

use Cloudinary\Cloudinary;

class PhotoController {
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
    
    public function getAllPhotos() {
    try {
        $images = $this->cloudinary->adminApi()->assets([
            'type' => 'upload',
            'resource_type' => 'image',
            'max_results' => 500
        ]);
        
        $videos = $this->cloudinary->adminApi()->assets([
            'type' => 'upload',
            'resource_type' => 'video',
            'max_results' => 500
        ]);
        
        // Combine both arrays
        $allAssets = array_merge(
            $images['resources'] ?? [], 
            $videos['resources'] ?? []
        );
        
        return $allAssets;
        
    } catch (Exception $e) {
        echo "<div style='color: red; padding: 10px;'>";
        echo "Error: " . $e->getMessage();
        echo "</div>";
        return [];
    }
}
    
    // Get only images
    public function getOnlyImages() {
        try {
            $result = $this->cloudinary->adminApi()->assets([
                'type' => 'upload',
                'resource_type' => 'image',
                'max_results' => 500
            ]);
            
            return $result['resources'] ?? [];
            
        } catch (Exception $e) {
            echo "<div style='color: red; padding: 10px;'>";
            echo "Error: " . $e->getMessage();
            echo "</div>";
            return [];
        }
    }
    
    // Get only videos
    public function getOnlyVideos() {
        try {
            $result = $this->cloudinary->adminApi()->assets([
                'type' => 'upload',
                'resource_type' => 'video',
                'max_results' => 500
            ]);
            
            return $result['resources'] ?? [];
            
        } catch (Exception $e) {
            echo "<div style='color: red; padding: 10px;'>";
            echo "Error: " . $e->getMessage();
            echo "</div>";
            return [];
        }
    }
}
?>