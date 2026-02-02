<?php

namespace App\Helpers;

class UploadHelper
{
    public static function upload($file, $targetDirInput = 'uploads/')
    {
        $targetDirSystem = __DIR__ . '/../../public/' . $targetDirInput;
        if (!file_exists($targetDirSystem)) {
            mkdir($targetDirSystem, 0777, true);
        }

        // Use uniqid to prevent collision in same second
        $fileName = time() . '_' . uniqid() . '_' . basename($file["name"]);
        $targetFilePath = $targetDirSystem . $fileName;
        $fileType = pathinfo($targetFilePath, PATHINFO_EXTENSION);

        // Allow certain file formats
        $allowTypes = array('jpg', 'png', 'jpeg', 'gif', 'webp');
        if (in_array(strtolower($fileType), $allowTypes)) {
            if (move_uploaded_file($file["tmp_name"], $targetFilePath)) {
                // Path should be relative to public/ e.g. /products/image.jpg
                // $targetDirInput passed in is like 'products/'
                // Remove trailing slashes from targetDir to be safe and add leading slash
                $cleanTargetDir = trim($targetDirInput, '/');
                return '/' . $cleanTargetDir . '/' . $fileName;
            }
        }
        return null;
    }

    public static function uploadMultiple($files, $targetDir = 'uploads/')
    {
        $uploadedPaths = [];
        $count = count($files['name']);

        for ($i = 0; $i < $count; $i++) {
            if ($files['error'][$i] == 0) {
                $file = [
                    'name' => $files['name'][$i],
                    'tmp_name' => $files['tmp_name'][$i],
                    'error' => $files['error'][$i],
                    'size' => $files['size'][$i]
                ];
                $path = self::upload($file, $targetDir);
                if ($path) {
                    $uploadedPaths[] = $path;
                }
            }
        }
        return $uploadedPaths;
    }
}
