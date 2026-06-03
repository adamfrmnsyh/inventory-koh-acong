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

            $table->foreignId('category_id')
                ->constrained()
                ->restrictOnDelete();

            $table->string('code')->unique();

            $table->string('name');

            $table->string('brand')->nullable();

            $table->decimal('price', 12, 2)->default(0);

            $table->integer('stock')->default(0);

            $table->integer('minimum_stock')->default(10);

            $table->timestamps();
        });
    }
};
