<?php
/**
 * ============================================================================
 * HEAD.PHP - Standard HTML Head Component
 * ============================================================================
 *
 * Reusable head component yang dipakai oleh semua view.
 * Menyediakan meta tag dasar, favicon, stylesheet utama, dan helper asset.
 *
 * Catatan:
 * - Tetap kompatibel untuk root deploy maupun subfolder deploy.
 * - Jangan ubah logika base path tanpa menguji kedua skenario tersebut.
 */

$docRootFs = isset($_SERVER['DOCUMENT_ROOT']) ? realpath($_SERVER['DOCUMENT_ROOT']) : null;
$projectRootFs = realpath(dirname(__DIR__, 2));
$basePath = '';

if ($docRootFs !== false && $projectRootFs !== false) {
    $docRootNorm = str_replace('\\', '/', $docRootFs);
    $projectRootNorm = str_replace('\\', '/', $projectRootFs);

    if (strpos($projectRootNorm, $docRootNorm) === 0) {
        $basePath = substr($projectRootNorm, strlen($docRootNorm));
    }
}

// Normalisasi base path agar helper asset konsisten di semua environment.
$basePath = '/' . ltrim($basePath, '/');
$asset = function ($path) use ($basePath) {
    return preg_replace('#/+#', '/', $basePath . '/' . ltrim((string) $path, '/'));
};
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Global metadata dan asset utama -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=7">
    <link rel="shortcut icon" href="<?= htmlspecialchars($asset('favicon.ico'), ENT_QUOTES) ?>" type="image/x-icon">
    <link rel="stylesheet" href="<?= htmlspecialchars($asset('assets/css/main.css'), ENT_QUOTES) ?>">