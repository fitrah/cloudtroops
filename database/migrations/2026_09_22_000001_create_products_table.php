<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('tagline');
            $table->text('description');
            $table->string('category');
            $table->string('stage')->default('beta');
            $table->string('goal')->default('feedback');
            $table->string('website_url')->nullable();
            $table->string('demo_url')->nullable();
            $table->string('support_url')->nullable();
            $table->string('owner_name');
            $table->string('owner_email');
            $table->json('tags')->nullable();
            $table->unsignedInteger('views_count')->default(0);
            $table->unsignedInteger('upvotes_count')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
