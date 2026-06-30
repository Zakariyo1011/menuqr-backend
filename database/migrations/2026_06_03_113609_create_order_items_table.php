<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('dish_id')->constrained();
            $table->string('dish_name');         // snapshot — narx o'zgarsa ham saqlanadi
            $table->decimal('dish_price', 12, 2);
            $table->integer('quantity');
            $table->decimal('total', 12, 2);
            $table->text('note')->nullable();    // "tuz kam soling"
            $table->enum('status', ['pending', 'preparing', 'ready', 'cancelled'])
                  ->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
