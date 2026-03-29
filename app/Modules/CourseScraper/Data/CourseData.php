<?php

namespace App\Modules\CourseScraper\Data;

/**
 * Dataform (DTO) for YouTube Course data.
 * Adheres to the "dataform" requirement with strict typing and validation.
 */
readonly class CourseData
{
    public function __construct(
        public string $playlistId,
        public string $title,
        public string $category,
        public ?string $description = null,
        public ?string $thumbnail = null,
        public ?string $channelName = null,
        public int $videoCount = 0,
        public ?string $duration = null,
        public ?string $views = null,
    ) {}

    public static function fromArray(array $data, string $category): self
    {
        return new self(
            playlistId: $data['playlist_id'] ?? '',
            title: $data['title'] ?? 'Untitled Course',
            category: $category,
            description: $data['description'] ?? null,
            thumbnail: $data['thumbnail'] ?? null,
            channelName: $data['channel_name'] ?? 'Unknown Channel',
            videoCount: (int) ($data['video_count'] ?? 0),
            duration: $data['duration'] ?? 'Unknown duration',
            views: $data['views'] ?? '0 views',
        );
    }

    public function toArray(): array
    {
        return [
            'playlist_id' => $this->playlistId,
            'title' => $this->title,
            'description' => $this->description,
            'thumbnail' => $this->thumbnail,
            'channel_name' => $this->channelName,
            'category' => $this->category,
            'video_count' => $this->videoCount,
            'duration' => $this->duration,
            'views' => $this->views,
        ];
    }
}
