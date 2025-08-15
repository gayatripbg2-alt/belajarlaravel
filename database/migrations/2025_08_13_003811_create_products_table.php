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
            $table->string('suppliers_id');
            $table->string('name')->nullable();
            $table->string('images')->nullable();
            $table->smallInteger('stock')->unsigned()->default(0);
            $table->string('unit', 4)->nullable();
            $table->decimal('price',16, 2)->default(0);
            $table->string('disconut',16, 2)->default();
            $table->longText('description')->nullable();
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
