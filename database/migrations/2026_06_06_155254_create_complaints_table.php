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
        Schema::create('complaints', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
        ->nullable()
        ->constrained()
        ->nullOnDelete();

    $table->foreignId('category_id')
        ->nullable()
        ->constrained()
        ->nullOnDelete();

    $table->string('title');

    $table->text('description');

    $table->string('location')->nullable();

    $table->enum('status', [
        'pending',
        'under_review',
        'in_progress',
        'resolved',
        'closed'
    ])->default('pending');

    $table->enum('verification_status', [
        'unverified',
        'verified',
        'rejected'
    ])->default('unverified');

    $table->enum('visibility', [
        'public',
        'private'
    ])->default('public');

    $table->string('tracking_code')->unique();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('complaints');
    }
};
