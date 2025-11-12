<?php

namespace App\Services;

use Langfuse\Langfuse;

class LangfuseService
{
    public static function client(): Langfuse
    {
        return new Langfuse([
            'secretKey' => env('LANGFUSE_SECRET_KEY'),
            'publicKey' => env('LANGFUSE_PUBLIC_KEY'),
            'baseUrl' => env('LANGFUSE_HOST', 'https://cloud.langfuse.com'),
        ]);
    }
}
