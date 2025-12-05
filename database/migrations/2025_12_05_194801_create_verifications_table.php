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
        Schema::create('verifications', function (Blueprint $table) {
            $table->id();

            // FK to spl_items table
            $table
                ->foreignId('spl_item_id')
                ->constrained('spl_items')
                ->onDelete('set null');

            // FK to users table for verifier
            $table
                ->foreignId('verifier_id')
                ->constrained('users')
                ->onDelete('set null');

            $table->string('status')->default('pending');
            $table->string('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('verifications');
    }
};
