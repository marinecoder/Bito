<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('cards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('card_type_id')->constrained()->onDelete('restrict');
            $table->string('card_holder');
            $table->string('card_number')->nullable();    // generated on approval
            $table->string('expiry_month', 2)->nullable();
            $table->string('expiry_year', 4)->nullable();
            $table->string('cvv', 4)->nullable();         // 3-digit, stored as string
            $table->decimal('balance', 15, 2)->default(0.00);
            $table->enum('status', ['pending', 'active', 'frozen', 'cancelled', 'rejected'])->default('pending');
            $table->json('shipping_address')->nullable();  // physical cards only
            $table->string('tracking_number')->nullable(); // physical cards only
            $table->timestamp('issued_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('cards');
    }
};
