<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title_en');
            $table->string('title_id');
            $table->string('category');
            $table->string('year');
            $table->string('status')->default('Completed');
            $table->boolean('is_featured')->default(false);
            $table->text('summary_en');
            $table->text('summary_id');
            $table->text('before_en')->nullable();
            $table->text('before_id')->nullable();
            $table->text('after_en')->nullable();
            $table->text('after_id')->nullable();
            $table->json('tech_stack');
            $table->string('demo_url')->nullable();
            $table->string('github_url')->nullable();
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
