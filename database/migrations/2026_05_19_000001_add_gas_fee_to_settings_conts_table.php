<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddGasFeeToSettingsContsTable extends Migration
{
    public function up()
    {
        Schema::table('settings_conts', function (Blueprint $table) {
            $table->float('gas_fee')->default(0)->after('conversion_fee');
        });
    }

    public function down()
    {
        Schema::table('settings_conts', function (Blueprint $table) {
            $table->dropColumn('gas_fee');
        });
    }
}
