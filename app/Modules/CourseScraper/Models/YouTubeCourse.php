<?php

namespace App\Modules\CourseScraper\Models;

use Illuminate\Database\Eloquent\Model;

class YouTubeCourse extends Model
{
    protected $table = 'youtube_courses';

    protected $fillable = [
        'playlist_id',
        'title',
        'description',
        'thumbnail',
        'channel_name',
        'category',
        'video_count',
        'duration',
        'views',
    ];
}
