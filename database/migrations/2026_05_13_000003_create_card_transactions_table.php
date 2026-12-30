<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('card_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('card_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->enum('type', ['fund', 'withdraw', 'debit', 'credit', 'fee', 'admin_edit'])->default('fund');
            $table->decimal('amount', 15, 2)->default(0.00);
            $table->string('description')->nullable();
            $table->enum('status', ['completed', 'failed'])->default('completed');
            $table->string('reference')->unique();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('card_transactions');
    }
};
