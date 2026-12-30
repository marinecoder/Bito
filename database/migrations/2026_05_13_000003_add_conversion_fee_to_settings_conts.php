<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddConversionFeeToSettingsConts extends Migration
{
    public function up()
    {
        Schema::table('settings_conts', function (Blueprint $table) {
            $table->float('conversion_fee')->default(1.0)->after('use_crypto_feature');
        });
    }

    public function down()
    {
        Schema::table('settings_conts', function (Blueprint $table) {
            $table->dropColumn('conversion_fee');
        });
    }
}
