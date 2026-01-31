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
        Schema::create('todos', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); #eşleştirmek icin 
            $table->foreignId('category_id')->nullable()->constrained()->cascadeOnDelete(); #eşleştirmek icin
            $table->enum('status', ['pending', 'in_progress', 'completed'])->default('pending');#statüleri kısıtlamak icin
            #veye anum class kullanabilirsin
            $table->enum('priority', ['low', 'medium', 'high'])->default('medium');#öncelikleri kısıtlamak icin
            $table->dateTime('due_date')->nullable();#son tarihi kısıtlamak icin
            $table->dateTime('completed_at')->nullable();#tamamlanma tarihi kısıtlamak icin
            $table->boolean('is_stared')->default(false);#baslık icin
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('todos');
    }
};
