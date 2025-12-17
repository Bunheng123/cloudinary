<?php
require_once __DIR__ . '/../Controller/PhotoController.php';

// Create controller
$photoController = new PhotoController();

// Get all photos
$photos = $photoController->getAllPhotos();

// Return as JSON
header('Content-Type: application/json');
echo json_encode([
    'success' => true,
    'photos' => $photos,
    'count' => count($photos)
]);
?>