<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('restaurants', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();           // subdomain: oshxona.menuqr.uz
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->text('address')->nullable();
            $table->string('logo')->nullable();         // storage path
            $table->string('cover_image')->nullable();
            $table->string('currency')->default('UZS'); // UZS | USD
            $table->json('languages')->nullable(); // ['uz','ru','en']
            $table->string('timezone')->default('Asia/Tashkent');
            $table->string('plan')->default('starter'); // starter|pro|business
            $table->timestamp('trial_ends_at')->nullable();
            $table->timestamp('subscription_expires_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->string('telegram_chat_id')->nullable(); // bot uchun
            $table->json('settings')->nullable();        // misc sozlamalar
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('restaurants');
    }
};