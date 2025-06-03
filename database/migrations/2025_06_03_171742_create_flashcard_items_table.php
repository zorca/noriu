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
        Schema::create('flashcard_items', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('flashcard_id')->constrained()->cascadeOnDelete();
            $table->text('front');
            $table->text('back');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('flashcard_items');
    }
};
