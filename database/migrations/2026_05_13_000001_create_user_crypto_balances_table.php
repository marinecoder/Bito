<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUserCryptoBalancesTable extends Migration
{
    public function up()
    {
        Schema::create('user_crypto_balances', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('trading_asset_id');
            $table->decimal('balance', 20, 8)->default(0);
            $table->timestamps();

            $table->unique(['user_id', 'trading_asset_id']);
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('trading_asset_id')->references('id')->on('trading_assets')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('user_crypto_balances');
    }
}
