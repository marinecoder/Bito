<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMiningSubscriptionsTable extends Migration
{
    public function up()
    {
        Schema::create('mining_subscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('mining_plan_id')->constrained()->onDelete('cascade');
            $table->decimal('invested_amount', 15, 2);
            $table->decimal('accumulated_profit', 15, 2)->default(0);
            $table->decimal('daily_roi_snapshot', 8, 4);
            $table->string('hashrate_snapshot')->default('1 TH/s');
            $table->decimal('admin_profit_adjustment', 15, 2)->default(0);
            $table->text('admin_notes')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamp('stopped_at')->nullable();
            $table->timestamp('settled_at')->nullable();
            $table->string('settled_by')->nullable();
            $table->timestamp('last_profit_calculated_at')->nullable();
            $table->enum('status', ['active', 'stopped', 'completed', 'settled'])->default('active');
            $table->timestamps();

            $table->index('status');
            $table->index('user_id');
            $table->index('expires_at');
        });
    }

    public function down()
    {
        Schema::dropIfExists('mining_subscriptions');
    }
}
