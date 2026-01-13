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
        Schema::create('applications', function (Blueprint $table) {
            $table->uuid('id')->primary(); // As per your requirement
            $table->unsignedBigInteger('user_id'); // Attendee
            $table->unsignedBigInteger('event_id'); // The Event
            $table->enum('status', ['pending', 'accepted', 'rejected'])->default('pending');
            $table->timestamp('enrolled_at')->nullable(); // When organizer accepts
            $table->timestamps();

            // Foreign Keys
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('event_id')->references('id')->on('events')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};
