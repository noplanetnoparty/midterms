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
        Schema::create('offices', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // e.g., "Governor", "State Senator", "Mayor"
            $table->string('level'); // federal, state, county, municipal
            $table->string('branch')->nullable(); // executive, legislative, judicial
            $table->string('chamber')->nullable(); // senate, house (for legislative positions)
            $table->text('description')->nullable();
            $table->timestamps();

            $table->index('level');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('offices');
    }
};
