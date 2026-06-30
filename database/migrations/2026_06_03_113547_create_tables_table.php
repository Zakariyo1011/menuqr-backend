<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('tables', function (Blueprint $table) {
            $table->id();
            $table->foreignId('restaurant_id')->constrained()->cascadeOnDelete();
            $table->string('name');             // "1-stol", "VIP-1", "Teras-3"
            $table->integer('capacity')->default(4); // o'rindiqlar soni
            $table->string('qr_token')->unique(); // UUID — QR URL da ishlatiladi
            $table->string('zone')->nullable();   // "Ichki", "Teras", "VIP"
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('restaurant_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tables');
    }
};

