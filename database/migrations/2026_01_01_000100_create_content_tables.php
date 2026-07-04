<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Key/value site settings (hub text, footer, etc.)
        Schema::create('settings', function (Blueprint $table) {
            $table->string('k', 64)->primary();
            $table->text('v');
            $table->timestamps();
        });

        // Houses: 'studio' | 'solutions'
        Schema::create('houses', function (Blueprint $table) {
            $table->string('id', 32)->primary();
            $table->string('name', 120);
            $table->string('eyebrow', 160);
            $table->text('intro');
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('house_id', 32);
            $table->string('title', 160);
            $table->string('descr', 400)->default('');
            $table->integer('sort_order')->default(0);
            $table->timestamps();

            $table->index('house_id');
            $table->foreign('house_id')->references('id')->on('houses')->cascadeOnDelete();
        });

        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')->constrained('services')->cascadeOnDelete();
            $table->string('title', 200);
            $table->string('tag', 120)->default('');
            $table->string('category', 160)->default('');
            $table->string('year', 12)->default('');
            $table->string('descr', 600)->default('');
            $table->text('lead');
            $table->string('img', 400)->default('');
            $table->string('video', 400)->default('');
            $table->string('url', 400)->default('');
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
        Schema::dropIfExists('services');
        Schema::dropIfExists('houses');
        Schema::dropIfExists('settings');
    }
};
