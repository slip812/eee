<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\FioRequest;
use Illuminate\Http\JsonResponse;

class FioController extends Controller
{
    public const FULL_NAME = 'Халилов Артем Эдуардович';

    public const ANSWER = 'Ваше ФИО ' . self::FULL_NAME;

    public function show(FioRequest $request): JsonResponse
    {
        return $this->answer();
    }

    public function store(FioRequest $request): JsonResponse
    {
        return $this->answer();
    }

    private function answer(): JsonResponse
    {
        return response()->json([
            'fio' => self::FULL_NAME,
            'message' => self::ANSWER,
        ], 200, [], JSON_UNESCAPED_UNICODE);
    }
}
