<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('candidates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('election_id')->constrained()->cascadeOnDelete();

            // FEC and external IDs
            $table->string('fec_candidate_id')->unique()->nullable();
            $table->string('vote_smart_id')->nullable();
            $table->string('wikidata_qid')->nullable();

            // Basic info
            $table->string('name');
            $table->string('party');
            $table->boolean('incumbent')->default(false);

            // Contact/social
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('website')->nullable();
            $table->string('twitter')->nullable();
            $table->string('facebook')->nullable();
            $table->string('photo_url')->nullable();

            // Additional data
            $table->text('bio')->nullable();
            $table->json('raw_data')->nullable(); // Store raw API responses

            $table->timestamps();

            $table->index(['election_id', 'party']);
            $table->index('name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('candidates');
    }
};
