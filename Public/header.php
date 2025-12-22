<?php
// Detect path depth
$basePath = '';
if (file_exists(__DIR__ . '/../index.php')) {
    // if included from inside Public/
    $basePath = '';
} else {
    // if included from root or deeper
    $basePath = 'Public/';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cloudinary Test</title>

    <!-- Auto path to CSS -->
    <link rel="stylesheet" href="<?= $basePath ?>css/output.css">

    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
</head>
