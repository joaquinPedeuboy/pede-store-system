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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete();

            $table->string('name',150);
            $table->string('slug',180)->unique();
            $table->string('sku', 50)->nullable()->unique();
            $table->text('description')->nullable();

            $table->decimal('price', 12, 2);
            $table->decimal('cost', 12, 2)->nullable();

            $table->boolean('is_active')->default(true);
            $table->boolean('is_visible')->default(true);

            $table->index(['category_id', 'is_visible']);
            $table->index(['is_visible']);
            $table->index(['name']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
