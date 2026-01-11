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
        Schema::create('blog_user_views', function (Blueprint $table) {
            $table->id();
    
            $table->foreignId('user_id')
                  ->constrained()
                  ->cascadeOnDelete();
    
            $table->foreignId('blog_id')
                  ->constrained()
                  ->cascadeOnDelete();
    
            $table->timestamp('viewed_at');
    
            $table->unique(['user_id', 'blog_id']);
            $table->index('user_id');
            $table->index('blog_id');
        });
    }
    

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('blog_user_views');
    }
};
