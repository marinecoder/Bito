<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class UpdateTradingAssetsDataSourceColumn extends Migration
{
    public function up()
    {
        try {
            DB::statement("ALTER TABLE trading_assets MODIFY COLUMN data_source VARCHAR(50) NOT NULL DEFAULT 'manual'");
        } catch (\Exception $e) {
            // Ignore if already string
        }
    }

    public function down()
    {
        // No down migration needed
    }
}
