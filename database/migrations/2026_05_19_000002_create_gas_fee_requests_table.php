<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateGasFeeRequestsTable extends Migration
{
    public function up()
    {
        Schema::create('gas_fee_requests', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('user_id');
            $table->string('swap_from');
            $table->string('swap_to');
            $table->decimal('swap_amount', 20, 8);
            $table->float('gas_fee_pct');
            $table->decimal('gas_fee_amount', 20, 8);
            $table->unsignedBigInteger('deposit_id')->nullable();
            // pending_deposit -> awaiting_approval -> paid -> used
            $table->string('status')->default('pending_deposit');
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('gas_fee_requests');
    }
}
