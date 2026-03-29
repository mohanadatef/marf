<?php

namespace App\Modules\CourseScraper\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

interface AIServiceInterface
{
    /**
     * @return string[]
     */
    public function generateCourseTitles(string $category, int $count = 15): array;
}

class GeminiAIService implements AIServiceInterface
{
    private ?string $apiKey;

    public function __construct()
    {
        $this->apiKey = config('services.gemini.api_key');
    }

    public function generateCourseTitles(string $category, int $count = 15): array
    {
        if (!$this->apiKey || $this->apiKey === 'YOUR_GEMINI_API_KEY') {
            return (new MockAIService())->generateCourseTitles($category, $count);
        }

        try {
            // Simplified Gemini API call for generating titles
            $prompt = "Generate exactly {$count} specific, search-optimized YouTube playlist titles for high-quality educational courses in '{$category}'. Return only the titles, one per line, no numbering, no preamble. Focus on comprehensive, professional tutorials.";
            
            $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key=" . $this->apiKey;

            $response = Http::post($url, [
                'contents' => [
                    ['parts' => [['text' => $prompt]]]
                ],
                'generationConfig' => [
                    'temperature' => 0.7,
                    'topK' => 40,
                    'topP' => 0.95,
                    'maxOutputTokens' => 1024,
                ]
            ]);

            if ($response->failed()) {
                Log::error('Gemini API Error: ' . $response->body());
                return (new MockAIService())->generateCourseTitles($category, $count);
            }

            $text = $response->json('candidates.0.content.parts.0.text', '');
            $titles = array_filter(array_map('trim', explode("\n", $text)));

            return count($titles) > 0 ? array_slice($titles, 0, $count) : (new MockAIService())->generateCourseTitles($category, $count);

        } catch (\Exception $e) {
            Log::error('Gemini AIService Exception: ' . $e->getMessage());
            return (new MockAIService())->generateCourseTitles($category, $count);
        }
    }
}

class MockAIService implements AIServiceInterface
{
    public function generateCourseTitles(string $category, int $count = 15): array
    {
        // For development/testing, return realistic queries based on category
        $queries = [
            'Programming' => [
                'Complete Python Course for Beginners 2024',
                'Advanced Modern JavaScript Tutorials',
                'Laravel 11 Full Application Development',
                'Building REST APIs with Node.js and Express',
                'React.js Mastery: Zero to Hero Guide',
                'Docker for DevOps: The Full Course',
                'C++ Game Development with Unreal Engine 5',
                'SQL Database Design Fundamentals',
                'TypeScript Deep Dive for Software Engineers',
                'Clean Architecture in PHP 8.3',
            ],
            'Marketing' => [
                'Digital Marketing Full Course in Arabic',
                'Google Ads Mastery: Expert Strategies',
                'Social Media Content Strategy 2024',
                'SEO Best Practices: Rank #1 on Google',
                'Facebook and Instagram Meta Ads Guide',
                'Email Marketing Automation Essentials',
                'Growth Hacking for Startups: Full Course',
                'Copywriting and Content Marketing Masterclass',
            ],
            'Graphic Design' => [
                'Adobe Photoshop CC Beginner to Pro',
                'Modern UI/UX Design Fundamentals',
                'Illustrator Masterclass for Vector Art Mastery',
                'Figma for Web Designers: A Complete Tutorial',
                'Color Theory and Typography for Graphic Designers',
                'Motion Graphics with After Effects Full Course',
            ]
        ];

        $results = $queries[trim($category)] ?? [
            "Complete {$category} Course for Beginners",
            "Advanced {$category} Masterclass 2024",
            "Modern {$category} Fundamentals Guide",
            "{$category} Hero to Zero Tutorials",
            "The Ultimate {$category} Roadmap",
            "Learn {$category} in 10 Hours",
            "Practical {$category} with Projects",
            "Strategic {$category} Essentials",
            "Professional {$category} Training Series",
            "Essential {$category} Skillset Guide",
        ];

        return array_slice($results, 0, $count);
    }
}
