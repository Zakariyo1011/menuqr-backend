<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('restaurant_id')->constrained();
            $table->foreignId('table_id')->constrained();
            $table->string('order_number');      // #001, #002 — har restoran uchun
            $table->enum('status', [
                'new',        // yangi keldi
                'confirmed',  // qabul qilindi
                'preparing',  // tayyorlanmoqda
                'ready',      // tayyor — olib borish kerak
                'served',     // berildi
                'completed',  // to'landi
                'cancelled',  // bekor qilindi
            ])->default('new');
            $table->decimal('subtotal', 12, 2)->default(0);
            $table->decimal('discount', 12, 2)->default(0);
            $table->decimal('total', 12, 2)->default(0);
            $table->string('payment_method')->nullable(); // cash|payme|click
            $table->string('payment_status')->default('pending'); // pending|paid
            $table->text('note')->nullable();
            $table->foreignId('served_by')->nullable()->constrained('restaurant_users');
            $table->timestamps();

            $table->index(['restaurant_id', 'status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};

