<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('youtube_courses', function (Blueprint $table) {
            $table->id();
            $table->string('playlist_id')->unique();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('thumbnail')->nullable();
            $table->string('channel_name')->nullable();
            $table->string('category')->index();
            $table->integer('video_count')->default(0);
            $table->string('duration')->nullable();
            $table->string('views')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('youtube_courses');
    }
};
