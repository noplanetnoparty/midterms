<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('candidate_id')->nullable()->constrained('candidates')->nullOnDelete();
            $table->string('source', 100); // e.g., "New York Times", "Twitter", "Reddit - r/politics"
            $table->string('source_type', 50); // news, social_media, blog
            $table->string('title');
            $table->string('url', 500)->unique();
            $table->timestamp('published_at')->nullable();
            $table->text('summary')->nullable();
            $table->text('content')->nullable(); // Full article content if available
            $table->string('author')->nullable();
            $table->string('image_url', 500)->nullable();
            $table->json('raw')->nullable();
            $table->timestamps();

            $table->index(['candidate_id', 'published_at']);
            $table->index(['source_type', 'published_at']);
            $table->index('published_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};
