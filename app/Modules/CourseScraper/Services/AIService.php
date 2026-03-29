<?php

namespace App\Modules\CourseScraper\Services;

interface AIServiceInterface
{
    /**
     * @return string[]
     */
    public function generateCourseTitles(string $category, int $count = 15): array;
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
