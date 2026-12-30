<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('card_types', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('type', ['virtual', 'physical'])->default('virtual');
            $table->enum('network', ['Visa', 'Mastercard'])->default('Visa');
            $table->decimal('fee', 15, 2)->default(0.00);
            $table->unsignedInteger('delivery_days')->nullable(); // for physical
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('card_types');
    }
};
