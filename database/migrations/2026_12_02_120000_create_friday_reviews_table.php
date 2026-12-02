<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('friday_reviews', function (Blueprint $table) {
            $table->id();
            $table->date('week_of')->nullable();
            $table->text('worked')->nullable();
            $table->text('failed')->nullable();
            $table->string('change');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('friday_reviews');
    }
};
