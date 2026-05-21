<?php

namespace App\Services;

class ConversionsService
{
    public function jsonDecode(string $str): array
    {
        return json_decode($str);
    }
}