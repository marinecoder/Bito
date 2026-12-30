<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddInvestproxyFieldsToCopyPositionsTable extends Migration
{
    public function up()
    {
        Schema::table('copy_positions', function (Blueprint $table) {
            $table->decimal('fee_amount', 15, 2)->default(0)->after('invested_amount')
                ->comment('Fee deducted upfront from invested_amount');
            $table->decimal('working_amount', 15, 2)->nullable()->after('fee_amount')
                ->comment('invested_amount minus fee_amount; amount actually put to work');
            $table->decimal('target_profit', 15, 2)->nullable()->after('working_amount')
                ->comment('Fixed profit target calculated at session start');
            $table->timestamp('next_trade_at')->nullable()->after('started_at')
                ->comment('When the next simulated trade should be generated');
        });
    }

    public function down()
    {
        Schema::table('copy_positions', function (Blueprint $table) {
            $table->dropColumn(['fee_amount', 'working_amount', 'target_profit', 'next_trade_at']);
        });
    }
}
