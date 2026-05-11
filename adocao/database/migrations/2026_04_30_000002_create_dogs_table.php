<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dogs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->enum('type', ['adoption', 'lost']);
            $table->string('name');
            $table->string('breed')->nullable();
            $table->string('color')->nullable();
            $table->string('age')->nullable();
            $table->string('gender')->nullable();
            $table->text('description')->nullable();
            $table->string('last_seen_location')->nullable();
            $table->date('last_seen_date')->nullable();
            $table->string('status')->default('active');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dogs');
    }
};
