<?php

namespace App\Services;

use App\Services\AiService;

class ImageGenerator
{
    /**
     * Create a new class instance.
     */
    public function __construct(private AiService $aiService)
    {
        //
    }

    public function generate(string $prompt): string
    {
        return $this->aiService->generateImage($prompt);
    }
}
