<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('discipleship_classes', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('category', ['anak', 'remaja-pemuda', 'dewasa-muda', 'dewasa-senior']);
            $table->text('description');
            $table->string('mentor');
            $table->string('image_url')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('discipleship_classes');
    }
};