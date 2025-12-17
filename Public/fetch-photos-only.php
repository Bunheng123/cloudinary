<?php
require_once __DIR__ . '/../Controller/PhotoController.php';

$photoController = new PhotoController();
$photos = $photoController->getOnlyImages();

header('Content-Type: application/json');
echo json_encode([
    'success' => true,
    'photos' => $photos,
    'count' => count($photos)
]);
?>