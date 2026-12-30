<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMiningPlansTable extends Migration
{
    public function up()
    {
        Schema::create('mining_plans', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('hashrate')->default('1 TH/s');
            $table->decimal('min_investment', 15, 2)->default(100);
            $table->decimal('max_investment', 15, 2)->nullable();
            $table->decimal('daily_roi_percentage', 8, 4)->default(1.5);
            $table->integer('duration_days')->default(30);
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->string('icon_color')->default('#4a6cf7');
            $table->integer('subscribers_count')->default(0);
            $table->decimal('total_profit', 15, 2)->default(0);
            $table->timestamps();

            $table->index('is_active');
            $table->index('sort_order');
        });
    }

    public function down()
    {
        Schema::dropIfExists('mining_plans');
    }
}
