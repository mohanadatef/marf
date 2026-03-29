<?php

namespace App\Modules\CourseScraper\Actions;

use App\Modules\CourseScraper\Models\YouTubeCourse;
use App\Modules\CourseScraper\Services\AIServiceInterface;
use App\Modules\CourseScraper\Services\YouTubeService;
use Illuminate\Support\Facades\Log;

class FetchCoursesAction
{
    public function __construct(
        private AIServiceInterface $aiService,
        private YouTubeService $youtubeService,
    ) {}

    /**
     * Executes the flow: Category -> AI titles -> YouTube Playlists -> Deduplicate & Save.
     */
    public function execute(string $categoriesString): array
    {
        $categories = array_filter(array_map('trim', explode("\n", $categoriesString)));
        $stats = ['categories_processed' => 0, 'new_courses_saved' => 0, 'errors' => []];

        foreach ($categories as $category) {
            try {
                // Use Enum for consistent labeling (Optional bonus)
                $categoryEnum = \App\Modules\CourseScraper\Enums\CategoryType::fromString($category)->value;
                
                // 1. Generate search titles using AI
                $titles = $this->aiService->generateCourseTitles($category, 10);
                
                foreach ($titles as $title) {
                    // 2. Search YouTube for playlists (2 per search query as requested)
                    $results = $this->youtubeService->searchPlaylists($title, $categoryEnum, 2); 

                    foreach ($results as $courseData) {
                        // 3. Deduplication (Store only if new)
                        $existing = YouTubeCourse::where('playlist_id', $courseData->playlistId)->exists();
                        if (!$existing) {
                            YouTubeCourse::create($courseData->toArray());
                            $stats['new_courses_saved']++;
                        }
                    }
                }
                $stats['categories_processed']++;
            } catch (\Exception $e) {
                $stats['errors'][] = "Error processing category '{$category}': " . $e->getMessage();
                Log::error($e->getMessage(), ['category' => $category]);
            }
        }

        return $stats;
    }
}
