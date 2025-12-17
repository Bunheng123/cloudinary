<?php
require_once __DIR__ . '/../Controller/PhotoController.php';

$photoController = new PhotoController();
$videos = $photoController->getOnlyVideos();

header('Content-Type: application/json');
echo json_encode([
    'success' => true,
    'videos' => $videos,
    'count' => count($videos)
]);
?>