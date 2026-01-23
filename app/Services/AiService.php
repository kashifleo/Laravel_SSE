<?php

namespace App\Services;

class AiService
{
    /**
     * Create a new class instance.P
     */
    public function __construct()
    {
        //
    }

    public function generateImage(string $prompt): string
    {
        // Logic to generate an image based on the prompt
        return "Image generated for prompt: " . $prompt;
    }

    public function generateText(string $prompt): string
    {
        // Logic to generate text based on the prompt
        return "Text generated for prompt: " . $prompt;
    }       
}
