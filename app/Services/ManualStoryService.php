<?php

namespace App\Services;

class ManualStoryService
{
    /**
     * Generate a simple title from a manual story without AI.
     */
    public function generateTitleFromStory(string $manualStory): string
    {
        // Remove line breaks and extra spaces
        $cleanStory = trim(preg_replace("/\s+/", ' ', $manualStory));

        // Take the first sentence or first 6–8 words as title
        $sentences = preg_split('/[.!?]/', $cleanStory);
        $firstSentence = $sentences[0] ?? '';

        // Take first 6 words
        $words = explode(' ', $firstSentence);
        $titleWords = array_slice($words, 0, 6);

        // Capitalize first letter
        $title = ucfirst(implode(' ', $titleWords));

        return $title;
    }
}
