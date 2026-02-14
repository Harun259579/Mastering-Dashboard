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
        Schema::create('song_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('user_name');
            $table->string('email');
            $table->string('age_range');
            $table->string('pet_name');
            $table->string('story_tone');
            $table->string('story_length');
            $table->enum('visibility', ['public', 'private']);
            $table->enum('status', ['pending', 'approved', 'rejected'])
                ->default('pending');
            $table->enum('payment_status', ['unpaid', 'paid'])
                ->default('unpaid');
            $table->string('stripe_payment_intent_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('song_requests');
    }
};
