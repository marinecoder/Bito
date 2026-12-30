<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddInvestproxyFieldsToExpertsTable extends Migration
{
    public function up()
    {
        Schema::table('experts', function (Blueprint $table) {
            $table->decimal('profit_percentage', 8, 2)->default(0)->after('daily_roi')
                ->comment('Total session profit target as % of working amount');
            $table->integer('duration_hours')->nullable()->after('duration_days')
                ->comment('Session duration in hours (overrides duration_days when set)');
            $table->decimal('fee_percentage', 5, 2)->default(0)->after('profit_share_percentage')
                ->comment('Upfront fee deducted from invested amount before trading');
            $table->decimal('early_stop_penalty', 5, 2)->default(0)->after('fee_percentage')
                ->comment('Penalty % applied to remaining balance on early stop');
            $table->integer('trade_interval_min')->default(5)->after('early_stop_penalty')
                ->comment('Minimum minutes between simulated trades');
            $table->integer('trade_interval_max')->default(15)->after('trade_interval_min')
                ->comment('Maximum minutes between simulated trades');
        });
    }

    public function down()
    {
        Schema::table('experts', function (Blueprint $table) {
            $table->dropColumn([
                'profit_percentage',
                'duration_hours',
                'fee_percentage',
                'early_stop_penalty',
                'trade_interval_min',
                'trade_interval_max',
            ]);
        });
    }
}
