<?php

namespace App\Services;

use Exception;

class ConvertImageToBase64
{
    public function convertImage($image)
    {
        try {
            $type = pathinfo($image, PATHINFO_EXTENSION);
            $data = file_get_contents($image);
            return 'data:image/' . $type . ';base64,' . base64_encode($data);
        } catch (Exception $exception) {
            return $exception;
        }
    }
}