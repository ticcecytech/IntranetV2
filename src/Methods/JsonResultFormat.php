<?php

namespace App\Methods;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class JsonResultFormat
{
    public function returnResult($status, $message, $result) {
        return new JsonResponse(
            [
                'status' => $status,
                'message' => $message,
                'result' => $result
            ],
            Response::HTTP_OK);
    }

    public function returnResultWithCommentary($status, $message, $result, $commentary) {
        return new JsonResponse(
            [
                'status' => $status,
                'message' => $message,
                'result' => $result,
                'commentary' =>$commentary
            ],
            Response::HTTP_OK);
    }
}