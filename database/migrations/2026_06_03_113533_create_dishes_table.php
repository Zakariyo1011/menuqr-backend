<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('dishes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('restaurant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->json('name');              // {"uz": "Lag'mon", "ru": "Лагман"}
            $table->json('description')->nullable();
            $table->decimal('price', 12, 2);
            $table->decimal('old_price', 12, 2)->nullable(); // chegirma uchun
            $table->string('photo')->nullable();
            $table->json('photos')->nullable();   // qo'shimcha fotolar
            $table->integer('calories')->nullable();
            $table->integer('weight')->nullable(); // gramm
            $table->integer('cooking_time')->nullable(); // daqiqa
            $table->json('allergens')->nullable();
            $table->json('labels')->nullable();    // ['vegan','spicy','new','popular']
            $table->boolean('is_available')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->integer('order')->default(0);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['restaurant_id', 'category_id', 'is_available']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dishes');
    }
};
