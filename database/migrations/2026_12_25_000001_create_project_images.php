<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('project_images', function (Blueprint $table) {
            $table->string('path')->primary();
            $table->string('mime', 50);
            $table->longText('content');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('project_images');
    }
};
