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

            $table->string('title');
            $table->decimal('price', 12, 2);

            $table->text('description')->nullable();

            $table->string('category');

            $table->json('images')->nullable();

            $table->string('created_by');
            $table->unsignedBigInteger('created_by_id');

            $table->string('updated_by')->nullable();
            $table->unsignedBigInteger('updated_by_id')->nullable();

            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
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